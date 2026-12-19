import { useEffect, useMemo, useState } from "react";
import { useSearchParams } from "react-router-dom";
import { Calculator, Plus, ReceiptText, Trash2, Eye, X, ArrowLeftRight, Filter, Download } from "lucide-react";
import { useApp, loadCustomersForPicker } from "../state/app";
import { useAsync, useDebounced } from "../lib/hooks";
import { journalList } from "../db/queries";
import { createJournal, deleteByUid, round2, type JournalInput } from "../db/accounting";
import {
  Confirm, CustomerPicker, DateText, Empty, ErrorBox, Field, Loading, Modal, Money,
  PageHead, Pagination, SearchInput, useToast,
} from "../components/ui";
import { fmt, num } from "../lib/format";
import { exportCsv } from "../lib/csv";
import { todaySql } from "../db/util";

type Row = {
  account: string; transType: "debit" | "credit"; currency: string; amount: string; description: string;
};

export default function Journal() {
  const { currencies, revision, refresh, company } = useApp();
  const toast = useToast();
  const [params, setParams] = useSearchParams();
  const [q, setQ] = useState("");
  const dq = useDebounced(q);
  const [type, setType] = useState("");
  const [currency, setCurrency] = useState("");
  const [from, setFrom] = useState("");
  const [to, setTo] = useState("");
  const [page, setPage] = useState(1);
  const [open, setOpen] = useState(params.get("new") === "1");
  const [selected, setSelected] = useState<any>(null);
  const [deleting, setDeleting] = useState<any>(null);

  const { data: customers } = useAsync(() => loadCustomersForPicker(), [], {});
  const { data, loading, error, reload } = useAsync(
    () => journalList({ q: dq, type, currency, from, to, page, pageSize: 25 }),
    [dq, type, currency, from, to, page, revision]
  );

  useEffect(() => { if (params.get("new") === "1") { setOpen(true); params.delete("new"); setParams(params, { replace: true }); } }, []);

  function close() { setOpen(false); }

  async function exportAll() {
    try {
      const all = await journalList({ q: dq, type, currency, from, to, page: 1, pageSize: 100000 });
      const p = await exportCsv(`journal-${new Date().toISOString().slice(0, 10)}`, [
        { key: "id", title: "شماره" },
        { key: "journal_date", title: "تاریخ" },
        { key: "account_name", title: "حساب" },
        { key: "transaction_type", title: "نوع", value: (r: any) => r.transaction_type === "credit" ? "جمع" : "بنام" },
        { key: "ccy_name", title: "ارز" },
        { key: "paid_amount", title: "برد" },
        { key: "recieved_amount", title: "رسید" },
        { key: "journal_type", title: "نوع سند" },
        { key: "description", title: "شرح" },
      ], all.rows);
      if (p) toast.push(`${all.rows.length} سند خروجی گرفته شد`);
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  async function remove() {
    if (!deleting) return;
    try {
      await deleteByUid("Journal", deleting.uid);
      toast.push("سند ژورنال حذف شد");
      setDeleting(null); setSelected(null); reload(); refresh();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  return (
    <>
      <PageHead
        title="جمع / بنام"
        desc="ثبت رسیدگی و بردگی حساب‌ها — دفتر ژورنال"
        actions={
          <>
            <button className="btn" onClick={exportAll}><Download size={15} /> خروجی</button>
            <button className="btn btn-primary" onClick={() => setOpen(true)}><Plus size={16} /> سند جدید</button>
          </>
        }
      />
      <div className="card">
        <div className="toolbar">
          <SearchInput value={q} onChange={(v) => { setQ(v); setPage(1); }} placeholder="جستجوی حساب، شرح یا نمبر سند…" style={{ flex: 1, minWidth: 200 }} />
          <select className="select" value={type} onChange={(e) => { setType(e.target.value); setPage(1); }} style={{ width: 120 }}>
            <option value="">همه انواع</option>
            <option value="debit">بنام (برد)</option>
            <option value="credit">جمع (رسید)</option>
          </select>
          <select className="select" value={currency} onChange={(e) => { setCurrency(e.target.value); setPage(1); }} style={{ width: 130 }}>
            <option value="">همه ارزها</option>
            {currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
          </select>
          <input className="input" type="date" value={from} onChange={(e) => { setFrom(e.target.value); setPage(1); }} style={{ width: 135 }} title="از تاریخ" />
          <input className="input" type="date" value={to} onChange={(e) => { setTo(e.target.value); setPage(1); }} style={{ width: 135 }} title="الی تاریخ" />
          {(q || type || currency || from || to) && (
            <button className="btn btn-sm btn-ghost" onClick={() => { setQ(""); setType(""); setCurrency(""); setFrom(""); setTo(""); setPage(1); }}>
              <X size={13} /> پاک کردن
            </button>
          )}
        </div>
        {error && <ErrorBox error={error} onRetry={reload} />}
        {loading && !data ? <Loading /> : data ? (
          <>
            <div className="table-wrap">
              {data.rows.length ? (
                <table className="tbl">
                  <thead>
                    <tr>
                      <th style={{ width: 48 }}>شماره</th>
                      <th>تاریخ</th>
                      <th>حساب</th>
                      <th className="ltr">نرخ</th>
                      <th>نوعیت</th>
                      <th className="ltr">جمع (رسید)</th>
                      <th className="ltr">بنام (برد)</th>
                      <th>تفصیل</th>
                      <th>ثبت‌کننده</th>
                      <th style={{ width: 62 }}>عملیات</th>
                    </tr>
                  </thead>
                  <tbody>
                    {data.rows.map((j, i) => {
                      const credit = j.transaction_type === "credit";
                      return (
                        <tr key={j.uid}>
                          <td>{(page - 1) * 25 + i + 1}</td>
                          <td><DateText value={j.journal_date} /></td>
                          <td>
                            <div className="cust-cell">
                              <span className="avatar-sm" style={{ background: j.account === company.uid ? "#0e9f98" : "#3699ff" }}>{j.account_name?.slice(0, 1) || "؟"}</span>
                              <div>
                                <b>{j.account_name || j.firstname || "—"}</b>
                                <span>{j.account === company.uid ? "حساب شرکت" : (j.recieved_currency_name || j.paid_currency_name || "مشتری")}</span>
                              </div>
                            </div>
                          </td>
                          <td className="ltr">{j.rate ? fmt(j.rate, 4) : "—"}</td>
                          <td><span className={`chip ${credit ? "green" : "red"}`}>{credit ? "جمع" : "بنام"}</span></td>
                          <td className="ltr money" style={{ color: "#0e9f98" }}>{Number(j.recieved_amount) ? fmt(j.recieved_amount) : "—"}</td>
                          <td className="ltr money" style={{ color: "#f64e60" }}>{Number(j.paid_amount) ? fmt(j.paid_amount) : "—"}</td>
                          <td style={{ maxWidth: 260, fontSize: 10.5, color: "var(--muted)", overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }} title={j.description || ""}>{j.description || "—"}</td>
                          <td style={{ fontSize: 10.5, color: "var(--muted)" }}>{j.user_name || "—"}</td>
                          <td>
                            <div className="tbl-act">
                              <button className="act" title="مشاهده" onClick={() => setSelected(j)}><Eye /></button>
                              <button className="act danger" title="حذف" onClick={() => setDeleting(j)}><Trash2 /></button>
                            </div>
                          </td>
                        </tr>
                      );
                    })}
                  </tbody>
                </table>
              ) : <Empty title="سندی مطابق فلتر پیدا نشد" desc="فلترها را تغییر دهید یا سند جدید ثبت کنید" />}
            </div>
            <Pagination page={page} pages={data.pages} total={data.total} onPage={setPage} label="سند" />
          </>
        ) : null}
      </div>

      <NewJournalModal open={open} onClose={close} currencies={currencies}
        company={company} customers={customers || []} onSaved={() => { reload(); refresh(); }} />

      <Modal open={!!selected} onClose={() => setSelected(null)} title="جزئیات سند ژورنال"
        sub={selected ? `سند ${selected.uid}` : ""}
        footer={selected && (
          <>
            <button className="btn btn-danger" onClick={() => { setDeleting(selected); setSelected(null); }}><Trash2 size={15} /> حذف سند</button>
            <button className="btn" onClick={() => setSelected(null)}>بستن</button>
          </>
        )}>
        {selected && (
          <div style={{ display: "grid", gap: 14 }}>
            <div className="kv">
              <dt>حساب</dt><dd>{selected.account_name}</dd>
              <dt>تاریخ</dt><dd><DateText value={selected.journal_date} /> — {selected.journal_date}</dd>
              <dt>نوع</dt><dd>{selected.transaction_type === "credit" ? "جمع (رسیدگی)" : "بنام (بردگی)"}</dd>
              <dt>ارز</dt><dd>{selected.ccy_name}</dd>
              <dt>مبلغ</dt><dd dir="ltr">{fmt(selected.transaction_type === "credit" ? selected.recieved_amount : selected.paid_amount)}</dd>
              {selected.journal_type === "exchange" && <>
                <dt>مبلغ برد</dt><dd dir="ltr">{fmt(selected.paid_amount)}</dd>
                <dt>مبلغ رسید</dt><dd dir="ltr">{fmt(selected.recieved_amount)}</dd>
                <dt>نرخ</dt><dd dir="ltr">{fmt(selected.rate, 4)}</dd>
              </>}
              <dt>شرح</dt><dd style={{ fontWeight: 400 }}>{selected.description || "—"}</dd>
              <dt>ثبت‌کننده</dt><dd>{selected.user_name || "—"}</dd>
              <dt>مشکوک</dt><dd>{selected.mashkok === "yes" ? "بله" : "خیر"}</dd>
              <dt>ووچر</dt><dd style={{ direction: "ltr", fontSize: 10 }}>{selected.voucher_id}</dd>
            </div>
            <div className="notice info">
              <div>این سند در استیتمنت حساب به‌صورت {selected.transaction_type === "credit" ? "جمع" : "بنام"} ثبت شده است.</div>
            </div>
          </div>
        )}
      </Modal>

      <Confirm open={!!deleting} onClose={() => setDeleting(null)} onConfirm={remove}
        text={<>آیا از حذف سند <b>{deleting?.account_name}</b> با مبلغ <b dir="ltr">{fmt(deleting?.transaction_type === "credit" ? deleting?.recieved_amount : deleting?.paid_amount)}</b> مطمئن هستید؟ قیدهای استیتمنت مرتبط نیز حذف می‌شوند.</>} />
    </>
  );
}

function NewJournalModal({ open, onClose, currencies, company, customers, onSaved }: {
  open: boolean; onClose: () => void; currencies: any[]; company: any; customers: any[]; onSaved: () => void;
}) {
  const toast = useToast();
  const [mode, setMode] = useState<"simple" | "exchange">("simple");
  const [date, setDate] = useState(todaySql());
  const [rows, setRows] = useState<Row[]>([{ account: "", transType: "credit", currency: "", amount: "", description: "" }]);
  const [busy, setBusy] = useState(false);
  const [mashkok, setMashkok] = useState(false);
  const [comm, setComm] = useState(false);

  const [ex, setEx] = useState({
    account: "", transType: "credit" as "credit" | "debit",
    paidCurrency: "", paidAmount: "", recCurrency: "", recAmount: "",
    rate: "", formula: "multiply" as "multiply" | "divide", description: "",
  });

  useEffect(() => {
    if (open) {
      setDate(todaySql());
      setRows([{ account: "", transType: "credit", currency: currencies[0]?.uid || "", amount: "", description: "" }]);
      setEx((e) => ({ ...e, paidCurrency: currencies.find((c) => c.is_high)?.uid || currencies[0]?.uid || "", recCurrency: currencies.find((c) => c.is_afghani)?.uid || currencies[1]?.uid || "" }));
    }
  }, [open, currencies]);

  const setRow = (i: number, patch: Partial<Row>) => setRows((rs) => rs.map((r, k) => k === i ? { ...r, ...patch } : r));

  const exCalc = useMemo(() => {
    const rate = num(ex.rate);
    const p = num(ex.paidAmount);
    const r = num(ex.recAmount);
    const mult = ex.formula === "multiply";
    let computed = 0;
    if (rate > 0) {
      if (ex.transType === "credit" && r > 0) computed = mult ? r * rate : r / rate;
      if (ex.transType === "debit" && p > 0) computed = mult ? p * rate : p / rate;
    }
    return computed ? round2(computed) : 0;
  }, [ex]);

  function addExchangeRow() {
    if (!ex.account) { toast.push("حساب را انتخاب کنید", "error"); return; }
    if (!ex.paidCurrency || !ex.recCurrency || ex.paidCurrency === ex.recCurrency) { toast.push("ارز برد و رسید باید متفاوت باشند", "error"); return; }
    let p = num(ex.paidAmount), r = num(ex.recAmount);
    if (!p && r) p = exCalc;
    if (!r && p) r = exCalc;
    if (!p || !r) { toast.push("مبلغ و نرخ را وارد کنید", "error"); return; }
    // ذخیرهٔ اطلاعات تبادل در صف ثبت
    setExchangeQueue((qs) => [...qs, { ...ex, paidAmount: String(p), recAmount: String(r) }]);
    setEx((e) => ({ ...e, paidAmount: "", recAmount: "", rate: "", description: "" }));
  }

  const [exchangeQueue, setExchangeQueue] = useState<any[]>([]);

  async function submit() {
    setBusy(true);
    try {
      let count = 0;
      if (mode === "simple") {
        const payload: JournalInput[] = rows.filter((r) => r.account && num(r.amount) > 0 && r.currency).map((r) => ({
          date, transType: r.transType, account: r.account, journalType: "simple",
          currency: r.currency, amount: num(r.amount), description: r.description, mashkok, comm,
        }));
        if (!payload.length) { toast.push("حداقل یک ردیف کامل وارد کنید", "error"); return; }
        count = await createJournal(payload);
      } else {
        if (!exchangeQueue.length) { toast.push("حداقل یک ردیف تبادله اضافه کنید", "error"); return; }
        count = await createJournal(exchangeQueue.map((x) => ({
          date, transType: x.transType, account: x.account, journalType: "exchange",
          paidCurrency: x.paidCurrency, paidAmount: num(x.paidAmount),
          recCurrency: x.recCurrency, recAmount: num(x.recAmount),
          rate: num(x.rate), formula: x.formula, description: x.description, mashkok, comm,
        })));
      }
      toast.push(`${count.toLocaleString("fa-AF")} سند ژورنال ثبت شد`);
      setExchangeQueue([]);
      onSaved(); onClose();
    } catch (e: any) {
      toast.push(String(e?.message || e), "error");
    } finally { setBusy(false); }
  }

  const total = rows.reduce((s, r) => s + num(r.amount), 0);

  return (
    <Modal open={open} onClose={onClose} size="lg" title="ثبت سند جدید ژورنال" sub="جمع = رسیدگی / بنام = بردگی"
      footer={
        <>
          <button className="btn btn-primary" disabled={busy} onClick={submit}>
            {busy ? <span className="spinner light" /> : <ReceiptText size={15} />} ثبت در دفتر
          </button>
          <button className="btn" onClick={onClose}>انصراف</button>
          <div className="spacer" />
          <div style={{ fontSize: 11, color: "var(--muted)" }}>جمع ردیف‌ها: <b dir="ltr">{fmt(total)}</b></div>
        </>
      }>
      <div style={{ display: "flex", gap: 8, marginBottom: 16 }}>
        <div className="seg">
          <button className={mode === "simple" ? "active" : ""} onClick={() => setMode("simple")}>ساده</button>
          <button className={mode === "exchange" ? "active" : ""} onClick={() => setMode("exchange")}>تبادله</button>
        </div>
        <div style={{ flex: 1 }} />
        <Field label="تاریخ سند" style={{ width: 160 }}>
          <input className="input" type="date" value={date} onChange={(e) => setDate(e.target.value)} />
        </Field>
      </div>

      {mode === "simple" ? (
        <>
          <div className="rows-editor">
            <div className="head">
              <span>حساب</span><span>نوع</span><span>ارز</span><span>مبلغ</span><span />
            </div>
            {rows.map((r, i) => (
              <div className="row" key={i}>
                <CustomerPicker customers={customers} value={r.account} onChange={(v) => setRow(i, { account: v })} />
                <select className="select" value={r.transType} onChange={(e) => setRow(i, { transType: e.target.value as any })}>
                  <option value="credit">جمع (رسید)</option>
                  <option value="debit">بنام (برد)</option>
                </select>
                <select className="select" value={r.currency} onChange={(e) => setRow(i, { currency: e.target.value })}>
                  <option value="">ارز</option>
                  {currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
                </select>
                <input className="input ltr" inputMode="decimal" placeholder="0" value={r.amount} onChange={(e) => setRow(i, { amount: e.target.value })} />
                <button className="icon-x" onClick={() => setRows((rs) => rs.length > 1 ? rs.filter((_, k) => k !== i) : rs)}><X size={14} /></button>
              </div>
            ))}
          </div>
          <button className="btn btn-sm" style={{ marginTop: 8 }} onClick={() => setRows((rs) => [...rs, { account: rs[rs.length - 1]?.account || "", transType: "credit", currency: rs[rs.length - 1]?.currency || currencies[0]?.uid || "", amount: "", description: "" }])}>
            <Plus size={14} /> افزودن ردیف
          </button>
          <div style={{ marginTop: 12 }}>
            <Field label="شرح (برای همهٔ ردیف‌ها)">
              <input className="input" value={rows[0]?.description || ""} onChange={(e) => setRows((rs) => rs.map((r) => ({ ...r, description: e.target.value })))} placeholder="مثلاً رسیدگی نقدی — جلد ۱۵" />
            </Field>
          </div>
        </>
      ) : (
        <>
          <div className="grid grid-2" style={{ marginBottom: 12 }}>
            <Field label="حساب" req>
              <CustomerPicker customers={customers} value={ex.account} onChange={(v) => setEx({ ...ex, account: v })} />
            </Field>
            <Field label="نوع ورودی" req>
              <select className="select" value={ex.transType} onChange={(e) => setEx({ ...ex, transType: e.target.value as any })}>
                <option value="credit">جمع — مبلغ رسید را مشتری می‌دهد</option>
                <option value="debit">بنام — مبلغ برد را مشتری می‌گیرد</option>
              </select>
            </Field>
          </div>
          <div className="grid grid-2" style={{ marginBottom: 12 }}>
            <div style={{ background: "var(--paper)", padding: 12, borderRadius: 12 }}>
              <div className="section-title" style={{ marginTop: 0 }}>طرف برد (paid)</div>
              <div className="field-row">
                <Field label="ارز برد"><select className="select" value={ex.paidCurrency} onChange={(e) => setEx({ ...ex, paidCurrency: e.target.value })}>
                  <option value="">انتخاب</option>{currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
                </select></Field>
                <Field label="مبلغ برد"><input className="input ltr" value={ex.paidAmount} onChange={(e) => setEx({ ...ex, paidAmount: e.target.value })} placeholder="0" /></Field>
              </div>
            </div>
            <div style={{ background: "var(--paper)", padding: 12, borderRadius: 12 }}>
              <div className="section-title" style={{ marginTop: 0 }}>طرف رسید (received)</div>
              <div className="field-row">
                <Field label="ارز رسید"><select className="select" value={ex.recCurrency} onChange={(e) => setEx({ ...ex, recCurrency: e.target.value })}>
                  <option value="">انتخاب</option>{currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
                </select></Field>
                <Field label="مبلغ رسید"><input className="input ltr" value={ex.recAmount} onChange={(e) => setEx({ ...ex, recAmount: e.target.value })} placeholder="0" /></Field>
              </div>
            </div>
          </div>
          <div className="field-row-3" style={{ marginBottom: 12 }}>
            <Field label="نرخ"><input className="input ltr" value={ex.rate} onChange={(e) => setEx({ ...ex, rate: e.target.value })} placeholder="0.00" /></Field>
            <Field label="فارمول"><select className="select" value={ex.formula} onChange={(e) => setEx({ ...ex, formula: e.target.value as any })}>
              <option value="multiply">ضرب (×)</option><option value="divide">تقسیم (÷)</option>
            </select></Field>
            <Field label="مبلغ محاسبه‌شده"><input className="input ltr" readOnly value={exCalc || ""} placeholder="—" style={{ background: "var(--paper)" }} /></Field>
          </div>
          <Field label="شرح"><input className="input" value={ex.description} onChange={(e) => setEx({ ...ex, description: e.target.value })} /></Field>
          <button className="btn btn-gold" style={{ marginTop: 10 }} onClick={addExchangeRow}><Calculator size={15} /> افزودن به لیست ثبت</button>
          {exchangeQueue.length > 0 && (
            <div className="table-wrap" style={{ marginTop: 12, border: "1px solid var(--line)", borderRadius: 10 }}>
              <table className="tbl">
                <thead><tr><th>حساب</th><th>نوع</th><th>برد</th><th>رسید</th><th>نرخ</th><th /></tr></thead>
                <tbody>
                  {exchangeQueue.map((x, i) => (
                    <tr key={i}>
                      <td>{customers.find((c) => c.uid === x.account)?.name_full || x.account}</td>
                      <td><span className={`chip ${x.transType === "credit" ? "green" : "red"}`}>{x.transType === "credit" ? "جمع" : "بنام"}</span></td>
                      <td className="ltr">{fmt(x.paidAmount)}</td>
                      <td className="ltr">{fmt(x.recAmount)}</td>
                      <td className="ltr">{fmt(x.rate, 2)}</td>
                      <td><button className="icon-x" onClick={() => setExchangeQueue((q) => q.filter((_, k) => k !== i))}><Trash2 size={13} /></button></td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </>
      )}

      <div style={{ display: "flex", gap: 18, marginTop: 14 }}>
        <label style={{ display: "flex", alignItems: "center", gap: 6, fontSize: 11 }}>
          <input type="checkbox" checked={mashkok} onChange={(e) => setMashkok(e.target.checked)} /> معاملهٔ مشکوک
        </label>
        <label style={{ display: "flex", alignItems: "center", gap: 6, fontSize: 11 }}>
          <input type="checkbox" checked={comm} onChange={(e) => setComm(e.target.checked)} /> دارای کمیشن
        </label>
      </div>
      <div className="notice info" style={{ marginTop: 12 }}>
        <div>در حالت ساده، «جمع» مبلغ رسیدگی (به صرافی) و «بنام» مبلغ بردگی (از صرافی) است. در حالت تبادله، هر دو طرف برد و رسید در یک سند ثبت می‌شوند و قید شرکت نیز خودکار ایجاد می‌گردد.</div>
      </div>
    </Modal>
  );
}
