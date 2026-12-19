"""Pure accounting primitives; business workflows must supply explicit postings."""
from __future__ import annotations

from dataclasses import dataclass
from typing import Iterable

from .money import Currency, Money


@dataclass(frozen=True, slots=True)
class Posting:
    account_id: str
    amount: Money
    side: str  # "debit" or "credit"

    def __post_init__(self) -> None:
        if not self.account_id.strip():
            raise ValueError("account_id is required")
        if self.side not in ("debit", "credit"):
            raise ValueError("posting side must be debit or credit")
        if self.amount.minor <= 0:
            raise ValueError("posting amount must be positive; use the opposite side")

    @property
    def debit_minor(self) -> int:
        return self.amount.minor if self.side == "debit" else 0

    @property
    def credit_minor(self) -> int:
        return self.amount.minor if self.side == "credit" else 0


def validate_balanced(postings: Iterable[Posting]) -> tuple[Posting, ...]:
    rows = tuple(postings)
    if len(rows) < 2:
        raise ValueError("a journal entry requires at least two postings")
    sums: dict[Currency, list[int]] = {}
    for row in rows:
        bucket = sums.setdefault(row.amount.currency, [0, 0])
        bucket[0] += row.debit_minor
        bucket[1] += row.credit_minor
    if not sums:
        raise ValueError("empty posting set")
    unbalanced = {c.code: (d, cr) for c, (d, cr) in sums.items() if d != cr}
    if unbalanced:
        detail = ", ".join(f"{code}:debit={d},credit={cr}" for code, (d, cr) in sorted(unbalanced.items()))
        raise ValueError(f"journal is not balanced by currency ({detail})")
    return rows
