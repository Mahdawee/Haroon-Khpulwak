/**
 * آزمون بازگردانی بکاپ نسخهٔ PHP قدیمی
 * ------------------------------------------------------------------
 * این آزمون همان سناریوی گزارش‌شده را بازتولید می‌کند: دامپ SQLite با
 * نام‌های قدیمی (journal_entries/rec_hawala/…) که قبلاً بی‌صدا ۰ ردیف
 * وارد می‌کرد. اکنون باید همهٔ مشتری/سند/حواله‌ها ترجمه شوند.
 */
import { readFileSync } from "node:fs";
import { resolve } from "node:path";
import initSqlJs from "sql.js";
import { afterEach, beforeEach, describe, expect, it } from "vitest";
import {
  all, detachAdapter, installAdapter, type RunResult, type SqlAdapter, type SqlValue,
} from "../src/db/database";
import { importSqlDump } from "../src/db/sql-import";
import { importAppDbBytes, importLegacyDbBytes } from "../src/db/legacy";
import { ensureSeed, resetSeedCache } from "../src/db/seed";
import { clearCompanyCache, getCompany } from "../src/db/accounting";

class NodeAdapter implements SqlAdapter {
  readonly kind = "browser" as const;
  constructor(private db: any) {}
  async all<T = any>(sql: string, params: SqlValue[] = []): Promise<T[]> {
    const st = this.db.prepare(sql);
    try { if (params.length) st.bind(params as any[]); const out: T[] = []; while (st.step()) out.push(st.getAsObject() as T); return out; }
    finally { st.free(); }
  }
  async run(sql: string, params: SqlValue[] = []): Promise<RunResult> {
    if (params.length) { const st = this.db.prepare(sql); try { st.bind(params as any[]); st.step(); } finally { st.free(); } }
    else this.db.run(sql);
    const r = this.db.exec("SELECT last_insert_rowid() AS id");
    return { changes: this.db.getRowsModified(), lastInsertRowid: r.length ? Number(r[0].values[0][0]) : 0 };
  }
  async exec(sql: string) { this.db.run(sql); }
  async begin() { this.db.run("BEGIN"); }
  async commit() { this.db.run("COMMIT"); }
  async rollback() { try { this.db.run("ROLLBACK"); } catch { /* noop */ } }
  async persist() {}
  async fileBytes() { return this.db.export(); }
  async close() { this.db.close(); }
}

async function fresh() {
  const SQL = await initSqlJs();
  await installAdapter(new NodeAdapter(new SQL.Database()));
}

const extra = `
INSERT INTO "customers" (id,code,firstname,lastname,phone,email,account_no,address,ctype,created_at) VALUES('CUS-2','2','احمد','کریمی','0700','','1001','کابل','general','2024-01-01');
INSERT INTO "opening_balances" (customer_id,currency,debit,credit,date) VALUES('CUS-2','USD',1000,0,'2024-01-01');
INSERT INTO "journal_entries" (date,trans_type,account_id,journal_type,currency,amount,rate,paid_currency,paid_amount,recieved_currency,recieved_amount,description,mashkok,comm,created_at) VALUES('2024-01-02','credit','CUS-2','simple','USD',200,1,'USD',0,'USD',200,'واریز','0','0','2024-01-02 10:00:00');
INSERT INTO "transactions" (date,trans_num,currency,amount,from_account,to_account,from_comm,to_comm,description,mashkok,created_at) VALUES('2024-01-03','T1','USD',100,'CUS-2','CUS-COMPANY',2,0,'انتقال','0','2024-01-03 10:00:00');
INSERT INTO "sent_hawala" (date,hawala_num,send_currency,send_amount,rec_currency,rec_amount,rate,from_account,to_account,sender,receiver,province,description,status,created_at) VALUES('2024-01-04','H1','USD',300,'USD',300,1,'CUS-2','CUS-COMPANY','الف','ب','کابل','حواله','pending','2024-01-04 10:00:00');
INSERT INTO "rec_hawala" (date,hawala_num,send_currency,send_amount,rec_currency,rec_amount,rate,from_account,to_account,sender,receiver,province,description,status,created_at) VALUES('2024-01-05','H2','USD',400,'USD',400,1,'CUS-COMPANY','CUS-2','ج','د','کابل','حواله وارده','done','2024-01-05 10:00:00');
INSERT INTO "exchanges" (date,ex_type,sale_purchase,purchase_currency,purchase_amount,sale_currency,sale_amount,rate,formula,purchase_account,sale_account,description,profit_loss,created_at) VALUES('2024-01-06','cash','purchase','USD',100,'AFN',7000,70,'multiply','CUS-2','CUS-2','تبدیل',0,'2024-01-06 10:00:00');
INSERT INTO "cheques" (date,cheque_num,account_id,currency,amount,description,created_at) VALUES('2024-01-07','CH1','CUS-2','USD',50,'چک','2024-01-07 10:00:00');
INSERT INTO "expenses" (date,ex_type,title,category,currency1,amount1,description,created_at) VALUES('1403-01-01','expense','کرایه','1','USD',10,'کرایه','1403-01-01 10:00:00');
`;

describe("بکاپ نسخهٔ PHP قدیمی", () => {
  beforeEach(fresh);
  afterEach(async () => { await detachAdapter(); });

  it("دامپ .sql قدیمی را کامل ترجمه می‌کند (نه ۰ ردیف)", async () => {
    const sql = readFileSync(resolve(__dirname, "fixtures/legacy-php.sql"), "utf8");
    const res = await importSqlDump(sql + extra, { replace: true });
    expect(res.errors).toEqual([]);
    expect(res.rows).toBeGreaterThan(20);
    expect(res.sourceRows).toBeGreaterThan(20);

    const customers = await all<any>(`SELECT uid, firstname FROM customers ORDER BY id`);
    expect(customers.some((c) => c.uid === "CUS-2")).toBe(true);
    expect(customers.some((c) => c.uid === "CUS-COMPANY")).toBe(true);
    clearCompanyCache();
    expect((await getCompany()).uid).toBe("CUS-COMPANY");

    const jos = await all<any>(`SELECT * FROM journal`);
    expect(jos.length).toBe(1);
    expect(jos[0].recieved_amount).toBe("200");
    expect((await all(`SELECT * FROM sent_hawala`)).length).toBe(1);
    expect((await all(`SELECT * FROM recieved_hawala`)).length).toBe(1);
    expect((await all(`SELECT * FROM transactions`)).length).toBe(1);
    expect((await all(`SELECT * FROM exchange`)).length).toBe(1);
    expect((await all(`SELECT * FROM cheques`)).length).toBe(1);
    const exps = await all<any>(`SELECT * FROM expenses`);
    expect(exps.length).toBe(1);
    expect(Number(exps[0].expense_amount_1)).toBe(10);
    expect(exps[0].expense_currency_1).toBe("USD");
    expect(exps[0].expense_date).toBe("2024-03-20");
    expect((await all(`SELECT * FROM channels`)).length).toBe(4);
    expect((await all(`SELECT * FROM users`)).length).toBe(3);

    const pkr = await all<any>(`SELECT usd_rate, is_high FROM currencies WHERE uid='PKR'`);
    expect(Number(pkr[0].usd_rate)).toBeCloseTo(282.5);
    expect(pkr[0].is_high).toBe("no");
    const eur = await all<any>(`SELECT usd_rate, is_high FROM currencies WHERE uid='EUR'`);
    expect(Number(eur[0].usd_rate)).toBeCloseTo(1.06);
    expect(eur[0].is_high).toBe("yes");

    const bal = await all<any>(`SELECT currency, SUM(CAST(debit AS REAL))-SUM(CAST(credit AS REAL)) AS b
                                FROM statement WHERE customer='CUS-2' GROUP BY currency ORDER BY currency`);
    expect(bal.find((x) => x.currency === "AFN")?.b).toBeCloseTo(7000);
    expect(bal.find((x) => x.currency === "USD")?.b).toBeCloseTo(702);
  }, 60000);

  it("فایل .db خود برنامه را در هر دو محیط بازیابی می‌کند", async () => {
    resetSeedCache();
    await ensureSeed();
    const before = Number(await (await import("../src/db/database")).scalar(`SELECT COUNT(*) FROM journal`));
    const bytes = await (await import("../src/db/database")).db().fileBytes();
    expect(bytes?.length).toBeGreaterThan(1000);

    const SQL = await initSqlJs();
    await installAdapter(new NodeAdapter(new SQL.Database()));
    const res = await importAppDbBytes(bytes!);
    expect(res.errors).toEqual([]);
    expect(Number(await (await import("../src/db/database")).scalar(`SELECT COUNT(*) FROM journal`))).toBe(before);
    expect(Number(await (await import("../src/db/database")).scalar(`SELECT COUNT(*) FROM customers`))).toBe(22);
  }, 60000);

  it("فایل .db قدیمی را بدون sqlite3 CLI می‌خواند", async () => {
    const bytes = new Uint8Array(readFileSync(resolve(__dirname, "fixtures/legacy-php.db")));
    const res = await importLegacyDbBytes(bytes);
    expect(res.errors).toEqual([]);
    expect(res.rows).toBeGreaterThan(20);
    expect((await all(`SELECT * FROM currencies`)).length).toBe(18);
    expect((await all(`SELECT * FROM users`)).length).toBe(3);
    expect((await all(`SELECT * FROM customers`)).some((c: any) => c.uid === "CUS-COMPANY")).toBe(true);
  }, 60000);
});
