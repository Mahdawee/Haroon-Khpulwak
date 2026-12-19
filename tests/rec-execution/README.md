# Detailed execution of one pending received hawala

PHP 8+ with PDO SQLite (or `php-wasm-cli`); fixtures are **memory-only**, never the
application database. Upload validation also needs PHP's standard image functions.

```sh
php tests/rec-execution/service.php
for case in success manager guest viewer method csrf csrf-array invalid array-id array-target missing target same-account done cancelled name long-name long-notes invalid-utf8 invalid-phone-utf8 phone tazkira date future mode confirmation stale file fake-upload large discarded log-failure; do
  php tests/rec-execution/api-case.php "$case"
done
for case in document document-manager document-guest document-viewer missing array orphan bad-mime backup backup-manager backup-viewer backup-guest; do
  php tests/rec-execution/private-api.php "$case"
done
php tests/rec-execution/router.php
npm test --prefix tests/interaction
```

Coverage:
- 103 service/rendering checks: required recipient name/phone/tazkira, optional
  identity documents, normalized phone digits, dates, cash/account destinations,
  explicit confirmation and a stale financial-snapshot guard.
- Atomic hawala transition + immutable receipt record + BLOB documents + status
  audit. Invalid/stale/duplicate/cancelled requests or document/log failures leave
  all finances and documents unchanged.
- Registration vs execution dates in cash/daybook, previous balances, statements,
  dated report ledger and CSV. Original amounts/rates/notes remain unchanged.
- Existing checkbox pass SQL is unchanged; migration triggers date future passes,
  capture pre-execution type/destination for Undo. Explicit Undo deletes receipt
  history/documents; old cancellation recovery remains a separate legacy path.
  Previously executed records with unknown execution dates are not backfilled.
- 32 endpoint cases; 12 private document/backup cases (including a real SQLite
  snapshot/reopen checking attachment bytes); 14 private static-route checks.
- 17 jsdom UI checks: mandatory inputs, cash/account toggle, confirmation/cancel,
  frozen multipart payload, size limits, double-submit lock, errors and retry UI.
- Customer/detail suite additionally verifies role/status links and raw notes.

`render.php [done]` renders the real page against sample in-memory data for browser
testing. Chromium smoke testing used that page, the bundled SweetAlert2 and the
real datepicker at desktop/mobile widths: cash/account, optional file, cancel,
multifield upload request, stale error, successful navigation to receipt. Browser
financial responses were mocked; no live transaction or real identity was used.

Private files are download-only through a writer-authorized endpoint. They are
stored in SQLite so full administrator backups include them. Deploy with the PHP
router or equivalent Apache/Nginx data-directory protection; see the root README.
JSON/CSV interchange is not a full identity-document backup.

WhatsApp work was explicitly deferred after the user selected official-only
integration; the existing optional WhatsApp module is unchanged by this feature.

## Single-view form, printable receipt and post-execution revisions

```sh
php tests/rec-execution/revisions.php
php tests/rec-execution/lifecycle.php
php tests/rec-execution/migration.php
php tests/rec-execution/sent-status.php
for role in admin manager viewer guest missing; do
  php tests/rec-execution/print-access.php "$role"
done
for case in success manager guest viewer method csrf csrf-array invalid array-id array-target missing target same-account pending cancelled name long-name long-notes invalid-utf8 invalid-phone-utf8 phone tazkira date future mode confirmation stale repassed file fake-upload large discarded log-failure; do
  php tests/rec-execution/api-case.php "$case" edit
done
```

47 revision/UI-render checks, 7 migration checks, 5 print-access cases and 33 edit
endpoint cases. A revision remains `done`, preserves original execution timestamp
and registration date, and never inserts another financial transaction. Date-only
edits relocate the existing cash/report leg; changing destination/type adjusts the
existing leg exactly once. The old bulk-pass account-to-company case remains
editable without silently forcing cash execution.

Revisions retain prior identity snapshots and attachments. Empty upload slots copy
the existing document; replacement uploads affect only the new active revision.
Retained BLOBs are copied into each immutable revision, so even metadata-only
edits with attachments increase database/backup size; the 10 MiB limit is per
revision, not per hawala history. An explicit active-record pointer prevents a later bulk pass from inheriting an
old cancelled recipient. Stale submissions (including identity-only concurrent
edits), rejected uploads or log failures roll back all changes.

`render.php new full` emits the real application shell against in-memory fixtures;
`edit`, `bulk`, `done` and `print` are also available. Chromium verified the entire
single-view form (no steps, tabs, secondary context popup or hidden data panels)
without page scrolling at 1366×768, 1536×864 and 375×812, including the actual
header/sidebar/footer, Select2 and datepicker. All identity fields, parties and six
attachment slots stay visible together. Smaller/zoomed screens may flow naturally;
no content is clipped to simulate fitting. A4 print was checked
as a single-page PDF, with navigation and form controls excluded. Browser financial
responses were mocked; no real transaction was executed.

Sent hawalas no longer expose an execution status/action. Cancellation is retained
as a separate marker, old records are not rewritten, and column preferences are
versioned so the former status column cannot accidentally hide the action column.


## Execution lifecycle and reproducible real-browser tests

`lifecycle.php` adds 19 checks using the actual, unchanged checkbox endpoint:
multiple rows, duplicate IDs, cancelled/done rows, duplicate submissions, cash and
account destinations, completing details without a second payment, and stale forms
after cancel/restore/re-pass. Fixtures use only an in-memory database.

A monotonic `execution_generation` advances on status changes and is included in
the form fingerprint. It prevents the ABA case: a new bulk execution can have
exactly the same financial fields, date, timestamp and empty receipt pointer as
an older execution. An old form must not attach that older recipient to the new
payment. A no-op status update or repeated migration does not change the token;
failed transactions roll the token back together with the financial changes.

Run the persistent Chromium suite with PHP 8+/PDO SQLite and Node.js 20+:

```sh
npm ci --prefix tests/rec-execution
cd tests/rec-execution
npx playwright install chromium
npm test
```

On a minimal Linux host, Playwright's system dependencies must also be installed.
`PHP_BIN` can select `php-wasm-cli` instead of native PHP. Existing browser
installations can be selected with `CHROMIUM_EXECUTABLE`; optional launch arguments
are a JSON array in `CHROMIUM_ARGS_JSON`. No development/live server is required.

The suite renders current PHP templates with the actual header/sidebar/footer,
intercepts all requests (no live financial writes or external network access), and
checks 18 complete forms: cash/account × new execution / single-execution edit /
checkbox completion × 1366×768 / 1536×864 / 375×812. It also checks large amounts, mobile
party details, mandatory identity, retained documents, cancellation without POST,
amendment routing, error recovery, collapsed history, the print link and a normal
single-page A4 PDF. A 1500-character unbroken note must wrap inside the print area;
long receipts may legitimately use additional pages rather than clipping text.


## Identity input and retained-attachment boundaries

```sh
php tests/rec-execution/input-limits.php
php tests/rec-execution/attachments.php
php tests/rec-execution/general-edit.php
```

- 47 input checks cover exact/over-limit ASCII, Persian and four-byte Unicode
  values, valid multiline notes (including multipart CRLF at the limit) and malformed UTF-8. Limits count Unicode code
  points, with an early byte bound, without requiring mbstring. Invalid input is
  rejected before either execution or revision can change financial/receipt data.
- 17 attachment checks cover the exact 2 MiB/file and 10 MiB/revision boundaries,
  six-file overflow on first execution, retained-plus-new overflow on amendment,
  all-five-slot preservation during metadata edits, replacing one large slot to
  make room for a sixth file, unchanged historical BLOBs and deletion cleanup.
  Test payloads and databases stay memory-only; no large assets are committed.
- 16 coordination checks invoke the existing general-edit API on an executed
  hawala, then exercise a stale and a fresh execution-information edit. General
  amount correction changes the current financial effect once; identity editing
  does not pay again. Dates, identity, old snapshots and attachments remain intact,
  and printing uses current amounts/parties plus active recipient information.


## Destructive execution Undo (received only)

```sh
php tests/rec-execution/undo.php
for case in success manager guest viewer method csrf csrf-array invalid array-id missing confirmation stale pending cancelled repassed log-failure; do
  php tests/rec-execution/api-case.php "$case" undo
done
for case in pending-cancelled pending-done done-cancelled done-pending; do
  php tests/rec-execution/status-guard.php "$case"
done
php tests/rec-execution/private-api.php undone
```

Only writers see Undo and only on `done` rows. The modal names the hawala and amount,
warns about permanent document/history removal, requires typing the hawala number,
and defaults to cancellation. The endpoint is POST-only, requires CSRF, explicit
confirmation and an up-to-date version, and serializes against execution/edit/undo.

35 checks cover cash/account/bulk reversal, unchanged original registration fields,
unchanged agent debt and other hawalas, removal of every identity revision and BLOB,
rollback on audit failure, reexecution, minimal Undo audit, origin cleanup and UI
visibility. The old received GET status route cannot execute/cancel/undo a current
row; only recovery of legacy `cancelled` records to pending remains available.
Deleted attachment URLs return 404. Repeated Undo is rejected, not applied twice.

The two execution-overwritten fields (`rec_type`, `to_account`) are captured by a
SQLite trigger **before** execution, including the unchanged checkbox endpoint.
Undo restores them, clears execution date/timestamp/pointer, deletes all receipt
revisions/files and detailed status records, and leaves one minimal operation audit
without private identity/documents. Existing general edits to original registration
fields (amount, rate, parties, notes) are not undone. Referenced original destination
accounts are protected from deletion while needed for Undo.

**Upgrade limitation:** legacy single execution can recover its original fields
from the active snapshot chain. Old checkbox executions without such a snapshot
cannot have their original type/destination reconstructed. Their Undo warning
explicitly requires acknowledgment that current type/destination are kept; no
account is guessed. New checkbox executions capture the original values reliably.
Previously deleted/unavailable origin accounts also require this explicit fallback.

Deletion here means removal from active application tables/download endpoints. Old
backups, downloaded files/printed copies and general activity logs are not erased;
this is not a forensic secure-erasure guarantee. All tests use in-memory fixtures.
