from __future__ import annotations

import sys
import tempfile
import threading
import unittest
from pathlib import Path
from uuid import uuid4

ROOT = Path(__file__).resolve().parents[2]
sys.path.insert(0, str(ROOT / "packages" / "core"))

from sarafi_core.database import Database  # noqa: E402
from sarafi_core.ledger import Posting  # noqa: E402
from sarafi_core.money import Currency, Money  # noqa: E402
from sarafi_core.service import AlreadyReversed, FinancialService, IdempotencyConflict  # noqa: E402

WHEN = "2026-01-15T12:00:00Z"


class MoneyTests(unittest.TestCase):
    def test_integer_minor_units_and_formatting(self):
        usd = Currency("USD", 2)
        self.assertEqual(Money.parse(usd, "123.45").minor, 12345)
        self.assertEqual(Money.from_minor(usd, -7).decimal_string(), "-0.07")
        self.assertEqual(Money.from_minor(Currency("JPY", 0), 12).decimal_string(), "12")

    def test_rejects_float_excess_precision_and_cross_currency_addition(self):
        usd = Currency("USD", 2)
        with self.assertRaises(TypeError):
            Money.parse(usd, 1.25)  # type: ignore[arg-type]
        with self.assertRaises(ValueError):
            Money.parse(usd, "1.001")
        with self.assertRaises(ValueError):
            _ = Money.parse(usd, "1.00") + Money.parse(Currency("AFN", 2), "1.00")


class FinancialServiceTests(unittest.TestCase):
    def setUp(self):
        self.tmp = tempfile.TemporaryDirectory(prefix="sarafi-core-test-")
        self.db_path = Path(self.tmp.name) / "test.sqlite3"
        self.db = Database(self.db_path)
        self.svc = FinancialService(self.db)
        self.usd = Currency("USD", 2)
        self.afn = Currency("AFN", 2)
        self.svc.add_currency(self.usd, "US Dollar")
        self.svc.add_currency(self.afn, "Afghani")
        self.svc.add_account("cash", "Company Cash", "company")
        self.svc.add_account("alice", "Alice")
        self.svc.add_account("bob", "Bob")

    def tearDown(self):
        self.tmp.cleanup()

    def transfer_lines(self, amount="100.00"):
        money = Money.parse(self.usd, amount)
        return [Posting("alice", money, "debit"), Posting("bob", money, "credit")]

    def post_transfer(self, key=None, amount="100.00"):
        return self.svc.post_journal(
            operation_key=key or str(uuid4()), actor_id="tester", occurred_at=WHEN,
            description="fixture transfer", kind="internal_transfer", postings=self.transfer_lines(amount),
        )

    def test_balanced_transfer_posts_atomic_audit_and_outbox(self):
        result = self.post_transfer()
        self.assertFalse(result.duplicate)
        self.assertEqual(self.svc.account_balances("alice"), [{
            "account_id": "alice", "currency": "USD", "debit": "100.00",
            "credit": "0.00", "net_credit_minus_debit": "-100.00",
        }])
        self.assertEqual(self.svc.account_balances("bob")[0]["net_credit_minus_debit"], "100.00")
        self.assertEqual(self.svc.trial_balance(), [{
            "currency": "USD", "debit": "100.00", "credit": "100.00", "balanced": "true",
        }])
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM journal_entries").fetchone()[0], 1)
            self.assertEqual(conn.execute("SELECT count(*) FROM postings").fetchone()[0], 2)
            self.assertEqual(conn.execute("SELECT count(*) FROM audit_events").fetchone()[0], 1)
            self.assertEqual(conn.execute("SELECT count(*) FROM outbox WHERE delivered_at IS NULL").fetchone()[0], 1)

    def test_unbalanced_and_cross_currency_entries_are_rejected(self):
        with self.assertRaisesRegex(ValueError, "not balanced"):
            self.svc.post_journal(operation_key=str(uuid4()), actor_id="tester", occurred_at=WHEN,
                postings=[Posting("alice", Money.parse(self.usd, "10"), "debit"),
                          Posting("bob", Money.parse(self.usd, "9"), "credit")])
        with self.assertRaisesRegex(ValueError, "not balanced"):
            self.svc.post_journal(operation_key=str(uuid4()), actor_id="tester", occurred_at=WHEN,
                postings=[Posting("alice", Money.parse(self.usd, "10"), "debit"),
                          Posting("bob", Money.parse(self.afn, "10"), "credit")])
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM operations").fetchone()[0], 0)

    def test_idempotency_returns_original_and_rejects_payload_reuse(self):
        key = str(uuid4())
        first = self.post_transfer(key)
        second = self.post_transfer(key)
        self.assertFalse(first.duplicate)
        self.assertTrue(second.duplicate)
        self.assertEqual(first.operation_id, second.operation_id)
        with self.assertRaises(IdempotencyConflict):
            self.post_transfer(key, "101.00")
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM operations").fetchone()[0], 1)

    def test_reversal_is_append_only_and_restores_net_balance(self):
        original = self.post_transfer()
        reversal = self.svc.reverse_journal(operation_key=str(uuid4()), original_operation_id=original.operation_id,
            actor_id="supervisor", occurred_at=WHEN, reason="test correction")
        self.assertNotEqual(original.operation_id, reversal.operation_id)
        self.assertEqual(self.svc.account_balances("alice")[0]["net_credit_minus_debit"], "0.00")
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM operations").fetchone()[0], 2)
            self.assertEqual(conn.execute("SELECT count(*) FROM postings").fetchone()[0], 4)
            self.assertEqual(conn.execute("SELECT reversal_of FROM operations WHERE id=?", (reversal.operation_id,)).fetchone()[0], original.operation_id)
        with self.assertRaises(AlreadyReversed):
            self.svc.reverse_journal(operation_key=str(uuid4()), original_operation_id=original.operation_id,
                actor_id="supervisor", occurred_at=WHEN, reason="duplicate reversal")

    def test_database_constraint_failure_rolls_back_all_effects(self):
        with self.db.transaction() as conn:
            conn.execute("CREATE TRIGGER fail_audit BEFORE INSERT ON audit_events BEGIN SELECT RAISE(ABORT,'injected audit failure'); END")
        with self.assertRaisesRegex(Exception, "injected audit failure"):
            self.post_transfer()
        with self.db.connect() as conn:
            for table in ("operations", "journal_entries", "postings", "audit_events", "outbox"):
                self.assertEqual(conn.execute(f"SELECT count(*) FROM {table}").fetchone()[0], 0, table)

    def test_currency_scale_must_match_registered_currency(self):
        wrong_scale = Currency("USD", 3)
        amount = Money.parse(wrong_scale, "1.000")
        with self.assertRaisesRegex(ValueError, "scale mismatch"):
            self.svc.post_journal(operation_key=str(uuid4()), actor_id="tester", occurred_at=WHEN,
                postings=[Posting("alice", amount, "debit"), Posting("bob", amount, "credit")])
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM operations").fetchone()[0], 0)

    def test_foreign_key_rejects_unknown_account_atomically(self):
        amount = Money.parse(self.usd, "5.00")
        with self.assertRaises(Exception):
            self.svc.post_journal(operation_key=str(uuid4()), actor_id="tester", occurred_at=WHEN,
                postings=[Posting("missing", amount, "debit"), Posting("bob", amount, "credit")])
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM operations").fetchone()[0], 0)

    def test_concurrent_retry_with_same_key_creates_one_operation(self):
        key = str(uuid4())
        results = []
        failures = []
        barrier = threading.Barrier(2)
        def worker():
            try:
                barrier.wait()
                results.append(self.post_transfer(key))
            except BaseException as exc:  # surfaced in the main test thread
                failures.append(exc)
        threads = [threading.Thread(target=worker), threading.Thread(target=worker)]
        for thread in threads: thread.start()
        for thread in threads: thread.join(timeout=10)
        self.assertFalse(failures, failures)
        self.assertEqual(len(results), 2)
        self.assertEqual(sum(result.duplicate for result in results), 1)
        self.assertEqual(results[0].operation_id, results[1].operation_id)
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM operations").fetchone()[0], 1)

    def test_migration_is_repeatable(self):
        self.db.initialize()
        self.db.initialize()
        with self.db.connect() as conn:
            rows = conn.execute("SELECT version FROM schema_migrations ORDER BY version").fetchall()
            self.assertEqual([row[0] for row in rows], [1])

    def test_postings_and_audit_are_append_only(self):
        result = self.post_transfer()
        with self.db.connect() as conn:
            entry_id = conn.execute("SELECT id FROM journal_entries WHERE operation_id=?", (result.operation_id,)).fetchone()[0]
            posting_id = conn.execute("SELECT id FROM postings WHERE journal_entry_id=? LIMIT 1", (entry_id,)).fetchone()[0]
            audit_id = conn.execute("SELECT id FROM audit_events WHERE operation_id=?", (result.operation_id,)).fetchone()[0]
        for sql, params in [
            ("UPDATE postings SET debit_minor=0 WHERE id=?", (posting_id,)),
            ("DELETE FROM postings WHERE id=?", (posting_id,)),
            ("UPDATE audit_events SET actor_id='changed' WHERE id=?", (audit_id,)),
            ("DELETE FROM operations WHERE id=?", (result.operation_id,)),
        ]:
            with self.assertRaises(Exception):
                with self.db.transaction() as conn:
                    conn.execute(sql, params)
        with self.assertRaises(Exception):
            with self.db.transaction() as conn:
                conn.execute("UPDATE currencies SET scale=3 WHERE code='USD'")

    def test_amount_bounds_fail_without_float_overflow(self):
        sqlite_maximum = 9_223_372_036_854_775_807
        amount = Money.from_minor(self.usd, sqlite_maximum)
        self.svc.post_journal(operation_key=str(uuid4()), actor_id="tester", occurred_at=WHEN,
            postings=[Posting("alice", amount, "debit"), Posting("bob", amount, "credit")])
        too_large = Money.from_minor(self.usd, sqlite_maximum + 1)
        with self.assertRaises(OverflowError):
            self.svc.post_journal(operation_key=str(uuid4()), actor_id="tester", occurred_at=WHEN,
                postings=[Posting("alice", too_large, "debit"), Posting("bob", too_large, "credit")])
        with self.db.connect() as conn:
            self.assertEqual(conn.execute("SELECT count(*) FROM operations").fetchone()[0], 1)
        # Python integers remain exact; SQLite signed INTEGER bound is explicit at persistence.


if __name__ == "__main__":
    unittest.main()
