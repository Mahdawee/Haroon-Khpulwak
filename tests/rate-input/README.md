# Last-typed amount is the base

For journal exchange create/edit (debit AND credit) and exchange create/edit:

- Multiply: opposite amount = last typed amount × rate.
- Divide: opposite amount = last typed amount ÷ rate.
- This operator does not reverse when switching the input side.
- Rate/formula changes keep the last typed side as the base.
- Opening/saving an unchanged edit preserves stored amounts and the selected formula.
- Hawala behavior is outside this four-screen change; existing regression tests remain.

## Run

Requires Node compatible with jsdom 30 (Node 22.13+ or 24+) and PHP 8+.

```sh
cd tests/rate-input
npm ci
npm test
php server.php
```

`dom.cjs` runs the real app.js, both real PHP-page inline scripts, and the bundled
jQuery 3.7.1 inside jsdom. Select2/Bootstrap/network calls are stubbed; this is not a
full browser or database end-to-end test. It includes 118 checks across the input
matrix, market refresh, decimal typing, edit opening, hints and existing hawala paths.

`server.php` runs 29 checks against the actual exchange save-preparation functions
and the extracted journal fallback blocks, including unchanged legacy resaves.
It does not load config.php or touch the application database. If native PHP is not
available, the same test can run with `@php-wasm/cli`'s `php-wasm-cli` command.
