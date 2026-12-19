import { saveBlob } from "../db/export";

export type CsvColumn<T = any> = { key: string; title: string; value?: (row: T) => any };

function cell(v: any): string {
  if (v === null || v === undefined) return "";
  const s = String(v);
  return /[",\n\r]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s;
}

export function toCsv<T>(columns: CsvColumn<T>[], rows: T[]): string {
  const head = columns.map((c) => cell(c.title)).join(",");
  const body = rows.map((r) => columns.map((c) => cell(c.value ? c.value(r) : (r as any)[c.key])).join(","));
  return [head, ...body].join("\r\n");
}

/** خروجی CSV با BOM تا Excel فارسی را درست نشان دهد */
export async function exportCsv<T>(filename: string, columns: CsvColumn<T>[], rows: T[]): Promise<string | null> {
  const blob = new Blob(["\ufeff" + toCsv(columns, rows)], { type: "text/csv;charset=utf-8" });
  return saveBlob(blob, filename.endsWith(".csv") ? filename : `${filename}.csv`);
}
