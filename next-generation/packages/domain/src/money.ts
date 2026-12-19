const CURRENCY_CODE = /^[A-Z][A-Z0-9]{1,11}$/;
const MAX_SCALE = 9;

export class Currency {
  readonly code: string;
  readonly scale: number;

  constructor(code: string, scale: number) {
    if (!CURRENCY_CODE.test(code)) throw new RangeError("Currency code must be 2-12 uppercase ASCII letters/digits");
    if (!Number.isInteger(scale) || scale < 0 || scale > MAX_SCALE) {
      throw new RangeError(`Currency scale must be an integer from 0 to ${MAX_SCALE}`);
    }
    this.code = code;
    this.scale = scale;
    Object.freeze(this);
  }

  get factor(): bigint {
    return 10n ** BigInt(this.scale);
  }

  equals(other: Currency): boolean {
    return this.code === other.code && this.scale === other.scale;
  }
}

/** Exact amount represented as integer minor units. Floats are not accepted by this API. */
export class Money {
  readonly currency: Currency;
  readonly minor: bigint;

  private constructor(currency: Currency, minor: bigint) {
    this.currency = currency;
    this.minor = minor;
    Object.freeze(this);
  }

  static fromMinor(currency: Currency, minor: bigint): Money {
    return new Money(currency, minor);
  }

  static parse(currency: Currency, decimal: string): Money {
    if (typeof decimal !== "string" || !/^-?(?:0|[1-9]\d*)(?:\.\d+)?$/.test(decimal)) {
      throw new TypeError("Money must be supplied as a plain decimal string (never a JS number)");
    }
    const negative = decimal.startsWith("-");
    const unsigned = negative ? decimal.slice(1) : decimal;
    const [whole = "", fraction = ""] = unsigned.split(".");
    if (fraction.length > currency.scale) {
      throw new RangeError(`Amount exceeds ${currency.code} scale ${currency.scale}`);
    }
    const padded = fraction.padEnd(currency.scale, "0");
    const magnitude = BigInt(whole) * currency.factor + BigInt(padded || "0");
    return new Money(currency, negative ? -magnitude : magnitude);
  }

  toDecimalString(): string {
    const negative = this.minor < 0n;
    const magnitude = negative ? -this.minor : this.minor;
    if (this.currency.scale === 0) return `${negative ? "-" : ""}${magnitude}`;
    const whole = magnitude / this.currency.factor;
    const fraction = (magnitude % this.currency.factor).toString().padStart(this.currency.scale, "0");
    return `${negative ? "-" : ""}${whole}.${fraction}`;
  }

  add(other: Money): Money {
    this.assertSameCurrency(other);
    return new Money(this.currency, this.minor + other.minor);
  }

  subtract(other: Money): Money {
    this.assertSameCurrency(other);
    return new Money(this.currency, this.minor - other.minor);
  }

  negate(): Money {
    return new Money(this.currency, -this.minor);
  }

  private assertSameCurrency(other: Money): void {
    if (!this.currency.equals(other.currency)) {
      throw new RangeError("Currency mismatch; explicit, policy-controlled conversion is required");
    }
  }
}
