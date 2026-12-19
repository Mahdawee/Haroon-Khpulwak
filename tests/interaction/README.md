# Notifications, manual sharing and receipt execution UI

```sh
npm ci --prefix tests/interaction
npm test --prefix tests/interaction
php tests/whatsapp-share/service.php
php tests/customer-details/run.php
```

Node 22.13+ (or 24+) for jsdom; PHP 8+ with PDO SQLite. Development-only packages.

The JS tests cover escaped text, dismissal, pause/resume, redirect replay, single-use
messages, stack limits, explicit sharing approval, selecting rows, cancelled rows,
individual-only previews, previous/next boundaries, per-item edits and approval,
long-message copying, optional notes, stale responses and clearing previews.
Receipt UI tests cover required fields, cash/account destination toggling,
confirmation/cancellation, multipart CSRF POST, a frozen reviewed payload,
in-flight locking, file-size validation and server/network errors.
The PHP sharing tests use SQLite memory; no real WhatsApp messages are sent.

Additional Chromium smoke checks used real jQuery/DataTables to check page-to-page
selection, native-dialog toasts, desktop/mobile fit and the manual-link workflow.
They used mocked preview responses and did not contact WhatsApp.

Endpoint/auth/feature-flag cases (each uses an isolated HTTP harness and SQLite memory):

```sh
for case in success guest viewer method csrf disabled invalid large cancelled missing; do
  php tests/whatsapp-share/api-case.php "$case"
done
```

The harness executes production authorization helpers and endpoint code, not the
application DB bootstrap; it checks HTTP status and unchanged financial records.

Receipt execution service/API tests and financial invariants: see `tests/rec-execution/README.md`.

The single-view execution form has 10 checks (`rec-single-view.cjs`): all sections
stay visible, identity/account/confirmation validation, amendment-only POST and
CSRF/version/error handling. The former wizard is intentionally removed.

`rec-undo.cjs` adds 11 destructive-undo checks: a serious warning with typed hawala
number, safe cancel default, duplicate-click lock, POST/CSRF/version, no request on
cancel, error recovery and explicit disclosure of unknown legacy registration data.
