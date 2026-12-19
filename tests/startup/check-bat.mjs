// Guard the Windows launcher against the regressions that broke it on laptops:
//   1) %-expansion of errorlevel inside parentheses (always-true stale value)
//   2) "-t %~dp0" docroot whose trailing backslash escapes the closing quote
//   3) LF-only checkout (cmd.exe misparses) — enforced via .gitattributes
import assert from 'node:assert/strict';
import fs from 'node:fs';

const bat = fs.readFileSync('start-sarafi.bat', 'utf8').replace(/\r/g, '');
const attr = fs.readFileSync('.gitattributes', 'utf8');
let n = 0;
const ok = (cond, msg) => { assert(cond, msg); n++; };

ok(!bat.includes('﻿'), 'no UTF-8 BOM before @echo off');
ok(bat.startsWith('@echo off'), 'first line is @echo off');
ok(!/%errorlevel%/i.test(bat), 'uses if [not] errorlevel, never stale %errorlevel% expansion');
ok(!/if\s+not\s+exist[^\n]*\(\s*$/m.test(bat) || !/\(\s*where\s/m.test(bat), 'no where-inside-parenthesized block');
ok(!/\s-t\s/i.test(bat), 'no -t docroot argument (quoting hazard)');
for (const line of bat.split('\n')) {
  if (/%~dp0\s*"/.test(line)) ok(/^\s*(pushd|popd)\b/i.test(line), `%~dp0+quote only in pushd/popd (internal, no argv hazard): ${line}`);
}
ok(/pushd "%~dp0"/.test(bat), 'works from its own folder');
ok(/chcp 65001/.test(bat), 'UTF-8 console for Persian messages');
ok(/for \/L %%P in \(8899,1,8908\)/.test(bat), 'free-port search range');
ok(/fsockopen\('127\.0\.0\.1',%1\)/.test(bat), 'port probe via PHP');
ok(/-S %SARAFI_BIND%:%PORT% router\.php/.test(bat), 'server start with router');
ok(/start "" \/min cmd \/c "timeout \/t 2 .*start %SARAFI_URL%/.test(bat), 'browser opens after server delay');

// Every goto/call target must exist exactly once as a label definition.
const defined = new Set(), referenced = new Set();
for (const m of bat.matchAll(/^\s*:(\w+)\s*$/gm)) defined.add(m[1]);
for (const m of bat.matchAll(/(?:goto|call)\s+:(\w+)/g)) referenced.add(m[1]);
ok(referenced.size > 0, 'script uses labels');
for (const label of referenced) ok(defined.has(label), `label defined: ${label}`);

// Every user-visible error path waits (pause) so the message can be read.
const errorPaths = (bat.match(/pause & exit \/b 1/g) || []).length;
ok(errorPaths >= 6, `error paths pause before exit (${errorPaths})`);

ok(/\*\.bat\s+text eol=crlf/.test(attr), 'git forces CRLF for .bat on Windows checkout');

// Rough quote hygiene: even number of double quotes per line.
for (const line of bat.split('\n')) {
  const q = (line.match(/"/g) || []).length;
  ok(q % 2 === 0, `balanced quotes: ${line}`);
}
console.log(`${n} Windows launcher checks passed`);
