// Thin runner for tests/api-guards/syntax.php (single PHP boot).
import { execFileSync } from 'node:child_process';
const candidates = [process.env.PHP_BIN, '/tmp/phpwasm/node_modules/.bin/php-wasm-cli', 'php'].filter(Boolean);
let php = null;
for (const c of candidates) { try { execFileSync(c, ['-v'], { stdio: 'pipe' }); php = c; break; } catch {} }
if (!php) { console.log('SKIP syntax-guard: no PHP available'); process.exit(0); }
const out = execFileSync(php, ['tests/api-guards/syntax.php'], { stdio: 'pipe' }).toString().trim();
console.log(out.split('\n').at(-1));
process.exit(out.startsWith('OK') ? 0 : 1);
