# Customer deletion and transaction narratives

Run on PHP 8+ with PDO SQLite:

```sh
php tests/customer-details/run.php
```

In environments without native PHP, the same suite runs under
`@php-wasm/cli` via `php-wasm-cli tests/customer-details/run.php`.

The suite uses the actual schema/migrations in **SQLite memory**, production
helpers, page templates and CSV code. It never bootstraps or modifies the live DB.

Coverage (148 checks):
- All 11 customer-reference columns across the seven financial source tables.
- Both sides, pending/done/cancelled status, zero amounts/zero-net balances.
- Company/configured expense account protection; parameter binding and rollback
  on query failure; successful deletion only after references are removed.
- Narratives only in the cash daybook and customer statements; the جمع/بنام
  journal list shows only the original user note. Other ordinary lists,
  fax and vouchers keep their existing concise fields without duplicate narration.
- Precise stored rate and equivalent amounts; hawala narratives contain only
  the number/sender/receiver, with no status, direction, commissions or extra note.
- Raw user-note preservation, empty notes and escaping at HTML boundaries.
- Names in narratives have no account codes or parentheses; CSV keeps raw notes
  without an extra generated-detail column.
- Pending receipt links to a separate CSRF-protected identity/execution form;
  no execution action for viewers or done rows.
- Account ledger totals and raw notes unchanged by rendering.

These are server-side integration tests; they do not simulate browser navigation.
