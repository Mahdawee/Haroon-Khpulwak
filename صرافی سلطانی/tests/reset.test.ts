// @vitest-environment jsdom
import "fake-indexeddb/auto";
import { beforeAll, describe, expect, it } from "vitest";
import initSqlJs from "sql.js";
import { db, installAdapter, resetDatabase, scalar, type RunResult, type SqlAdapter, type SqlValue } from "../src/db/database";
import { ensureSeed, resetSeedCache } from "../src/db/seed";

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

describe("پاک‌سازی کامل", () => {
  beforeAll(async () => {
    const SQL = await initSqlJs();
    await installAdapter(new NodeAdapter(new SQL.Database()));
    await ensureSeed();
  }, 60000);

  it("پس از بازنشانی، داده‌های تجاری خالی می‌مانند و نمونه برنمی‌گردد", async () => {
    expect(Number(await scalar(`SELECT COUNT(*) FROM customers`))).toBeGreaterThan(5);
    await resetDatabase();
    // شبیه‌سازی بارگذاری مجدد برنامه از فایل ذخیره‌شده
    const bytes = await db().fileBytes();
    const SQL = await initSqlJs();
    await installAdapter(new NodeAdapter(new SQL.Database(bytes!)));
    resetSeedCache();
    await ensureSeed();
    expect(Number(await scalar(`SELECT COUNT(*) FROM journal`))).toBe(0);
    expect(Number(await scalar(`SELECT COUNT(*) FROM statement`))).toBe(0);
    expect(Number(await scalar(`SELECT COUNT(*) FROM customers`))).toBe(4);
  }, 60000);
});
