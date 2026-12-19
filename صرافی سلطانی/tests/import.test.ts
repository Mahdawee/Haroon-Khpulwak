// @vitest-environment jsdom
import { readFileSync } from "node:fs";
import { resolve } from "node:path";
import initSqlJs from "sql.js";
import { afterAll, beforeAll, describe, expect, it } from "vitest";
import {
  all, detachAdapter, first, installAdapter, scalar,
  type RunResult, type SqlAdapter, type SqlValue,
} from "../src/db/database";
import { importSqlDump, parseCreate, parseValues } from "../src/db/sql-import";
import { customerList } from "../src/db/queries";
import { loadCustomersForPicker } from "../src/state/app";
import { getCompany } from "../src/db/accounting";
import { ensureImportAccess } from "../src/db/auth";
import { getSession, clearSession } from "../src/state/session";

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

// تعداد دقیق ردیف‌های دامپ first.sql — مرجع صحت وارد‌سازی
const EXPECTED: Record<string, number> = {
  activity_alerts: 812, branches: 1, calendar_type: 1, currencies: 8,
  customer_opening_balance: 6218, customers: 449, expense_account: 1,
  font_styling: 4, general_settings: 9, journal: 612, journal_columns: 1,
  languages: 3, migrations: 4, received_hawala_columns: 1,
  recieved_hawala: 77, sent_hawala: 3, sent_hawala_columns: 1,
  statement: 7307, statement_cross_check: 22, transactions: 2, users: 1,
};

let result: any;

beforeAll(async () => {
  const SQL = await initSqlJs();
  await installAdapter(new NodeAdapter(new SQL.Database()));
  result = await importSqlDump(readFileSync(resolve(__dirname, "../../first.sql"), "utf8"), { replace: true });
}, 120000);

afterAll(async () => { try { await detachAdapter(); } catch { /* noop */ } });

describe("وارد‌سازی دامپ کامل first.sql", () => {
  it("همهٔ ۵۵ جدول و ۱۵٬۵۳۷ ردیف را بدون خطا وارد می‌کند", () => {
    expect(result.errors).toEqual([]);
    expect(result.tables).toBe(55);
    expect(result.rows).toBe(15537);
    expect(result.skipped).toBe(0);
  });

  it("تعداد ردیف هر جدول دقیقاً با دامپ مرجع برابر است", async () => {
    for (const [table, n] of Object.entries(EXPECTED)) {
      expect(Number(await scalar(`SELECT COUNT(*) FROM "${table}"`)), table).toBe(n);
    }
  });

  it("لیست مشتریان همهٔ ۴۴۹ حساب را نشان می‌دهد (نه فقط حساب‌های پورتال)", async () => {
    const cust = await customerList({ page: 1, pageSize: 25 });
    expect(cust.total).toBe(449);
    expect(cust.rows.length).toBe(25);
    expect(cust.rows.every((r: any) => r.user_name !== undefined)).toBe(true);
  });

  it("انتخاب‌گر مشتری در فرم‌ها همهٔ ۴۴۹ حساب را دارد و حساب شرکت درست است", async () => {
    const picker = await loadCustomersForPicker();
    expect(picker.length).toBe(449);
    expect(picker.some((c: any) => c.uid === "CUS6605421584D866")).toBe(true);
    const company = await getCompany();
    expect(company.uid).toBe("CUS6605421584D866");
  });

  it("پس از بازیابی، نشست روی مدیر خودِ بکاپ می‌ماند و کاربر بیرون نمی‌افتد", async () => {
    clearSession();
    const user = await ensureImportAccess();
    expect(user?.role).toBe("admin");
    expect(getSession()?.username).toBeTruthy();
    const admin = await first<any>(`SELECT username FROM users WHERE role='admin' ORDER BY id LIMIT 1`);
    expect(getSession()?.username).toBe(admin.username);
  });
});

describe("پارس مقاوم دامپ", () => {
  it("CREATE TABLE با بک‌تیک و ENGINE را می‌فهمد", () => {
    const p = parseCreate("CREATE TABLE `x` (`id` int(11) NOT NULL AUTO_INCREMENT, `name` varchar(50), PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    expect(p?.name).toBe("x");
    expect(p?.columns.map((c) => c.name)).toEqual(["id", "name"]);
    expect(p?.columns[0].aff).toBe("INTEGER");
  });

  it("رشتهٔ escape شده، NULL و _binary را درست پارس می‌کند", () => {
    const p = parseValues("('a\\'b', NULL, _binary 'xy', 12)", 0);
    expect(p.rows[0]).toEqual(["a'b", null, "xy", 12]);
  });

  it("فایل ناخوانا را با موفقیت جعلی نمی‌پذیرد", async () => {
    await expect(importSqlDump("سلام دنیا", { replace: true })).rejects.toThrow();
  });
});
