/**
 * تولید بکاپ سازگار با MySQL/Mastersoft و فایل‌های جانبی
 */
import { db, all, scalar, isTauri } from "./database";
import { TABLES } from "./schema.generated";
import { nowSql } from "./util";

function esc(v: any): string {
  if (v === null || v === undefined) return "NULL";
  if (typeof v === "number") return Number.isFinite(v) ? String(v) : "NULL";
  if (typeof v === "boolean") return v ? "1" : "0";
  if (v instanceof Uint8Array) {
    let hex = "";
    for (const b of v) hex += b.toString(16).padStart(2, "0");
    return `0x${hex}`;
  }
  const s = String(v)
    .replace(/\\/g, "\\\\")
    .replace(/'/g, "\\'")
    .replace(/\n/g, "\\n")
    .replace(/\r/g, "\\r")
    .replace(/\0/g, "\\0")
    .replace(/\x1a/g, "\\Z");
  return `'${s}'`;
}

export async function buildSqlDump(onProgress?: (done: number, total: number, table: string) => void): Promise<Blob> {
  const parts: BlobPart[] = [];
  parts.push(`-- صرافی سلطانی — بکاپ کامل دیتابیس\n-- تاریخ: ${nowSql()}\n-- سازگار با ساختار Mastersoft / MySQL\n\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n`);
  let done = 0;
  for (const t of TABLES) {
    const total = Number(await scalar<number>(`SELECT COUNT(*) FROM "${t.name}"`) ?? 0);
    parts.push(`\n-- ----------------------------\n-- Table \`${t.name}\` (${total} rows)\n-- ----------------------------\n`);
    // ستون‌های موجود را با PRAGMA پیدا کن (بکاپ ممکن است ستون تازه داشته باشد)
    const info = await all<{ name: string }>(`PRAGMA table_info("${t.name}")`);
    const cols = info.map((c) => c.name);
    // اگر بکاپ ستون‌های تازه‌ای داشته باشد، در DDL خروجی هم افزوده می‌شوند
    const schemaCols = new Set(t.columns.map((c) => c.name));
    const extras = cols.filter((c) => !schemaCols.has(c));
    let ddl = t.mysql;
    if (extras.length) {
      ddl = ddl.replace(/\)\s*ENGINE=/, `${extras.map((c) => `,\n  \`${c}\` TEXT`).join("")}\n) ENGINE=`);
    }
    parts.push(`DROP TABLE IF EXISTS \`${t.name}\`;\n${ddl}\n\n`);
    if (!total) { onProgress?.(++done, TABLES.length, t.name); continue; }
    const quoted = cols.map((c) => `\`${c}\``).join(", ");
    const pageSize = 500;
    // صفحه‌بندی کلیدمحور (keyset) تا با میلیون‌ها ردیف، OFFSET کند نشود
    let lastRowid = 0;
    while (true) {
      const rows = await all<any>(
        `SELECT rowid AS _rid, * FROM "${t.name}" WHERE rowid > ? ORDER BY rowid LIMIT ?`,
        [lastRowid, pageSize]
      );
      if (!rows.length) break;
      lastRowid = Number(rows[rows.length - 1]._rid);
      const values = rows.map((r) => `(${cols.map((c) => esc(r[c])).join(",")})`).join(",\n");
      parts.push(`INSERT INTO \`${t.name}\` (${quoted}) VALUES\n${values};\n`);
    }
    onProgress?.(++done, TABLES.length, t.name);
  }
  parts.push(`\nSET FOREIGN_KEY_CHECKS=1;\n-- پایان بکاپ\n`);
  return new Blob(parts, { type: "application/sql;charset=utf-8" });
}

export async function buildJsonDump(onProgress?: (done: number, total: number, table: string) => void): Promise<Blob> {
  const out: Record<string, any[]> = {};
  let i = 0;
  for (const t of TABLES) {
    out[t.name] = await all<any>(`SELECT * FROM "${t.name}"`);
    onProgress?.(++i, TABLES.length, t.name);
  }
  return new Blob([JSON.stringify({ app: "sarafi-soltani", version: 1, exported_at: nowSql(), tables: out }, null, 1)], { type: "application/json" });
}

export async function saveBlob(blob: Blob, filename: string): Promise<string | null> {
  if (isTauri()) {
    const [{ save }, { writeFile }] = await Promise.all([
      import("@tauri-apps/plugin-dialog"),
      import("@tauri-apps/plugin-fs"),
    ]);
    const path = await save({ defaultPath: filename });
    if (!path) return null;
    await writeFile(path, new Uint8Array(await blob.arrayBuffer()));
    return path;
  }
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  a.remove();
  setTimeout(() => URL.revokeObjectURL(url), 3000);
  return filename;
}

export async function downloadDatabaseFile(): Promise<Uint8Array | null> {
  return db().fileBytes();
}

export async function databaseStats() {
  const counts: { table: string; rows: number }[] = [];
  for (const t of TABLES) {
    try {
      const n = Number(await scalar<number>(`SELECT COUNT(*) FROM "${t.name}"`) ?? 0);
      if (n > 0) counts.push({ table: t.name, rows: n });
    } catch { /* ignore */ }
  }
  counts.sort((a, b) => b.rows - a.rows);
  return counts;
}
