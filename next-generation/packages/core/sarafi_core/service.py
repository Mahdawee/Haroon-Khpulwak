"""Application service for atomic, idempotent, balanced journal operations."""
from __future__ import annotations

from dataclasses import dataclass
from datetime import datetime, timezone
import hashlib
import json
import sqlite3
from typing import Iterable
from uuid import UUID, uuid4

from .database import Database
from .ledger import Posting, validate_balanced
from .money import Currency, Money


class IdempotencyConflict(Exception):
    """An operation key was reused with a different payload."""


class AlreadyReversed(Exception):
    pass


@dataclass(frozen=True, slots=True)
class OperationResult:
    operation_id: str
    journal_entry_id: str
    duplicate: bool


def _now() -> str:
    return datetime.now(timezone.utc).isoformat(timespec="microseconds")


def _uuid(value: str, field: str) -> str:
    try:
        return str(UUID(value))
    except (ValueError, AttributeError, TypeError) as exc:
        raise ValueError(f"{field} must be a UUID") from exc


def _parse_iso(value: str, field: str) -> str:
    if not isinstance(value, str) or not value:
        raise ValueError(f"{field} is required")
    try:
        parsed = datetime.fromisoformat(value.replace("Z", "+00:00"))
    except ValueError as exc:
        raise ValueError(f"{field} must be an ISO-8601 timestamp") from exc
    if parsed.tzinfo is None:
        raise ValueError(f"{field} must include a timezone")
    return parsed.astimezone(timezone.utc).isoformat(timespec="microseconds")


class FinancialService:
    def __init__(self, database: Database) -> None:
        self.db = database
        self.db.initialize()

    def add_currency(self, currency: Currency, name: str) -> None:
        if not name.strip():
            raise ValueError("currency name is required")
        with self.db.transaction() as conn:
            conn.execute(
                "INSERT INTO currencies(code,scale,name,created_at) VALUES(?,?,?,?)",
                (currency.code, currency.scale, name.strip(), _now()),
            )

    def add_account(self, account_id: str, name: str, account_type: str = "customer") -> None:
        if not account_id.strip() or not name.strip() or not account_type.strip():
            raise ValueError("account id, name and type are required")
        with self.db.transaction() as conn:
            conn.execute(
                "INSERT INTO accounts(id,name,account_type,created_at) VALUES(?,?,?,?)",
                (account_id.strip(), name.strip(), account_type.strip(), _now()),
            )

    def post_journal(
        self,
        *,
        operation_key: str,
        actor_id: str,
        occurred_at: str,
        postings: Iterable[Posting],
        description: str = "",
        kind: str = "journal",
        reversal_of: str | None = None,
    ) -> OperationResult:
        key = _uuid(operation_key, "operation_key")
        actor = actor_id.strip()
        if not actor:
            raise ValueError("actor_id is required")
        if not isinstance(description, str):
            raise TypeError("description must be a string")
        if not kind.strip():
            raise ValueError("operation kind is required")
        occurred = _parse_iso(occurred_at, "occurred_at")
        if reversal_of is not None:
            reversal_of = _uuid(reversal_of, "reversal_of")
        rows = validate_balanced(postings)
        payload = {
            "operation_key": key,
            "kind": kind,
            "occurred_at": occurred,
            "description": description,
            "reversal_of": reversal_of,
            "postings": [
                {"account_id": row.account_id, "currency": row.amount.currency.code,
                 "minor": row.amount.minor, "side": row.side}
                for row in rows
            ],
        }
        canonical = json.dumps(payload, ensure_ascii=False, sort_keys=True, separators=(",", ":"))
        payload_hash = hashlib.sha256(canonical.encode("utf-8")).hexdigest()
        event_time = _now()
        operation_id = str(uuid4())
        entry_id = str(uuid4())
        try:
            with self.db.transaction() as conn:
                existing = conn.execute(
                    "SELECT id,payload_sha256 FROM operations WHERE operation_key=?", (key,)
                ).fetchone()
                if existing:
                    if existing["payload_sha256"] != payload_hash:
                        raise IdempotencyConflict("operation key already exists with a different payload")
                    entry = conn.execute("SELECT id FROM journal_entries WHERE operation_id=?", (existing["id"],)).fetchone()
                    if entry is None:
                        raise RuntimeError("integrity error: operation has no journal entry")
                    return OperationResult(existing["id"], entry["id"], True)
                if reversal_of is not None:
                    original = conn.execute("SELECT id FROM operations WHERE id=?", (reversal_of,)).fetchone()
                    if original is None:
                        raise ValueError("reversal target does not exist")
                    if conn.execute("SELECT 1 FROM operations WHERE reversal_of=?", (reversal_of,)).fetchone():
                        raise AlreadyReversed("operation already has a reversal")
                currency_scales = {row.amount.currency.code: row.amount.currency.scale for row in rows}
                for code, scale in currency_scales.items():
                    stored = conn.execute("SELECT scale FROM currencies WHERE code=?", (code,)).fetchone()
                    if stored is None:
                        raise ValueError(f"currency is not registered: {code}")
                    if stored["scale"] != scale:
                        raise ValueError(f"currency scale mismatch for {code}: expected {stored['scale']}, got {scale}")
                conn.execute(
                    "INSERT INTO operations(id,operation_key,payload_sha256,kind,occurred_at,accepted_at,reversal_of) VALUES(?,?,?,?,?,?,?)",
                    (operation_id, key, payload_hash, kind, occurred, event_time, reversal_of),
                )
                conn.execute(
                    "INSERT INTO journal_entries(id,operation_id,description,created_at) VALUES(?,?,?,?)",
                    (entry_id, operation_id, description, event_time),
                )
                for line_no, row in enumerate(rows, start=1):
                    conn.execute(
                        "INSERT INTO postings(id,journal_entry_id,account_id,currency_code,debit_minor,credit_minor,line_no) VALUES(?,?,?,?,?,?,?)",
                        (str(uuid4()), entry_id, row.account_id, row.amount.currency.code,
                         row.debit_minor, row.credit_minor, line_no),
                    )
                audit_id = str(uuid4())
                conn.execute(
                    "INSERT INTO audit_events(id,operation_id,actor_id,event_type,event_json,created_at) VALUES(?,?,?,?,?,?)",
                    (audit_id, operation_id, actor, "financial_operation", canonical, event_time),
                )
                outbox_event = str(uuid4())
                outbox_payload = json.dumps(
                    {"event_id": outbox_event, "operation_id": operation_id,
                     "payload_sha256": payload_hash, "payload": payload},
                    ensure_ascii=False, sort_keys=True, separators=(",", ":"),
                )
                conn.execute(
                    "INSERT INTO outbox(event_id,operation_id,payload_json,created_at) VALUES(?,?,?,?)",
                    (outbox_event, operation_id, outbox_payload, event_time),
                )
            return OperationResult(operation_id, entry_id, False)
        except sqlite3.IntegrityError as exc:
            if reversal_of is not None and "reversal" in str(exc).lower():
                raise AlreadyReversed("operation already has a reversal") from exc
            raise

    def reverse_journal(
        self,
        *, operation_key: str,
        original_operation_id: str,
        actor_id: str,
        occurred_at: str,
        reason: str,
    ) -> OperationResult:
        original_id = _uuid(original_operation_id, "original_operation_id")
        if not reason.strip():
            raise ValueError("a reversal reason is required")
        conn = self.db.connect()
        try:
            original = conn.execute(
                "SELECT je.id,je.description FROM journal_entries je JOIN operations o ON o.id=je.operation_id WHERE o.id=?",
                (original_id,),
            ).fetchone()
            if original is None:
                raise ValueError("original operation does not exist")
            lines = conn.execute(
                "SELECT p.account_id,p.currency_code,p.debit_minor,p.credit_minor,c.scale "
                "FROM postings p JOIN currencies c ON c.code=p.currency_code "
                "WHERE p.journal_entry_id=? ORDER BY p.line_no", (original["id"],)
            ).fetchall()
            currencies = {row["currency_code"]: Currency(row["currency_code"], row["scale"]) for row in lines}
            reversed_lines = [
                Posting(row["account_id"], Money(currencies[row["currency_code"]],
                        row["debit_minor"] + row["credit_minor"]),
                        "credit" if row["debit_minor"] else "debit")
                for row in lines
            ]
        finally:
            conn.close()
        return self.post_journal(
            operation_key=operation_key, actor_id=actor_id, occurred_at=occurred_at,
            postings=reversed_lines, description=f"Reversal: {reason.strip()}",
            kind="reversal", reversal_of=original_id,
        )

    def account_balances(self, account_id: str) -> list[dict[str, str]]:
        conn = self.db.connect()
        try:
            rows = conn.execute(
                "SELECT p.currency_code,c.scale,sum_int_text(p.debit_minor) AS debit_minor,"
                "sum_int_text(p.credit_minor) AS credit_minor "
                "FROM postings p JOIN currencies c ON c.code=p.currency_code "
                "JOIN journal_entries j ON j.id=p.journal_entry_id "
                "WHERE p.account_id=? GROUP BY p.currency_code,c.scale ORDER BY p.currency_code",
                (account_id,),
            ).fetchall()
            result = []
            for row in rows:
                currency = Currency(row["currency_code"], row["scale"])
                debit = int(row["debit_minor"] or 0)
                credit = int(row["credit_minor"] or 0)
                result.append({
                    "account_id": account_id,
                    "currency": currency.code,
                    "debit": Money(currency, debit).decimal_string(),
                    "credit": Money(currency, credit).decimal_string(),
                    "net_credit_minus_debit": Money(currency, credit - debit).decimal_string(),
                })
            return result
        finally:
            conn.close()

    def trial_balance(self) -> list[dict[str, str]]:
        conn = self.db.connect()
        try:
            rows = conn.execute(
                "SELECT p.currency_code,c.scale,sum_int_text(p.debit_minor) AS debit_minor,"
                "sum_int_text(p.credit_minor) AS credit_minor FROM postings p "
                "JOIN currencies c ON c.code=p.currency_code GROUP BY p.currency_code,c.scale ORDER BY p.currency_code"
            ).fetchall()
            result = []
            for row in rows:
                currency = Currency(row["currency_code"], row["scale"])
                debit = int(row["debit_minor"] or 0)
                credit = int(row["credit_minor"] or 0)
                result.append({"currency": currency.code,
                               "debit": Money(currency, debit).decimal_string(),
                               "credit": Money(currency, credit).decimal_string(),
                               "balanced": str(debit == credit).lower()})
            return result
        finally:
            conn.close()
