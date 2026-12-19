#!/usr/bin/env python3
"""Run a disposable, synthetic two-account posting demo (writes only a temp DB)."""
from __future__ import annotations

import argparse
from pathlib import Path
import sys
import tempfile
from uuid import uuid4

ROOT = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(ROOT / "packages" / "core"))

from sarafi_core import Currency, FinancialService, Money, Posting  # noqa: E402
from sarafi_core.database import Database  # noqa: E402


def run(db_path: Path) -> None:
    service = FinancialService(Database(db_path))
    usd = Currency("USD", 2)
    service.add_currency(usd, "US Dollar")
    service.add_account("company-cash", "Company cash", "company")
    service.add_account("synthetic-customer", "Synthetic customer", "customer")
    amount = Money.parse(usd, "25.00")
    result = service.post_journal(
        operation_key=str(uuid4()), actor_id="demo-operator",
        occurred_at="2026-01-15T12:00:00Z", description="Synthetic demo transfer",
        kind="demo_transfer", postings=[
            Posting("synthetic-customer", amount, "debit"),
            Posting("company-cash", amount, "credit"),
        ],
    )
    print(f"DB: {db_path}")
    print(f"Operation: {result.operation_id} (duplicate={result.duplicate})")
    print("Customer balance:", service.account_balances("synthetic-customer"))
    print("Company balance:", service.account_balances("company-cash"))
    print("Trial balance:", service.trial_balance())


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--db", type=Path, help="explicit NEW/test database path; never point this at the legacy app")
    args = parser.parse_args()
    if args.db:
        run(args.db.resolve())
    else:
        with tempfile.TemporaryDirectory(prefix="sarafi-generation-next-") as directory:
            run(Path(directory) / "demo.sqlite3")


if __name__ == "__main__":
    main()
