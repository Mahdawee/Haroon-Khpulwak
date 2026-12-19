"""Exact, currency-scaled money primitives. No binary floating point is accepted."""
from __future__ import annotations

from dataclasses import dataclass
from decimal import Decimal, InvalidOperation
import re

_CODE = re.compile(r"^[A-Z][A-Z0-9]{1,11}$")


@dataclass(frozen=True, slots=True)
class Currency:
    code: str
    scale: int

    def __post_init__(self) -> None:
        if not _CODE.fullmatch(self.code):
            raise ValueError("currency code must be 2-12 uppercase ASCII letters/digits")
        if not 0 <= self.scale <= 9:
            raise ValueError("currency scale must be between 0 and 9")

    @property
    def factor(self) -> int:
        return 10**self.scale


@dataclass(frozen=True, slots=True)
class Money:
    """An integer number of minor units for one explicitly-scaled currency."""

    currency: Currency
    minor: int

    def __post_init__(self) -> None:
        if isinstance(self.minor, bool) or not isinstance(self.minor, int):
            raise TypeError("minor amount must be an integer")

    @classmethod
    def parse(cls, currency: Currency, value: str | int | Decimal) -> "Money":
        if isinstance(value, float):
            raise TypeError("binary float is forbidden for money")
        try:
            amount = Decimal(value)
        except (InvalidOperation, ValueError) as exc:
            raise ValueError("invalid decimal amount") from exc
        if not amount.is_finite():
            raise ValueError("amount must be finite")
        scaled = amount * currency.factor
        if scaled != scaled.to_integral_value():
            raise ValueError(f"amount exceeds {currency.code} scale {currency.scale}")
        return cls(currency, int(scaled))

    @classmethod
    def from_minor(cls, currency: Currency, minor: int) -> "Money":
        return cls(currency, minor)

    def decimal_string(self) -> str:
        sign = "-" if self.minor < 0 else ""
        absolute = abs(self.minor)
        if self.currency.scale == 0:
            return f"{sign}{absolute}"
        factor = self.currency.factor
        return f"{sign}{absolute // factor}.{absolute % factor:0{self.currency.scale}d}"

    def _same_currency(self, other: "Money") -> None:
        if self.currency != other.currency:
            raise ValueError("currency mismatch; explicit conversion is required")

    def __add__(self, other: "Money") -> "Money":
        self._same_currency(other)
        return Money(self.currency, self.minor + other.minor)

    def __sub__(self, other: "Money") -> "Money":
        self._same_currency(other)
        return Money(self.currency, self.minor - other.minor)
