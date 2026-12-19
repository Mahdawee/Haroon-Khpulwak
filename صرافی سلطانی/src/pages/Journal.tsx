import { useEffect, useMemo, useState } from "react";
import { useNavigate, useSearchParams } from "react-router-dom";
import { Plus, ReceiptText, Trash2, Eye, X, Filter, Download } from "lucide-react";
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
  const navigate = useNavigate();
  const [busy, setBusy] = useState(false);
  const [date, setDate] = useState(todaySql());
  const [mashkok, setMashkok] = useState(false);
  const [comm, setComm] = useState(false);
  const [queue, setQueue] = useState<Row[]>([]);
  const blank = () => ({ account: "", transType: "credit" as const, currency: currencies[0]?.uid || "", amount: "", description: "" });
  const [entry, setEntry] = useState<Row>(blank());
  const set = (k: keyof Row, v: any) => setEntry((x) => ({ ...x, [k]: v }));

  useEffect(() => {
    if (!open) return;
    setDate(todaySql());
    setQueue([]);
    setEntry(blank());
    setMashkok(false); setComm(false);
  }, [open]);

  const nameOf = (uid: string) => customers.find((c) => c.uid === uid)?.name_full || uid || "—";
  const ccyName = (uid: string) => currencies.find((c) => c.uid === uid)?.name || "—";

  function addRow() {
    if (!entry.account) return toast.push("حساب را انتخاب کنید", "error");
    if (!entry.currency) return toast.push("واحد پول را انتخاب کنید", "error");
    if (!num(entry.amount)) return toast.push("مبلغ را وارد کنید", "error");
    setQueue((q) => [...q, entry]);
    setEntry({ ...blank(), transType: entry.transType, currency: entry.currency, account: entry.account });
  }

  async function submit() {
    if (!queue.length) return toast.push("حداقل یک قلم را به لیست اضافه کنید", "error");
    setBusy(true);
    try {
      const payload: JournalInput[] = queue.map((r) => ({
        date, transType: r.transType, account: r.account, journalType: "simple",
        currency: r.currency, amount: num(r.amount), description: r.description, mashkok, comm,
      }));
      const count = await createJournal(payload);
      toast.push(`${count.toLocaleString("fa-AF")} سند ژورنال ثبت شد`);
      setQueue([]);
      onSaved(); onClose();
    } catch (e: any) {
      toast.push(String(e?.message || e), "error");
    } finally { setBusy(false); }
  }

  const totalCredit = queue.filter((r) => r.transType === "credit").reduce((s, r) => s + num(r.amount), 0);
  const totalDebit = queue.filter((r) => r.transType === "debit").reduce((s, r) => s + num(r.amount), 0);

  return (
    <Modal open={open} onClose={onClose} size="lg" title="مطلب ثبت شده در روزنامه، قلم روزنامه، دفتر روزنامه"
      footer={<button className="entry-submit" disabled={busy} onClick={submit}>{busy ? <span className="spinner light" /> : "ثبت"}</button>}>
      <div className="entry-modal">
        <div className="entry-grid entry-grid-3" style={{ marginBottom: 12, alignItems: "end" }}>
          <div className="entry-balance-line" style={{ alignItems: "flex-start" }}>
            <span>موجودی حساب جمع</span>
          </div>
          <div className="entry-balance-line"><span>موجودی حساب بنام</span></div>
          <button type="button" className="customer-add-card" onClick={() => { onClose(); navigate("/customers?new=1"); }}>
            <span className="plus">+</span>
            <span>ثبت مشتری<br />متفرقه</span>
          </button>
        </div>

        <div className="entry-grid entry-grid-3">
          <Field label="تاریخ"><input className="input ltr" type="date" value={date} onChange={(e) => setDate(e.target.value)} /></Field>
          <Field label="تایپ کردن">
            <select className="select" value={entry.transType} onChange={(e) => set("transType", e.target.value)}>
              <option value="credit">جمع</option>
              <option value="debit">بنام</option>
            </select>
          </Field>
          <Field label="حساب"><CustomerPicker customers={customers} value={entry.account} onChange={(v) => set("account", v)} allowEmpty={false} /></Field>
        </div>

        <div className="entry-grid entry-grid-3" style={{ marginTop: 10 }}>
          <Field label="واحد پول">
            <select className="select" value={entry.currency} onChange={(e) => set("currency", e.target.value)}>
              <option value="">--انتخاب--</option>
              {currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
            </select>
          </Field>
          <Field label="مبلغ"><input className="input ltr" inputMode="decimal" placeholder="مبلغ" value={entry.amount} onChange={(e) => set("amount", e.target.value)} /></Field>
          <Field label="شرح"><textarea className="input" rows={2} placeholder="شرح" value={entry.description} onChange={(e) => set("description", e.target.value)} /></Field>
        </div>

        <div className="check-strip" style={{ marginTop: 12 }}>
          <label><input type="checkbox" checked={mashkok} onChange={(e) => setMashkok(e.target.checked)} /> همین معامله مشکوک است؟</label>
          <label><input type="checkbox" checked={comm} onChange={(e) => setComm(e.target.checked)} /> همین معامله مربوط کمیشن است؟</label>
        </div>

        <button type="button" className="pill-add" style={{ marginTop: 12 }} onClick={addRow}>افزودن به لیست</button>

        <div className="entry-table-wrap">
          <table className="tbl">
            <thead><tr><th>تایپ کردن</th><th>حساب</th><th>واحد پول</th><th>مبلغ</th><th>Details</th><th>انجام</th></tr></thead>
            <tbody>
              {queue.map((r, i) => (
                <tr key={i}>
                  <td><span className={`chip ${r.transType === "credit" ? "green" : "red"}`}>{r.transType === "credit" ? "جمع" : "بنام"}</span></td>
                  <td>{nameOf(r.account)}</td>
                  <td>{ccyName(r.currency)}</td>
                  <td className="ltr money">{fmt(r.amount)}</td>
                  <td style={{ maxWidth: 220, color: "var(--m-muted)" }}>{r.description || "—"}</td>
                  <td><button className="act danger" type="button" onClick={() => setQueue((q) => q.filter((_, k) => k !== i))}><Trash2 size={12} /></button></td>
                </tr>
              ))}
              {!queue.length && <tr><td colSpan={6} style={{ color: "var(--m-muted)", padding: 16 }}>هنوز قلمی به لیست اضافه نشده است</td></tr>}
            </tbody>
            <tfoot>
              <tr>
                <td colSpan={3} style={{ textAlign: "right" }}>توتل بنام مشتری:</td>
                <td className="ltr">{fmt(totalDebit)}</td>
                <td colSpan={2} style={{ textAlign: "left" }}>توتل جمع مشتری: <b className="ltr">{fmt(totalCredit)}</b></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </Modal>
  );
}
