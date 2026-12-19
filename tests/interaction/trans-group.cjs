// «گروه به اساس» و افزایش نمبر انتقال — ماژول خالص TransNum، بدون DOM.
const fs = require('fs');
const path = require('path');
const root = path.resolve(__filename, '../../..');
let fails = 0;
const t = (name, cond) => { console.log(`[${cond ? 'OK' : 'FAIL'}] ${name}`); if (!cond) fails++; };
eval(fs.readFileSync(path.join(root, 'assets/js/trans-num.js'), 'utf8'));
const T = globalThis.TransNum;

t('bump preserves prefix and zero padding', T.bump('T-009') === 'T-010');
t('bump works on plain number', T.bump('5') === '6');
t('bump keeps a number-free value untouched', T.bump('abc') === 'abc');
t('bump handles trailing big numbers', T.bump('X/1999') === 'X/11000' ? false : T.bump('X/1999') === 'X/2000');

const rows = [
  { trans_num: '1', currency: 'USD', from_account: 'A', to_account: 'B', amount: 50, from_comm: 2, to_comm: 3 },
  { trans_num: '2', currency: 'AFN', from_account: 'B', to_account: 'A', amount: 6800, from_comm: 30 },
  { trans_num: '3', currency: 'USD', from_account: 'A', to_account: 'C', amount: 10, to_comm: 1 },
  { trans_num: '4', currency: 'USD', from_account: 'B', to_account: 'B', amount: 5, from_comm: 1, to_comm: 1 },
];
t('no grouping returns one flat group', T.group(rows, null).length === 1 && T.group(rows, null)[0].rows.length === 4);

const byFrom = T.group(rows, 'from_account');
t('group by from_account keeps distinct party order', byFrom.map(g => g.id).join(',') === 'A,B');
t('group contents preserved', byFrom[0].rows.length === 2 && byFrom[1].rows.length === 2);
const byTo = T.group(rows, 'to_account');
t('group by to_account extends over all receivers', byTo.map(g => g.id).join(',') === 'B,A,C');
const byCur = T.group(rows, 'currency');
t('group by currency => USD and AFN', byCur.map(g => g.id).join(',') === 'USD,AFN' && byCur[0].rows.length === 3);

const subsAll = T.subtotals(rows);
t('subtotal amounts per currency', subsAll.USD.amount === 65 && subsAll.AFN.amount === 6800);
t('subtotal from commissions per currency', subsAll.USD.from_comm === 3 && subsAll.AFN.from_comm === 30);
t('subtotal to commissions per currency', subsAll.USD.to_comm === 5 && subsAll.AFN.to_comm === 0);
const subsGroup = T.subtotals(byFrom[0].rows);
t('group subtotal only contains its own rows', subsGroup.USD.amount === 60 && subsGroup.USD.from_comm === 2 && subsGroup.USD.to_comm === 4);
t('missing commission fields count as zero', T.subtotals([{ currency: 'X', amount: 7 }]).X.from_comm === 0);
console.log(fails ? `FAILS: ${fails}` : 'trans-group checks passed: all');
process.exit(fails ? 1 : 0);
