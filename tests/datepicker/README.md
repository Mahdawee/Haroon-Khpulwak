# Lightweight calendar regression checks

```sh
npm ci --prefix tests/datepicker
npm test --prefix tests/datepicker
```

Requires Node 22.13+ (or 24+) for jsdom 30. These are development-only dependencies;
the application's datepicker remains standalone, offline JavaScript and CSS.

The test uses the actual datepicker script and bundled jQuery 3.7.1. It covers:

- Gregorian dates in Persian, Pashto and English; leap years and century rules.
- Lazy creation of one reusable popup, cached year options, no duplicate focus/click render.
- Picking, typing, Persian digits, today, clearing, required/min/max and readonly inputs.
- ISO form submission, programmatic jQuery updates and restoring form defaults.
- Keyboard navigation, focus restoration, modal placement, and refresh idempotency.
- Solar/Hijri calendar round-trip regressions.

A separate Chromium smoke check on a standalone fixture verified desktop and
360px mobile bounds, picking dates, and 100 month transitions without JS errors.
Observed synchronous month-navigation work was approximately 0.1ms median / 0.8ms
p95 in the sandbox (not a full-app rendering benchmark or a device-wide guarantee).
