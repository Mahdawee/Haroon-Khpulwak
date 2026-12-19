# Optional sent-hawala sharing — MANUAL mode

This is a detachable **message-preparation module**, not a WhatsApp Cloud API
integration. The authenticated internal API only reads selected sent hawalas and
returns a preview. The operator opens WhatsApp, chooses an existing group/chat and
confirms sending there. The app never claims delivery or marks a hawala as passed.

## Use

1. On Sent Hawalas, click **واتسپ** for one row or select checkboxes for several.
2. Review each selected hawala separately using Previous/Next or the dropdown.
   Ten selected hawalas produce ten independent messages, never one combined text.
3. Internal account identifiers and commissions are never included. The operator
   may explicitly include the original note (off by default), or edit the preview.
4. Review the recipients/data, check the acknowledgement, then open WhatsApp.
5. For a long individual message, copy it first, open WhatsApp Web and paste it.
6. After sending, return and choose the next hawala. Every item needs its own review
   and approval; edits are retained while moving between items in the open preview.
   Re-fetching (including changing the note option) replaces drafts with fresh text.

Selection is held in memory across table pages. “Select current page” only selects
that page. Maximum batch: 50; cancelled or missing rows reject the whole preview.
No QR, tokens for external services, background service, fees, or account linkage.
Local preview/copy works offline; opening/sending in WhatsApp requires internet.
Only admin/manager roles can use this module; viewer access is rejected by the API.

## Disable / remove safely

- Create an empty file `modules/whatsapp_share/DISABLED`, **or** set the environment
  variable `SARAFI_WHATSAPP_SHARE=0`. This disables both mounting and the API.
- To uninstall: delete **only** `modules/whatsapp_share/`. The guarded include at
  the end of `pages/sent_hawala.php` checks `is_file()` and becomes a no-op.
- There are no application-table migrations, saved group IDs, credentials, or
  message logs to remove. The sole session value is a CSRF token.
- Removing this module cannot remove a WhatsApp message already sent by a user.

## Internal API

`POST modules/whatsapp_share/api.php` with the current logged-in session,
`X-CSRF-Token` from the mounted widget, and JSON:

```json
{"ids":[12,13],"include_note":false}
```

It validates roles, feature flag, method, CSRF, body size, row IDs and status.
Response: `{ok:true, items:[{id,number,text}]}`; there is no combined message. No financial writes
or outgoing server requests. No financial-status endpoint is ever called.

Potential later automatic integration must be a separate, explicitly approved
adapter; manual sharing cannot verify membership, delivery, or prevent repeated
manual sends. Review the group members before sharing financial/person data.
