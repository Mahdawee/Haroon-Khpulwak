import fs from 'node:fs';
import { globSync } from 'node:fs';
import parserModule from '@babel/parser';
import { transformI18n } from './i18n-plugin.mjs';
const parser = parserModule.default || parserModule;
const dict = { ...JSON.parse(fs.readFileSync('src/i18n/strings.json','utf8')), ...JSON.parse(fs.readFileSync('src/i18n/manual.json','utf8')) };
const keys = new Set();
for (const f of globSync('src/**/*.tsx')) {
  const code = fs.readFileSync(f, 'utf8');
  const res = transformI18n(code, f);
  if (!res) continue;
  const ast = parser.parse(res.code, { sourceType: 'module', plugins: ['typescript','jsx'] });
  const walk = (n) => {
    if (!n || typeof n !== 'object') return;
    if (n.type === 'CallExpression' && n.callee?.type === 'Identifier' && n.callee.name === '__t') {
      const a = n.arguments[0];
      if (a?.type === 'StringLiteral') keys.add(a.value);
    }
    for (const k of Object.keys(n)) {
      if (k === 'loc' || k === 'start' || k === 'end') continue;
      const v = n[k];
      if (Array.isArray(v)) v.forEach(walk); else walk(v);
    }
  };
  walk(ast);
}
const norm = (k) => k.replace(/\s+/g,' ').trim();
const nd = new Set(Object.keys(dict).map(norm));
const missing = [...keys].filter((k) => !nd.has(norm(k)));
console.log('transformed keys', keys.size, 'dictionary', Object.keys(dict).length, 'missing', missing.length);
for (const k of missing.sort()) console.log('MISS', JSON.stringify(k));
