import { useEffect, useRef, useState } from "react";
import { useSearchParams } from "react-router-dom";
import {
  Database, Download, FileJson, HardDriveDownload, Info, Loader2, RefreshCw,
  ShieldAlert, Sparkles, Upload, CheckCircle2, AlertTriangle, Trash2, Plus, Pencil,
} from "lucide-react";
import { useApp } from "../state/app";
import { useAsync } from "../lib/hooks";
import {
  all, databaseSize, first, getMeta, initDatabase, isTauri, resetDatabase, run, scalar, setMeta,
} from "../db/database";
import { importSqlFile, type ImportResult, type ImportProgress } from "../db/sql-import";
import { importAppDbBytes, importLegacyDbBytes } from "../db/legacy";
import { buildJsonDump, buildSqlDump, databaseStats, saveBlob } from "../db/export";
import { ensureDefaultAdmin, ensureImportAccess } from "../db/auth";
import { clearCompanyCache, clearCurrencyCache } from "../db/accounting";
import { CustomerPicker, Field, Modal, Notice, PageHead, useToast } from "../components/ui";
import { fmt } from "../lib/format";
import { clearSession, isAdmin } from "../state/session";
import { TABLES } from "../db/schema.generated";
import { insertRow, nowSql, uid, updateRow } from "../db/util";

export default function Settings() {
  const { revision, refresh, setUser } = useApp();
  const [params] = useSearchParams();
  const tab = params.get("tab") || "";
  const toast = useToast();
  const [progress, setProgress] = useState<ImportProgress | null>(null);
  const [result, setResult] = useState<ImportResult | null>(null);
  const [busy, setBusy] = useState(false);
  const [mode, setMode] = useState<"replace" | "merge">("replace");
  const [exporting, setExporting] = useState("");
  const [resetConfirm, setResetConfirm] = useState(false);
  const [counts, setCounts] = useState<Record<string, number> | null>(null);
  const [roznamcha, setRoznamcha] = useState("cash");
  const [savingGeneral, setSavingGeneral] = useState(false);
  const fileRef = useRef<HTMLInputElement>(null);
  const dbFileRef = useRef<HTMLInputElement>(null);

  const { data, reload } = useAsync(async () => {
    const [stats, size, demo] = await Promise.all([databaseStats(), databaseSize(), getMeta("demo_seeded")]);
    const gs = await first<any>(`SELECT * FROM general_settings ORDER BY id LIMIT 1`);
    if (gs) setRoznamcha(String(gs.records_switch_roznamcha || "cash"));
    return { stats, size, demo, gs, engine: isTauri() ? "Tauri SQLite" : "مرورگر (sql.js + IndexedDB)" };
  }, [revision]);

  const totalRows = data?.stats.reduce((s, t) => s + t.rows, 0) ?? 0;

  async function handleImport(file: File) {
    if (!isAdmin()) { toast.push("فقط مدیر سیستم می‌تواند بکاپ وارد کند", "error"); return; }
    setBusy(true); setResult(null); setCounts(null);
    try {
      setProgress({ phase: "parse", percent: 1, rows: 0, totalRows: 0, message: `آماده‌سازی فایل ${(file.size / 1024 / 1024).toFixed(1)} MB…` });
      const res = await importSqlFile(file, { replace: mode === "replace", onProgress: setProgress });
      await setMeta("demo_seeded", "0");
      await setMeta("blank_start", "1");
      clearCompanyCache(); clearCurrencyCache();
      await ensureDefaultAdmin();
      const c = await verifyCounts();
      setCounts(c);
      if (!c.customers) {
        res.errors = [...res.errors, "هیچ مشتری‌ای وارد نشد — فایل بکاپ با ساختار برنامه سازگار نبود"];
      }
      const who = await ensureImportAccess();
      if (who) setUser(who);
      setResult(res);
      const warning = res.errors.length > 0 || !c.customers;
      toast.push(
        warning
          ? `هشدار: ${fmt(res.rows)} ردیف وارد شد ولی گزارش خطا دارد — جزئیات را ببینید`
          : `بکاپ وارد شد — ${fmt(res.rows)} ردیف، ${fmt(c.customers)} مشتری، ${fmt(c.statement)} سند مالی` +
            (who ? ` · دسترسی با «${who.name}»` : ""),
        warning ? "error" : undefined,
      );
      reload(); refresh();
    } catch (e: any) {
      toast.push(String(e?.message || e), "error");
      setProgress(null);
    } finally { setBusy(false); }
  }

  async function verifyCounts(): Promise<Record<string, number>> {
    const tables = ["customers", "users", "branches", "currencies", "journal", "statement", "transactions", "sent_hawala", "recieved_hawala", "exchange", "cheques", "expenses", "customer_opening_balance"];
    const out: Record<string, number> = {};
    for (const t of tables) {
      try { out[t] = Number((await scalar<number>(`SELECT COUNT(*) FROM "${t}"`)) ?? 0); } catch { out[t] = 0; }
    }
    return out;
  }

  async function exportSql() {
    setExporting("sql");
    try {
      const blob = await buildSqlDump((done, total, table) => setProgress({
        phase: "data", percent: Math.round((done / total) * 100), rows: done, totalRows: total, message: `آماده‌سازی ${table}…`,
      }));
      const name = `sarafi-soltani-backup-${new Date().toISOString().slice(0, 10)}.sql`;
      const p = await saveBlob(blob, name);
      if (p) toast.push(`بکاپ ذخیره شد (${(blob.size / 1024 / 1024).toFixed(1)} MB)`);
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setExporting(""); setProgress(null); }
  }

  async function exportJson() {
    setExporting("json");
    try {
      const blob = await buildJsonDump();
      const p = await saveBlob(blob, `sarafi-soltani-data-${new Date().toISOString().slice(0, 10)}.json`);
      if (p) toast.push("خروجی JSON ذخیره شد");
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setExporting(""); }
  }

  async function exportDb() {
    setExporting("db");
    try {
      const bytes = await (await import("../db/database")).db().fileBytes();
      if (!bytes) { toast.push("در نسخهٔ نصبی، فایل SQLite را از مسیر برنامه بردارید", "error"); return; }
      await saveBlob(new Blob([bytes as unknown as BlobPart], { type: "application/x-sqlite3" }), `sarafi-soltani-${new Date().toISOString().slice(0, 10)}.db`);
      toast.push("فایل دیتابیس ذخیره شد");
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setExporting(""); }
  }

  async function handleDbImport(file: File) {
    if (!isAdmin()) { toast.push("دسترسی ندارید", "error"); return; }
    if (!confirm("داده‌های فعلی با محتوای این فایل جایگزین شود؟")) return;
    setBusy(true); setResult(null); setCounts(null);
    try {
      const bytes = new Uint8Array(await file.arrayBuffer());
      // نسخهٔ PHP: ساختار قدیمی دارد و باید ترجمه شود
      const probe = new TextDecoder("latin1").decode(bytes.slice(0, 300000));
      const looksLegacy = /journal_entries|rec_hawala|opening_balances/.test(probe);
      const res = looksLegacy
        ? await importLegacyDbBytes(bytes, { onProgress: setProgress })
        : await importAppDbBytes(bytes, { onProgress: setProgress });
      setResult(res);
      clearCompanyCache(); clearCurrencyCache();
      await ensureDefaultAdmin();
      const c = await verifyCounts();
      setCounts(c);
      const who = await ensureImportAccess();
      if (who) setUser(who);
      toast.push(`دیتابیس بازیابی شد — ${fmt(c.customers)} مشتری و ${fmt(c.statement)} سند مالی` +
        (who ? ` · دسترسی با «${who.name}»` : ""));
      setTimeout(() => location.reload(), 1500);
    } catch (e: any) {
      toast.push(String(e?.message || e), "error");
      setProgress(null);
    } finally { setBusy(false); }
  }

  async function saveGeneral() {
    setSavingGeneral(true);
    try {
      const gs = await first<any>(`SELECT id FROM general_settings ORDER BY id LIMIT 1`);
      if (gs) await run(`UPDATE general_settings SET records_switch_roznamcha=? WHERE id=?`, [roznamcha, gs.id]);
      else await run(`INSERT INTO general_settings(uid, branch_id, records_switch_roznamcha, created_at, import_query) VALUES(?,?,?,?,?)`,
        ["", "", roznamcha, new Date().toISOString().slice(0, 19).replace("T", " "), "no"]);
      toast.push("تنظیمات عمومی ذخیره شد");
      reload();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setSavingGeneral(false); }
  }

  async function doReset() {
    setBusy(true);
    try {
      await resetDatabase();
      setProgress(null); setResult(null);
      await initDatabase();
      clearSession();
      toast.push("دیتابیس خالی شد — برنامه بازنشانی می‌شود");
      setTimeout(() => location.reload(), 1000);
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setBusy(false); setResetConfirm(false); }
  }

  if (tab === "font") return <FontSettings />;
  if (tab === "calendar") return <CalendarSettings />;
  if (tab === "languages") return <LanguagesSettings />;
  if (tab === "expense-account") return <ExpenseAccountSettings />;
  if (tab === "sync") return <SyncSettings />;
  if (tab === "data") return <DataTransferSettings />;

  return (
    <>
      <PageHead title="تنظیمات و بکاپ" desc="ورود و خروج داده، پایگاه‌داده و اطلاعات سیستم" />

      <div className="grid grid-4" style={{ marginBottom: 16 }}>
        <div className="stat"><div className="label">حجم پایگاه‌داده</div><div className="value" dir="ltr">{((data?.size || 0) / 1024 / 1024).toFixed(1)} <small>MB</small></div><div className="foot">{data?.engine}</div></div>
        <div className="stat"><div className="label">کل ردیف‌ها</div><div className="value">{fmt(totalRows)}</div><div className="foot">{data?.stats.length} جدول دارای داده</div></div>
        <div className="stat"><div className="label">جدول‌های سیستمی</div><div className="value">{TABLES.length}</div><div className="foot">هم‌ساختار با Mastersoft</div></div>
        <div className="stat"><div className="label">وضعیت داده</div><div className="value" style={{ fontSize: 16 }}>{data?.demo === "1" ? "داده‌های نمونه" : "داده‌های واقعی"}</div><div className="foot">{isTauri() ? "نسخهٔ نصبی (آفلاین)" : "نسخهٔ وب (PWA)"}</div></div>
      </div>

      <div className="grid grid-2">
        <div className="card">
          <div className="card-head">
            <span style={{ width: 34, height: 34, borderRadius: 10, background: "var(--green-soft)", color: "var(--green)", display: "grid", placeItems: "center" }}><Upload size={17} /></span>
            <div><h3>وارد کردن بکاپ (.sql)</h3><div className="sub">سازگار با دامپ MySQL / Mastersoft</div></div>
          </div>
          <div className="card-body">
            <Notice kind="warn" title="قبل از وارد کردن">
              توصیه می‌شود اول از داده‌های فعلی یک بکاپ بگیرید. حالت «جایگزینی کامل» همهٔ داده‌های فعلی را پاک می‌کند؛
              حالت «ادغام» ردیف‌های هم‌شناسه (id) را به‌روزرسانی می‌کند.
            </Notice>
            <div style={{ display: "flex", gap: 8, margin: "14px 0" }}>
              <div className="seg">
                <button className={mode === "replace" ? "active" : ""} onClick={() => setMode("replace")}>جایگزینی کامل</button>
                <button className={mode === "merge" ? "active" : ""} onClick={() => setMode("merge")}>ادغام</button>
              </div>
            </div>
            <input ref={fileRef} type="file" accept=".sql,text/plain" style={{ display: "none" }}
              onChange={(e) => { const f = e.target.files?.[0]; if (f) handleImport(f); e.target.value = ""; }} />
            <button className="btn btn-primary btn-block" disabled={busy} onClick={() => fileRef.current?.click()}>
              {busy ? <Loader2 className="spin" size={16} /> : <Upload size={16} />} انتخاب فایل بکاپ
            </button>
            <div className="notice info" style={{ marginTop: 10 }}>
              <div>حجم فایل محدود نیست؛ بکاپ‌های چند گیگابایتی به‌صورت جریانی خوانده می‌شوند و کل فایل در حافظه بار نمی‌شود.</div>
            </div>

            {progress && (
              <div style={{ marginTop: 16 }}>
                <div style={{ display: "flex", justifyContent: "space-between", fontSize: 10.5, color: "var(--muted)", marginBottom: 5 }}>
                  <span>{progress.message}</span><span>{progress.percent}٪</span>
                </div>
                <div className="boot-bar" style={{ background: "var(--paper-2)" }}><i style={{ width: `${progress.percent}%`, background: "linear-gradient(90deg,var(--green),#3aa993)" }} /></div>
              </div>
            )}

            {result && (
              <div className={`notice ${result.errors.length ? "warn" : "ok"}`} style={{ marginTop: 14, display: "block" }}>
                <div style={{ display: "flex", gap: 8, alignItems: "center", fontWeight: 700, marginBottom: 4 }}>
                  {result.errors.length ? <AlertTriangle size={15} /> : <CheckCircle2 size={15} />}
                  وارد‌سازی کامل شد
                </div>
                <div style={{ fontSize: 11.5, lineHeight: 2 }}>
                  {fmt(result.rows)} ردیف در {result.tables} جدول · {(result.durationMs / 1000).toFixed(1)} ثانیه
                  {result.sourceRows != null && <> · {fmt(result.sourceRows)} ردیف خوانده‌شده از فایل</>}
                  {result.skipped > 0 && <> · {result.skipped} دستور نادیده گرفته شد</>}
                </div>
                {result.unknownTables.length > 0 && <div style={{ fontSize: 10.5, marginTop: 4 }}>جدول‌های تازه: {result.unknownTables.join("، ")}</div>}
                {counts && (
                  <div style={{ display: "grid", gridTemplateColumns: "repeat(3,1fr)", gap: 4, marginTop: 8, fontSize: 10.5 }}>
                    {([["customers", "مشتری"], ["currencies", "ارز"], ["journal", "ژورنال"], ["statement", "سند مالی"], ["sent_hawala", "حوالهٔ ارسالی"], ["recieved_hawala", "حوالهٔ وارده"], ["transactions", "معامله"], ["exchange", "تبدیل"], ["cheques", "چک"], ["expenses", "مصرف"]] as [string, string][]).map(([k, label]) => (
                      <div key={k} style={{ display: "flex", justifyContent: "space-between", background: "var(--paper-2)", padding: "4px 7px", borderRadius: 7 }}>
                        <span>{label}</span><b dir="ltr">{fmt(counts[k] || 0)}</b>
                      </div>
                    ))}
                  </div>
                )}
                {result.errors.length > 0 && (
                  <ul style={{ margin: "6px 0 0", paddingRight: 16, fontSize: 10 }}>
                    {result.errors.slice(0, 4).map((e, i) => <li key={i}>{e}</li>)}
                  </ul>
                )}
                <button className="btn btn-sm" style={{ marginTop: 8 }} onClick={() => { if (confirm("برنامه برای بارگذاری داده‌های جدید بازنشانی شود؟")) location.reload(); }}>
                  <RefreshCw size={13} /> بارگذاری مجدد برنامه
                </button>
              </div>
            )}

            <div className="section-title" style={{ marginTop: 18 }}>بازیابی فایل SQLite</div>
            <input ref={dbFileRef} type="file" accept=".db,.sqlite,.sqlite3" style={{ display: "none" }}
              onChange={(e) => { const f = e.target.files?.[0]; if (f) handleDbImport(f); e.target.value = ""; }} />
            <button className="btn btn-block" disabled={busy} onClick={() => dbFileRef.current?.click()}>
              <Database size={15} /> بازیابی فایل .db (نسخهٔ PHP یا نسخهٔ نصبی)
            </button>
          </div>
        </div>

        <div className="card">
          <div className="card-head">
            <span style={{ width: 34, height: 34, borderRadius: 10, background: "var(--gold-soft)", color: "#8a6a24", display: "grid", placeItems: "center" }}><Download size={17} /></span>
            <div><h3>گرفتن بکاپ</h3><div className="sub">خروجی کامل و قابل بازیابی</div></div>
          </div>
          <div className="card-body">
            <p style={{ marginTop: 0, fontSize: 11.5, color: "var(--muted)", lineHeight: 2 }}>
              بکاپ SQL همهٔ ۵۵ جدول را با ساختار اصلی Mastersoft تولید می‌کند و می‌تواند در همین برنامه،
              در نسخهٔ PHP یا Mastersoft بازیابی شود. برای نگهداری بلندمدت، بکاپ را در جای امن و رمزگذاری‌شده نگه دارید.
            </p>
            <div className="grid" style={{ gap: 8 }}>
              <button className="btn btn-primary" disabled={!!exporting} onClick={exportSql}>
                {exporting === "sql" ? <Loader2 className="spin" size={16} /> : <HardDriveDownload size={16} />} خروجی کامل SQL (MySQL)
              </button>
              <button className="btn" disabled={!!exporting} onClick={exportJson}>
                {exporting === "json" ? <Loader2 className="spin" size={16} /> : <FileJson size={16} />} خروجی JSON (تبادل داده)
              </button>
              <button className="btn" disabled={!!exporting || isTauri()} onClick={exportDb}>
                {exporting === "db" ? <Loader2 className="spin" size={16} /> : <Database size={16} />} فایل دیتابیس SQLite
              </button>
            </div>
            <div className="notice info" style={{ marginTop: 14 }}>
              <div>بکاپ شامل اسناد هویتی و تصاویر پیوست (BLOB) نیز می‌شود؛ آن را عمومی منتشر نکنید.</div>
            </div>

            <div className="section-title" style={{ marginTop: 18 }}>نگهداری</div>
            <div className="grid" style={{ gap: 8 }}>
              <button className="btn btn-danger" onClick={() => setResetConfirm(true)}><Trash2 size={15} /> پاک‌سازی کامل داده‌ها و شروع خالی</button>
            </div>
            {resetConfirm && (
              <div className="notice danger" style={{ marginTop: 10 }}>
                <div>
                  <b>آیا مطمئن هستید؟</b> همهٔ اسناد، مشتریان و کاربران حذف می‌شوند و فقط حساب‌های سیستمی
                  (شرکت، امانت شعبه، مصارف، تفاوت حساب‌ها) و کاربران پیش‌فرض باقی می‌مانند. این عمل برگشت‌پذیر نیست.
                  <div style={{ display: "flex", gap: 6, marginTop: 8 }}>
                    <button className="btn btn-sm btn-danger" disabled={busy} onClick={doReset}>بلی، پاک کن</button>
                    <button className="btn btn-sm" onClick={() => setResetConfirm(false)}>انصراف</button>
                  </div>
                </div>
              </div>
            )}
          </div>
        </div>
      </div>

      <div className="card" style={{ marginTop: 16 }}>
        <div className="card-head"><h3>تنظیمات عمومی</h3><div className="spacer" /><span className="chip gray">general_settings</span></div>
        <div className="card-body">
          <div className="grid grid-2" style={{ alignItems: "end" }}>
            <div>
              <div className="field-label">نمایش پیش‌فرض روزنامچه</div>
              <div className="seg" style={{ width: "fit-content" }}>
                <button className={roznamcha === "cash" ? "active" : ""} onClick={() => setRoznamcha("cash")}>فقط نقد (cash)</button>
                <button className={roznamcha === "all" ? "active" : ""} onClick={() => setRoznamcha("all")}>همهٔ اسناد (all)</button>
              </div>
              <div style={{ fontSize: 10.5, color: "var(--muted)", marginTop: 6 }}>
                تعیین می‌کند روزنامچه به‌صورت پیش‌فرض کدام اسناد را نشان دهد؛ بعداً از خود صفحهٔ روزنامچه نیز قابل تغییر است.
              </div>
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end" }}>
              <button className="btn btn-primary" disabled={savingGeneral} onClick={saveGeneral}>
                {savingGeneral ? <Loader2 className="spin" size={15} /> : <CheckCircle2 size={15} />} ذخیرهٔ تنظیمات
              </button>
            </div>
          </div>
        </div>
      </div>

      <div className="grid grid-2" style={{ marginTop: 16 }}>
        <div className="card">
          <div className="card-head"><h3>جدول‌های پایگاه‌داده</h3><div className="spacer" /><span className="chip gray">{data?.stats.length} جدول دارای داده</span></div>
          <div className="table-wrap" style={{ maxHeight: 330, overflow: "auto" }}>
            <table className="tbl">
              <thead><tr><th>جدول</th><th className="ltr">تعداد ردیف</th><th>وضعیت</th></tr></thead>
              <tbody>
                {(data?.stats || []).map((t) => (
                  <tr key={t.table}><td style={{ direction: "ltr", fontSize: 11 }}>{t.table}</td><td className="ltr">{fmt(t.rows)}</td><td><span className="chip green">فعال</span></td></tr>
                ))}
              </tbody>
              <tfoot><tr><td>جمع</td><td className="ltr">{fmt(totalRows)}</td><td /></tr></tfoot>
            </table>
          </div>
        </div>

        <div className="card">
          <div className="card-head"><h3>اطلاعات سیستم</h3></div>
          <div className="card-body">
            <div className="kv">
              <dt>برنامه</dt><dd>صرافی سلطانی — نسخهٔ ۱.۰</dd>
              <dt>موتور</dt><dd>{data?.engine}</dd>
              <dt>ساختار داده</dt><dd>Mastersoft · {TABLES.length} جدول</dd>
              <dt>حالت اجرا</dt><dd>{isTauri() ? "دسکتاپ/موبایل (Tauri)" : "وب/PWA"}</dd>
              <dt>ذخیره‌سازی</dt><dd>{isTauri() ? "فایل SQLite محلی" : "IndexedDB مرورگر"}</dd>
              <dt>کارکرد</dt><dd>کاملاً آفلاین — بدون وابستگی به اینترنت</dd>
            </div>
            <div className="notice info" style={{ marginTop: 14 }}>
              <div style={{ display: "flex", gap: 8 }}><Info size={15} style={{ flex: "0 0 auto", marginTop: 2 }} />
                <div>برای نصب روی گوشی اندروید/iOS یا لپ‌تاپ، از راهنمای پوشهٔ <code style={{ direction: "ltr" }}>src-tauri</code> و فایل README استفاده کنید.</div>
              </div>
            </div>
            <div className="notice ok" style={{ marginTop: 10 }}>
              <Sparkles size={15} />
              <div>نکته: داده‌های شما فقط روی همین دستگاه ذخیره می‌شود؛ برای انتقال به دستگاه دیگر از بکاپ استفاده کنید.</div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}


/* ------------------------------------------------------------------ */
/* تنظیم فونت — مطابق font_styling/view.php                            */
/* ------------------------------------------------------------------ */
const FONT_FIELDS: Array<[string, string, string]> = [
  ["sidebar_font_size", "اندازه فونت مینو", "10 - 50"],
  ["sidebar_font_weight", "زخامت فونت مینو", "100 - 900"],
  ["table_head_font_size", "انداز فونت تیبل ها", "10 - 50"],
  ["table_head_font_weight", "زخامت فونت تیبل ها", "100 - 900"],
  ["table_body_font_size", "انداز محتوا تیبل ها", "10 - 50"],
  ["table_body_font_weight", "زخامت فونت تیبل ها", "100 - 900"],
  ["debit_text_color", "رنگ مبلغ قرض/بنام", ""],
  ["credit_text_color", "رنگ مبلغ طلب/جمع", ""],
  ["balance_color", "رنگ مبلغ بلانس", ""],
  ["negative_balance_color", "رنگ مبلغ بلانس منفی", ""],
  ["positive_balance_color", "رنگ مبلغ بلانس مثبت", ""],
];

function FontSettings() {
  const toast = useToast();
  const [row, setRow] = useState<any>({});
  const [saving, setSaving] = useState(false);
  useEffect(() => {
    first<any>(`SELECT * FROM font_styling ORDER BY id LIMIT 1`).then((r) => setRow(r || {}));
  }, []);
  async function save() {
    setSaving(true);
    try {
      if (row?.id) await updateRow("font_styling", row.id, row);
      else {
        const cols = ["sidebar_font_size", "sidebar_font_weight", "table_head_font_size", "table_head_font_weight",
          "table_body_font_size", "table_body_font_weight", "debit_text_color", "credit_text_color",
          "balance_color", "negative_balance_color", "positive_balance_color"];
        await run(`INSERT INTO font_styling (${cols.map((c) => `"${c}"`).join(",")}) VALUES (${cols.map(() => "?").join(",")})`,
          cols.map((c) => row[c] ?? ""));
      }
      toast.push("ثبت شد");
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setSaving(false); }
  }
  return (
    <>
      <PageHead title="تنظیم فونت" desc="تنظیم فونت سیستم" />
      <div className="card">
        <div className="card-body">
          <div className="entry-grid-3">
            {FONT_FIELDS.map(([key, label, hint]) => (
              <div className="field" key={key}>
                <label>{label} {hint && <span style={{ color: "var(--red)" }}>( {hint} )</span>}</label>
                <input className="input" type={key.includes("color") ? "color" : "text"}
                  value={row[key] ?? ""} onChange={(e) => setRow({ ...row, [key]: e.target.value })} />
              </div>
            ))}
          </div>
          <div style={{ marginTop: 14, textAlign: "left" }}>
            <button className="btn btn-success" disabled={saving} onClick={save}>{saving ? "..." : "ثبت کنین"}</button>
          </div>
        </div>
      </div>
    </>
  );
}

/* ------------------------------------------------------------------ */
/* تقویم — مطابق settings/view.php                                     */
/* ------------------------------------------------------------------ */
function CalendarSettings() {
  const toast = useToast();
  const [name, setName] = useState("persian");
  const [id, setId] = useState<number | null>(null);
  const [saving, setSaving] = useState(false);
  useEffect(() => {
    first<any>(`SELECT * FROM calendar_type ORDER BY id LIMIT 1`).then((r) => {
      if (r) { setName(String(r.name || "persian")); setId(Number(r.id)); }
    });
  }, []);
  async function save() {
    setSaving(true);
    try {
      if (id) await updateRow("calendar_type", id, { name });
      else await run(`INSERT INTO calendar_type (name) VALUES (?)`, [name]);
      toast.push("تقویم با موفقیت به روز شد");
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setSaving(false); }
  }
  return (
    <>
      <PageHead title="تقویم" desc="تنظیمات تقویم سیستم" />
      <div className="card">
        <div className="card-body">
          <h3 style={{ marginBottom: 10 }}><strong>تایپ کنید</strong></h3>
          <hr style={{ marginBottom: 14 }} />
          <label className="radio" style={{ marginLeft: 24 }}>
            <input type="radio" name="calendar" checked={name === "english"} onChange={() => setName("english")} />
            <span /> انگلیسی
          </label>
          <label className="radio">
            <input type="radio" name="calendar" checked={name === "persian"} onChange={() => setName("persian")} />
            <span /> هجری شمسی
          </label>
          <hr style={{ margin: "16px 0" }} />
          <button className="btn btn-success" disabled={saving} onClick={save}>{saving ? "..." : "ثبت"}</button>
        </div>
      </div>
    </>
  );
}

/* ------------------------------------------------------------------ */
/* زبان ها — مطابق languages/view.php                                  */
/* ------------------------------------------------------------------ */
function LanguagesSettings() {
  const toast = useToast();
  const { data, reload } = useAsync(() => all<any>(`SELECT * FROM languages ORDER BY id`), []);
  const [open, setOpen] = useState(false);
  const [editing, setEditing] = useState<any>(null);
  const [f, setF] = useState({ name: "", direction: "rtl" });
  const [phrases, setPhrases] = useState<any>(null);
  const [phraseSearch, setPhraseSearch] = useState("");

  function startPhrases(row: any) {
    let details: any = {};
    try { details = typeof row.details === "string" ? JSON.parse(row.details || "{}") : (row.details || {}); } catch { details = {}; }
    setPhrases({ row, details: { ...details } });
    setPhraseSearch("");
  }
  async function savePhrases() {
    if (!phrases) return;
    try {
      await updateRow("languages", phrases.row.id, { details: JSON.stringify(phrases.details) });
      toast.push("عبارات زبان ذخیره شد");
      setPhrases(null); reload();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  function startAdd() { setEditing(null); setF({ name: "", direction: "rtl" }); setOpen(true); }
  function startEdit(row: any) { setEditing(row); setF({ name: String(row.name || ""), direction: String(row.direction || "rtl") }); setOpen(true); }
  async function save() {
    if (!f.name.trim()) { toast.push("نام زبان را وارد کنید", "error"); return; }
    try {
      if (editing) await updateRow("languages", editing.id, { name: f.name.trim(), direction: f.direction });
      else await insertRow("languages", {
        uid: uid("LNG"), name: f.name.trim(), direction: f.direction, details: "{}",
        user_id: "", user_name: "", created_at: nowSql(), import_query: "no",
      });
      toast.push(editing ? "زبان ویرایش شد" : "زبان ثبت شد");
      setOpen(false); reload();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  return (
    <>
      <PageHead title="زبان" desc="در زیر لیست زبان ها آمده است"
        actions={<button className="btn btn-dark" onClick={startAdd}><Plus size={15} /> ثبت زبان جدید</button>} />
      <div className="card">
        <div className="card-head"><h3>زبان ها</h3></div>
        <div className="card-body" style={{ padding: 0 }}>
          <table className="table">
            <thead><tr><th style={{ width: 50 }}>#</th><th>نام</th><th>سمت</th><th>توسط</th><th style={{ width: 130 }}>عمل</th></tr></thead>
            <tbody>
              {(data || []).map((l: any, i: number) => (
                <tr key={l.uid || l.id}>
                  <td>{i + 1}</td>
                  <td style={{ fontWeight: 700 }}>{l.name}</td>
                  <td><span className="chip gray">{l.direction}</span></td>
                  <td>{l.user_name || "—"}</td>
                  <td>
                    <div className="tbl-act">
                      <button className="act" title="ویرایش" onClick={() => startEdit(l)}><Pencil size={11} /></button>
                      <button className="btn btn-sm" onClick={() => startPhrases(l)}>عبارات</button>
                    </div>
                  </td>
                </tr>
              ))}
              {!data?.length && <tr><td colSpan={5} style={{ textAlign: "center", color: "var(--muted-2)" }}>موردی یافت نشد</td></tr>}
            </tbody>
          </table>
        </div>
      </div>

      <Modal open={open} onClose={() => setOpen(false)} title={editing ? "ویرایش زبان" : "ثبت زبان جدید"}
        footer={<><button className="btn btn-success" onClick={save}>{editing ? "ذخیره" : "ثبت"}</button><button className="btn btn-danger" onClick={() => setOpen(false)}>لغو</button></>}>
        <Field label="نام زبان" req style={{ marginBottom: 12 }}>
          <input className="input" value={f.name} onChange={(e) => setF({ ...f, name: e.target.value })} placeholder="مثلاً انگلیسی" />
        </Field>
        <Field label="سمت زبان">
          <div className="radio-row">
            <label className="radio"><input type="radio" name="lang-dir" checked={f.direction === "rtl"} onChange={() => setF({ ...f, direction: "rtl" })} /><span /> راست به چپ (RTL)</label>
            <label className="radio"><input type="radio" name="lang-dir" checked={f.direction === "ltr"} onChange={() => setF({ ...f, direction: "ltr" })} /><span /> چپ به راست (LTR)</label>
          </div>
        </Field>
      </Modal>

      <Modal open={!!phrases} onClose={() => setPhrases(null)} title={`ویرایش عبارات — ${phrases?.row?.name || ""}`} size="lg"
        footer={<><button className="btn btn-success" onClick={savePhrases}>به‌روزرسانی</button><button className="btn btn-danger" onClick={() => setPhrases(null)}>بازگشت</button></>}>
        <div className="field" style={{ marginBottom: 10 }}>
          <input className="input" placeholder="جستجوی عبارت یا کلید…" value={phraseSearch} onChange={(e) => setPhraseSearch(e.target.value)} />
        </div>
        <div style={{ maxHeight: "58vh", overflow: "auto", border: "1px solid var(--line)", borderRadius: 8 }}>
          <table className="table" style={{ margin: 0 }}>
            <thead><tr><th style={{ width: "42%" }}>کلید</th><th>عبارت</th></tr></thead>
            <tbody>
              {Object.keys(phrases?.details || {})
                .filter((k) => !phraseSearch || k.toLowerCase().includes(phraseSearch.toLowerCase()) || String(phrases.details[k]).toLowerCase().includes(phraseSearch.toLowerCase()))
                .map((k) => (
                  <tr key={k}>
                    <td style={{ fontSize: 10, direction: "ltr", textAlign: "left", color: "var(--muted)" }}>{k}</td>
                    <td>
                      <input className="input" style={{ height: 30 }} value={phrases.details[k] ?? ""}
                        onChange={(e) => setPhrases((p: any) => ({ ...p, details: { ...p.details, [k]: e.target.value } }))} />
                    </td>
                  </tr>
                ))}
            </tbody>
          </table>
        </div>
      </Modal>
    </>
  );
}


/* ------------------------------------------------------------------ */
/* حساب هزینه — مطابق settings/expense_account.php                     */
/* ------------------------------------------------------------------ */
function ExpenseAccountSettings() {
  const toast = useToast();
  const [account, setAccount] = useState("");
  const [saving, setSaving] = useState(false);
  const { data } = useAsync(async () => {
    const [rows, saved] = await Promise.all([
      all<any>(`SELECT uid, TRIM(COALESCE(firstname,'')||' '||COALESCE(lastname,'')) AS name_full, account FROM customers ORDER BY firstname`),
      getMeta("expense_account"),
    ]);
    if (saved) setAccount(saved);
    return rows;
  }, []);
  async function save() {
    setSaving(true);
    try { await setMeta("expense_account", account); toast.push("حساب با موفقیت انتخاب شد!"); }
    catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setSaving(false); }
  }
  return (
    <>
      <PageHead title="حساب هزینه" desc="تنظیمات › حساب هزینه" />
      <div className="card">
        <div className="card-body">
          <h3 className="ms-section-title">انتخاب حساب هزینه</h3>
          <div className="field" style={{ maxWidth: 420 }}>
            <label>حساب</label>
            <CustomerPicker customers={data || []} value={account} onChange={(v) => setAccount(v)} placeholder="--انتخاب--" />
          </div>
          <div className="ms-form-actions">
            <button className="btn btn-success" disabled={saving} onClick={save}>{saving ? "..." : "انتخاب"}</button>
          </div>
        </div>
      </div>
    </>
  );
}


/* ------------------------------------------------------------------ */
/* هماهنگ سازی — مطابق settings/synchronization.php                     */
/* ------------------------------------------------------------------ */
function SyncSettings() {
  const toast = useToast();
  return (
    <>
      <PageHead title="هماهنگ سازی" desc="تنظیمات › هماهنگ سازی" />
      <div className="grid grid-2">
        <div className="card">
          <div className="card-head"><h3>داده ها را از پایگاه داده محلی خود با پایگاه داده زنده همگام سازی کنید</h3></div>
          <div className="card-body" style={{ textAlign: "center", padding: 30 }}>
            <button className="btn btn-dark" onClick={() => toast.push("برای هماهنگ‌سازی، اتصال سرور لازم است")}>
              <Upload size={16} /> همگام سازی کنید
            </button>
          </div>
        </div>
        <div className="card">
          <div className="card-head"><h3>دیتا از انلاین به افلاین انتقال شود</h3></div>
          <div className="card-body" style={{ textAlign: "center", padding: 30 }}>
            <button className="btn btn-dark" onClick={() => toast.push("برای هماهنگ‌سازی، اتصال سرور لازم است")}>
              <Upload size={16} /> همگام سازی کنید
            </button>
          </div>
        </div>
      </div>
    </>
  );
}


/* ------------------------------------------------------------------ */
/* انتقالات دیتا — مطابق data_import_export/view.php                    */
/* ------------------------------------------------------------------ */
function DataTransferSettings() {
  const toast = useToast();
  const [busy, setBusy] = useState(false);
  const [progress, setProgress] = useState<ImportProgress | null>(null);
  const fileRef = useRef<HTMLInputElement>(null);
  async function exportData() {
    setBusy(true);
    try {
      const blob = await buildSqlDump();
      await saveBlob(blob, `sarafi-data-${new Date().toISOString().slice(0, 10)}.sql`);
      toast.push("فایل خروجی ذخیره شد");
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setBusy(false); }
  }
  async function importData(file: File) {
    setBusy(true);
    try {
      const res = await importSqlFile(file, { replace: true, onProgress: setProgress });
      toast.push(`دیتا وارد شد — ${fmt(res.rows)} ردیف`);
      setTimeout(() => location.reload(), 1200);
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
    finally { setBusy(false); setProgress(null); }
  }
  return (
    <>
      <PageHead title="انتقالات دیتا حواله ها" desc="Data Import Export" />
      <div className="grid grid-2">
        <div className="card">
          <div className="card-body">
            <h3>Export System Data</h3>
            <h4>Click below button to export data to system</h4>
            <span style={{ color: "var(--red)", fontSize: 11 }}>Please download file carefully to your system.</span>
            <div style={{ marginTop: 16 }}>
              <button className="btn btn-dark btn-lg" disabled={busy} onClick={exportData}>Download</button>
            </div>
          </div>
        </div>
        <div className="card">
          <div className="card-body">
            <h3>Import System Data</h3>
            <h4>Please upload file to import data to system</h4>
            <input ref={fileRef} type="file" accept=".sql,text/plain" className="input" style={{ height: "auto", padding: 6, marginTop: 10 }}
              onChange={(e) => { const f = e.target.files?.[0]; if (f) importData(f); e.target.value = ""; }} />
            <div style={{ marginTop: 14 }}>
              <button className="btn btn-light-dark btn-lg" disabled={busy} onClick={() => fileRef.current?.click()}>
                {busy ? <Loader2 className="spin" size={16} /> : <Upload size={16} />} Import
              </button>
            </div>
            {progress && <div style={{ marginTop: 12, fontSize: 11 }}>{progress.message} — {progress.percent}٪</div>}
          </div>
        </div>
      </div>
    </>
  );
}
