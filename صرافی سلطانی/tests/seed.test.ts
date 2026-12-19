// @vitest-environment jsdom
import { beforeAll, describe, expect, it } from "vitest";
import initSqlJs from "sql.js";
import { installAdapter, scalar, type RunResult, type SqlAdapter, type SqlValue } from "../src/db/database";
import { ensureSeed, CUR } from "../src/db/seed";
import { ensureDefaultAdmin, login } from "../src/db/auth";
import { dashboardData, customerList } from "../src/db/queries";
import { currencies } from "../src/db/accounting";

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

describe("دیتابیس خالی — دادهٔ نمونه", () => {
  beforeAll(async () => {
    const SQL = await initSqlJs();
    await installAdapter(new NodeAdapter(new SQL.Database()));
  }, 30000);

  it("دادهٔ نمونه کامل ساخته می‌شود", async () => {
    await ensureSeed();
    const customers = Number(await scalar(`SELECT COUNT(*) FROM customers`));
    const journals = Number(await scalar(`SELECT COUNT(*) FROM journal`));
    const stmts = Number(await scalar(`SELECT COUNT(*) FROM statement`));
    const cs = await currencies();
    console.log({ customers, journals, stmts, currencies: cs.length });
    expect(customers).toBeGreaterThan(5);
    expect(journals).toBeGreaterThan(0);
    expect(stmts).toBeGreaterThan(0);
    expect(cs.length).toBeGreaterThanOrEqual(8);
    expect(CUR.USD).toBeTruthy();
  }, 60000);

  it("ورود مدیر پیش‌فرض کار می‌کند", async () => {
    await ensureDefaultAdmin();
    const res = await login("admin", "admin123");
    expect(res.ok).toBe(true);
  });

  it("داشبورد و مشتریان روی دادهٔ نمونه کار می‌کنند", async () => {
    const d = await dashboardData();
    expect(d.customerCount).toBeGreaterThan(5);
    const list = await customerList({ page: 1, pageSize: 20 });
    expect(list.rows.length).toBeGreaterThan(0);
  });
});
