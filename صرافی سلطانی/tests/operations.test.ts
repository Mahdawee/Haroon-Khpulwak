// @vitest-environment jsdom
import { beforeAll, describe, expect, it } from "vitest";
import initSqlJs from "sql.js";
import { readFileSync } from "node:fs";
import { resolve } from "node:path";
import { all, first, installAdapter, scalar, type RunResult, type SqlAdapter, type SqlValue } from "../src/db/database";
import { importSqlDump } from "../src/db/sql-import";
import {
  createExchange, createReceivedHawala, createSentHawala, createTransactions,
  currencies, deleteByUid, getCompany, passReceivedHawala, cancelReceivedHawala,
} from "../src/db/accounting";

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

const date = "2026-12-19";
let accounts: any[] = [];
let usd = "";
let afn = "";

describe("عملیات تجاری", () => {
  beforeAll(async () => {
    const SQL = await initSqlJs();
    await installAdapter(new NodeAdapter(new SQL.Database()));
    await importSqlDump(readFileSync(resolve(__dirname, "../../first.sql"), "utf8"), { replace: true });
    accounts = await all<any>(`SELECT uid, firstname, lastname FROM customers WHERE COALESCE(is_customer,'yes')='yes' AND COALESCE(built_in,'no')<>'yes' LIMIT 4`);
    const cs = await currencies();
    usd = cs.find((c) => c.name.includes("دالر"))!.uid;
    afn = cs.find((c) => c.name.includes("افغانی"))!.uid;
  }, 60000);

  it("حوالهٔ ارسالی نقدی با کمیشن ثبت می‌شود", async () => {
    const company = await getCompany();
    const before = Number(await scalar(`SELECT COUNT(*) FROM sent_hawala`));
    const n = await createSentHawala([{
      date, hawalaType: "sent_hawala_cash", hawalaIsRate: "simple",
      hawalaNum: "900001", sender: "احمد", receiver: "محمود",
      sendCurrency: usd, sendAmount: 1000, creditCommissionCurrency: afn, creditCommission: 200,
      description: "آزمون حواله",
    }]);
    expect(n).toBe(1);
    expect(Number(await scalar(`SELECT COUNT(*) FROM sent_hawala`))).toBe(before + 1);
    const h = await first<any>(`SELECT * FROM sent_hawala WHERE hawala_num='900001'`);
    expect(h.from_account).toBe(company.uid);
    const st = await all<any>(`SELECT * FROM statement WHERE module_uid=?`, [h.uid]);
    expect(st.length).toBeGreaterThan(0);
  });

  it("حوالهٔ دریافتی، پاس و لغو می‌شود", async () => {
    const n = await createReceivedHawala([{
      date, recHawalaType: "rec_hawala_with_account", hawalaIsRate: "simple",
      fromAccount: accounts[0].uid, toAccount: accounts[1].uid, hawalaNum: "900002",
      sender: "کریم", receiver: "رحیم", sendCurrency: usd, sendAmount: 500,
      commissionCurrency: afn, commission: 100, description: "آزمون دریافتی", status: "pending",
    }]);
    expect(n).toBe(1);
    const h = await first<any>(`SELECT * FROM recieved_hawala WHERE rec_hawala_num='900002'`);
    await passReceivedHawala(h.uid, accounts[1].uid, date);
    const passed = await first<any>(`SELECT status FROM recieved_hawala WHERE uid=?`, [h.uid]);
    expect(passed.status).toBe("passed");
    await cancelReceivedHawala(h.uid);
    const cancelled = await first<any>(`SELECT cancelled FROM recieved_hawala WHERE uid=?`, [h.uid]);
    expect(String(cancelled.cancelled)).toBe("yes");
  });

  it("تبادله دوطرفه قید و سود ثبت می‌کند", async () => {
    const n = await createExchange([{
      date, exchangeType: "cash_exchange", salePurchase: "purchase",
      purchaseCurrency: usd, saleCurrency: afn, rate: 72.5,
      purchaseAmount: 100, saleAmount: 7250, profitLoss: 15, profitStatus: "profit",
      description: "آزمون تبادله",
    }]);
    expect(n).toBe(1);
    const ex = await first<any>(`SELECT * FROM exchange ORDER BY id DESC LIMIT 1`);
    expect(Number(ex.purchase_amount)).toBe(100);
    const st = await all<any>(`SELECT * FROM statement WHERE module_uid=?`, [ex.uid]);
    expect(st.length).toBe(2);
    const net = st.reduce((s, r) => s + Number(r.debit) - Number(r.credit), 0);
    expect(Math.abs(net)).toBeLessThan(10000);
  });

  it("انتقال بین دو حساب انجام و حذف می‌شود", async () => {
    const n = await createTransactions([{
      date, currency: usd, amount: 250, fromAccount: accounts[0].uid, toAccount: accounts[2].uid,
      fromCommission: 5, toCommission: 0, description: "آزمون انتقال", status: "pending",
    }]);
    expect(n).toBe(1);
    const tx = await first<any>(`SELECT * FROM transactions ORDER BY id DESC LIMIT 1`);
    const before = Number(await scalar(`SELECT COUNT(*) FROM statement WHERE module_uid=?`, [tx.uid]));
    expect(before).toBeGreaterThan(0);
    await deleteByUid("Transaction", tx.uid);
    expect(Number(await scalar(`SELECT COUNT(*) FROM statement WHERE module_uid=?`, [tx.uid]))).toBe(0);
  });
});
