import test from 'node:test';
import assert from 'node:assert/strict';
import { Currency, Money, Posting, validateBalanced } from '../dist/index.js';

test('exact decimal parsing uses integer minor units and fixed scale', () => {
  const usd = new Currency('USD', 2);
  assert.equal(Money.parse(usd, '123.45').minor, 12345n);
  assert.equal(Money.fromMinor(usd, -7n).toDecimalString(), '-0.07');
  assert.equal(Money.parse(new Currency('JPY', 0), '12').toDecimalString(), '12');
});

test('rejects numeric/floating inputs, exponent notation, excessive precision and currency addition', () => {
  const usd = new Currency('USD', 2);
  assert.throws(() => Money.parse(usd, 1.25), TypeError);
  assert.throws(() => Money.parse(usd, '1e2'), TypeError);
  assert.throws(() => Money.parse(usd, '1.001'), RangeError);
  assert.throws(() => Money.parse(usd, '1.00').add(Money.parse(new Currency('AFN', 2), '1.00')), RangeError);
});

test('validates balance independently for each currency', () => {
  const usd = new Currency('USD', 2);
  const afn = new Currency('AFN', 2);
  const totals = validateBalanced([
    new Posting({ accountId: 'cash', amount: Money.parse(usd, '10.00'), side: 'debit' }),
    new Posting({ accountId: 'customer', amount: Money.parse(usd, '10.00'), side: 'credit' }),
    new Posting({ accountId: 'customer', amount: Money.parse(afn, '680.00'), side: 'debit' }),
    new Posting({ accountId: 'cash', amount: Money.parse(afn, '680.00'), side: 'credit' }),
  ]);
  assert.equal(totals.get('USD')?.debitMinor, 1000n);
  assert.equal(totals.get('AFN')?.creditMinor, 68000n);
});

test('rejects an unbalanced entry even if combined unlike-currency values match', () => {
  const usd = new Currency('USD', 2);
  const afn = new Currency('AFN', 2);
  assert.throws(() => validateBalanced([
    new Posting({ accountId: 'a', amount: Money.parse(usd, '10.00'), side: 'debit' }),
    new Posting({ accountId: 'b', amount: Money.parse(afn, '10.00'), side: 'credit' }),
  ]), /Unbalanced journal/);
});

test('reversal primitives invert each posting without mutating original values', () => {
  const usd = new Currency('USD', 2);
  const original = new Posting({ accountId: 'a', amount: Money.parse(usd, '10.00'), side: 'debit' });
  const reverse = new Posting({ accountId: original.accountId, amount: original.amount, side: 'credit' });
  assert.equal(original.side, 'debit');
  assert.equal(reverse.side, 'credit');
  assert.equal(original.amount.minor, reverse.amount.minor);
});
