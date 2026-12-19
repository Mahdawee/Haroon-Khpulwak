import { Money } from "./money.js";

export type PostingSide = "debit" | "credit";

export interface PostingInput {
  readonly accountId: string;
  readonly amount: Money;
  readonly side: PostingSide;
}

export class Posting {
  readonly accountId: string;
  readonly amount: Money;
  readonly side: PostingSide;

  constructor(input: PostingInput) {
    if (!input.accountId.trim()) throw new TypeError("accountId is required");
    if (input.amount.minor <= 0n) throw new RangeError("Posting amount must be positive");
    if (input.side !== "debit" && input.side !== "credit") throw new TypeError("Unknown posting side");
    this.accountId = input.accountId;
    this.amount = input.amount;
    this.side = input.side;
    Object.freeze(this);
  }
}

export interface CurrencyTotals {
  readonly debitMinor: bigint;
  readonly creditMinor: bigint;
}

/** Every currency must balance independently; currencies are never netted against one another. */
export function validateBalanced(postings: readonly Posting[]): ReadonlyMap<string, CurrencyTotals> {
  if (postings.length < 2) throw new RangeError("A journal entry requires at least two postings");
  const totals = new Map<string, { debitMinor: bigint; creditMinor: bigint; scale: number }>();
  for (const posting of postings) {
    const code = posting.amount.currency.code;
    const current = totals.get(code) ?? { debitMinor: 0n, creditMinor: 0n, scale: posting.amount.currency.scale };
    if (current.scale !== posting.amount.currency.scale) {
      throw new RangeError(`Currency ${code} is used with inconsistent scales`);
    }
    if (posting.side === "debit") current.debitMinor += posting.amount.minor;
    else current.creditMinor += posting.amount.minor;
    totals.set(code, current);
  }
  for (const [code, total] of totals) {
    if (total.debitMinor !== total.creditMinor) {
      throw new RangeError(`Unbalanced journal in ${code}: debit=${total.debitMinor}, credit=${total.creditMinor}`);
    }
  }
  return new Map([...totals].map(([code, total]) => [code, Object.freeze({
    debitMinor: total.debitMinor,
    creditMinor: total.creditMinor,
  })]));
}
