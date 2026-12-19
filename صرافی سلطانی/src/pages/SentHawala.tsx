import { useEffect, useMemo, useState } from "react";
import { useSearchParams } from "react-router-dom";
import { ArrowUpFromLine, Eye, Plus, Send, Trash2, X } from "lucide-react";
import { useApp, loadCustomersForPicker } from "../state/app";
import { useAsync, useDebounced } from "../lib/hooks";
import { hawalaList } from "../db/queries";
import { createSentHawala, deleteByUid, nextNumber, round2 } from "../db/accounting";
import {
  Confirm, CustomerPicker, DateText, Empty, ErrorBox, Field, Loading, Modal, PageHead,
  Pagination, SearchInput, useToast,
} from "../components/ui";
import { fmt, num } from "../lib/format";
import { todaySql } from "../db/util";

export default function SentHawala() {
  const { currencies, revision, refresh, company } = useApp();
  const toast = useToast();
  const [params, setParams] = useSearchParams();
  const [q, setQ] = useState("");
  const dq = useDebounced(q);
  const [status, setStatus] = useState("");
  const [from, setFrom] = useState("");
  const [to, setTo] = useState("");
  const [page, setPage] = useState(1);
  const [open, setOpen] = useState(params.get("new") === "1");
  const [selected, setSelected] = useState<any>(null);
  const [deleting, setDeleting] = useState<any>(null);
  const [customers, setCustomers] = useState<any[]>([]);

  useEffect(() => { loadCustomersForPicker().then(setCustomers); }, [revision]);
  const { data, loading, error, reload } = useAsync(
    () => hawalaList("sent", { q: dq, status, from, to, page, pageSize: 25 }),
    [dq, status, from, to, page, revision]
  );

  useEffect(() => {
    if (params.get("new") === "1") { setOpen(true); params.delete("new"); setParams(params, { replace: true }); }
  }, []);

  async function remove() {
    if (!deleting) return;
    try { await deleteByUid("Sent Hawala", deleting.uid); toast.push("حواله حذف شد"); setDeleting(null); reload(); refresh(); }
    catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  return (
    <>
      <PageHead title="لیست حواله های ارسالی" desc="حواله‌های صادره از صندوق یا حساب مشتریان"
        actions={<button className="btn btn-primary" onClick={() => setOpen(true)}><Plus size={16} /> حوالهٔ جدید</button>} />

      <div className="card">
        <div className="toolbar">
          <SearchInput value={q} onChange={(v) => { setQ(v); setPage(1); }} placeholder="جستجوی نمبر حواله، فرستنده یا گیرنده…" style={{ flex: 1, minWidth: 200 }} />
          <select className="select" value={status} onChange={(e) => { setStatus(e.target.value); setPage(1); }} style={{ width: 130 }}>
            <option value="">همه وضعیت‌ها</option>
            <option value="passed">پاس‌شده</option>
            <option value="pending">در انتظار</option>
            <option value="cancelled">لغوشده</option>
          </select>
          <input className="input" type="date" value={from} onChange={(e) => { setFrom(e.target.value); setPage(1); }} style={{ width: 135 }} />
          <input className="input" type="date" value={to} onChange={(e) => { setTo(e.target.value); setPage(1); }} style={{ width: 135 }} />
          {(q || status || from || to) && <button className="btn btn-sm btn-ghost" onClick={() => { setQ(""); setStatus(""); setFrom(""); setTo(""); setPage(1); }}><X size={13} /> پاک کردن</button>}
        </div>
        {error && <ErrorBox error={error} onRetry={reload} />}
        {loading && !data ? <Loading /> : data ? (
          <>
            <div className="table-wrap">
              {data.rows.length ? (
                <table className="tbl">
                  <thead>
                    <tr>
                      <th style={{ width: 42 }}>#</th>
                      <th>تاریخ</th>
                      <th>فرستنده</th>
                      <th>گیرنده</th>
                      <th>ولایت</th>
                      <th>از حساب</th>
                      <th>به حساب</th>
                      <th>نمبر حواله</th>
                      <th className="ltr">مبلغ</th>
                      <th className="ltr">نرخ</th>
                      <th className="ltr">مبلغ تبادله</th>
                      <th className="ltr">کمیشن</th>
                      <th className="ltr">کمیشن برد</th>
                      <th>تفصیل</th>
                      <th>سند</th>
                      <th>معلومات</th>
                      <th>وضعیت</th>
                      <th>ثبت‌کننده</th>
                      <th style={{ width: 58 }}>عملیات</th>
                    </tr>
                  </thead>
                  <tbody>
                    {data.rows.map((h, i) => (
                      <tr key={h.uid}>
                        <td>{(page - 1) * 25 + i + 1}</td>
                        <td><DateText value={h.hawala_date} /></td>
                        <td style={{ fontWeight: 700 }}>{h.sender_name || "—"}</td>
                        <td>{h.reciever_name || "—"}</td>
                        <td>{h.province || "—"}</td>
                        <td style={{ fontSize: 10.5 }}>{h.from_account_name || (h.hawala_type === "sent_hawala_cash" ? "صندوق شرکت" : "—")}</td>
                        <td style={{ fontSize: 10.5 }}>{h.to_account_name || "—"}</td>
                        <td><span className="chip gray" dir="ltr">{h.hawala_num}</span></td>
                        <td className="ltr money">{fmt(h.send_amount)} <span style={{ fontSize: 9, color: "var(--muted-2)" }}>{h.send_ccy}</span></td>
                        <td className="ltr">{h.rate ? fmt(h.rate, 4) : "—"}</td>
                        <td className="ltr">{fmt(h.recieved_amount)} <span style={{ fontSize: 9, color: "var(--muted-2)" }}>{h.rec_ccy}</span></td>
                        <td className="ltr" style={{ color: "var(--green)" }}>{fmt(h.credit_commission)}</td>
                        <td className="ltr" style={{ color: "var(--red)" }}>{fmt(h.debit_commission)}</td>
                        <td style={{ maxWidth: 190, fontSize: 10.5, color: "var(--muted)", overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }} title={h.description || ""}>{h.description || "—"}</td>
                        <td>{h.hawala_doc ? <span className="chip blue">دارد</span> : "—"}</td>
                        <td style={{ fontSize: 10 }}>{h.sender_info_mobile || h.status_details || "—"}</td>
                        <td>
                          {h.status === "passed" ? <span className="chip green">پاس‌شده</span>
                            : h.status === "cancelled" ? <span className="chip red">لغو</span>
                              : <span className="chip amber">در انتظار</span>}
                        </td>
                        <td style={{ fontSize: 10.5, color: "var(--muted)" }}>{h.user_name || "—"}</td>
                        <td>
                          <div className="tbl-act">
                            <button className="act" title="مشاهده" onClick={() => setSelected(h)}><Eye /></button>
                            <button className="act danger" title="حذف" onClick={() => setDeleting(h)}><Trash2 /></button>
                          </div>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              ) : <Empty title="حواله‌ای پیدا نشد" desc="با دکمهٔ حوالهٔ جدید شروع کنید" />}
            </div>
            <Pagination page={page} pages={data.pages} total={data.total} onPage={setPage} label="حواله" />
          </>
        ) : null}
      </div>

      <SentModal open={open} onClose={() => setOpen(false)} currencies={currencies} customers={customers}
        company={company} onSaved={() => { reload(); refresh(); }} />

      <Modal open={!!selected} onClose={() => setSelected(null)} title="جزئیات حوالهٔ ارسالی" sub={selected?.uid}
        footer={<><button className="btn btn-danger" onClick={() => { setDeleting(selected); setSelected(null); }}><Trash2 size={14} /> حذف</button><button className="btn" onClick={() => setSelected(null)}>بستن</button></>}>
        {selected && (
          <div className="kv">
            <dt>نمبر حواله</dt><dd dir="ltr">{selected.hawala_num}</dd>
            <dt>تاریخ</dt><dd><DateText value={selected.hawala_date} /></dd>
            <dt>فرستنده</dt><dd>{selected.sender_name}</dd>
            <dt>گیرنده</dt><dd>{selected.reciever_name}</dd>
            <dt>از حساب</dt><dd>{selected.from_account_name}</dd>
            <dt>به حساب</dt><dd>{selected.to_account_name || "—"}</dd>
            <dt>ارز ارسال</dt><dd>{selected.send_ccy} — <span dir="ltr">{fmt(selected.send_amount)}</span></dd>
            <dt>ارز دریافت</dt><dd>{selected.rec_ccy} — <span dir="ltr">{fmt(selected.recieved_amount)}</span></dd>
            <dt>نرخ</dt><dd dir="ltr">{fmt(selected.rate, 4)}</dd>
            <dt>کمیشن</dt><dd dir="ltr">{fmt(selected.credit_commission)}</dd>
            <dt>ولایت</dt><dd>{selected.province || "—"}</dd>
            <dt>شرح</dt><dd style={{ fontWeight: 400 }}>{selected.description || "—"}</dd>
            <dt>وضعیت</dt><dd>{selected.status}</dd>
            <dt>ثبت‌کننده</dt><dd>{selected.user_name || "—"}</dd>
          </div>
        )}
      </Modal>

      <Confirm open={!!deleting} onClose={() => setDeleting(null)} onConfirm={remove}
        text={<>حوالهٔ نمبر <b>{deleting?.hawala_num}</b> و همهٔ قیدهای استیتمنت آن حذف شود؟</>} />
    </>
  );
}

function SentModal({ open, onClose, currencies, customers, company, onSaved }: {
  open: boolean; onClose: () => void; currencies: any[]; customers: any[]; company: any; onSaved: () => void;
}) {
  const toast = useToast();
  const [busy, setBusy] = useState(false);
  const defaultCcy = currencies.find((c) => c.is_high)?.uid || currencies[0]?.uid || "";
  const [f, setF] = useState<any>({
    date: todaySql(), hawalaType: "sent_hawala_cash", hawalaIsRate: "simple",
    fromAccount: "", toAccount: "", hawalaNum: "", sender: "", receiver: "",
    sendCurrency: defaultCcy, sendAmount: "", recCurrency: defaultCcy, recAmount: "",
    rate: "1", formula: "multiply", commission: "", description: "", province: "",
  });

  useEffect(() => {
    if (!open) return;
    nextNumber("sent_hawala", "hawala_num").then((n) => setF((x: any) => ({ ...x, hawalaNum: n })));
    setF((x: any) => ({ ...x, date: todaySql(), fromAccount: "", toAccount: "", sender: "", receiver: "", sendAmount: "", recAmount: "", commission: "", description: "" }));
  }, [open]);

  const set = (k: string, v: any) => setF((x: any) => ({ ...x, [k]: v }));
  const isExchange = f.hawalaIsRate === "exchange";

  const computedRec = useMemo(() => {
    if (!isExchange) return num(f.sendAmount);
    const r = num(f.rate);
    if (!r) return num(f.recAmount);
    return round2(f.formula === "multiply" ? num(f.sendAmount) * r : num(f.sendAmount) / r);
  }, [f.sendAmount, f.rate, f.formula, isExchange]);

  async function submit() {
    setBusy(true);
    try {
      const n = await createSentHawala([{
        date: f.date, hawalaType: f.hawalaType, hawalaIsRate: f.hawalaIsRate,
        fromAccount: f.hawalaType === "sent_hawala_cash" ? company.uid : f.fromAccount,
        toAccount: f.toAccount || undefined, hawalaNum: f.hawalaNum, sender: f.sender, receiver: f.receiver,
        sendCurrency: f.sendCurrency, sendAmount: num(f.sendAmount),
        recCurrency: isExchange ? (f.recCurrency || f.sendCurrency) : f.sendCurrency,
        recAmount: isExchange ? computedRec : num(f.sendAmount),
        rate: isExchange ? num(f.rate) : 1, formula: f.formula,
        creditCommissionCurrency: f.sendCurrency, creditCommission: num(f.commission),
        description: f.description, province: f.province,
      }]);
      toast.push(`${n} حوالهٔ ارسالی ثبت شد`);
      onSaved(); onClose();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); } finally { setBusy(false); }
  }

  return (
    <Modal open={open} onClose={onClose} size="lg" title="ثبت حوالهٔ ارسالی" sub="از صندوق یا حساب مشتری"
      footer={<><button className="btn btn-primary" disabled={busy} onClick={submit}>{busy ? <span className="spinner light" /> : <Send size={15} />} ثبت حواله</button><button className="btn" onClick={onClose}>انصراف</button></>}>
      <div className="grid grid-3" style={{ marginBottom: 12 }}>
        <Field label="تاریخ" req><input className="input" type="date" value={f.date} onChange={(e) => set("date", e.target.value)} /></Field>
        <Field label="نمبر حواله" req><input className="input ltr" inputMode="numeric" value={f.hawalaNum} onChange={(e) => set("hawalaNum", e.target.value)} /></Field>
        <Field label="نوعیت"><select className="select" value={f.hawalaType} onChange={(e) => set("hawalaType", e.target.value)}>
          <option value="sent_hawala_cash">نقده — از صندوق شرکت</option>
          <option value="sent_hawala_account">از حساب مشتری</option>
        </select></Field>
      </div>

      <div className="grid grid-2" style={{ marginBottom: 12 }}>
        {f.hawalaType === "sent_hawala_cash" ? (
          <Field label="از حساب"><input className="input" readOnly value={company.name} style={{ background: "var(--paper)" }} /></Field>
        ) : (
          <Field label="از حساب" req><CustomerPicker customers={customers} value={f.fromAccount} onChange={(v) => set("fromAccount", v)} /></Field>
        )}
        <Field label="به حساب (نمایندگی/گیرنده)"><CustomerPicker customers={customers} value={f.toAccount} onChange={(v) => set("toAccount", v)} /></Field>
      </div>

      <div className="grid grid-2" style={{ marginBottom: 12 }}>
        <Field label="نام فرستنده" req><input className="input" value={f.sender} onChange={(e) => set("sender", e.target.value)} placeholder="نام کامل فرستنده" /></Field>
        <Field label="نام گیرنده" req><input className="input" value={f.receiver} onChange={(e) => set("receiver", e.target.value)} placeholder="نام کامل گیرنده" /></Field>
      </div>

      <div className="grid grid-2" style={{ marginBottom: 12 }}>
        <div style={{ background: "var(--paper)", padding: 12, borderRadius: 12 }}>
          <div className="section-title" style={{ marginTop: 0 }}>مبلغ ارسال</div>
          <div className="field-row">
            <Field label="ارز"><select className="select" value={f.sendCurrency} onChange={(e) => { set("sendCurrency", e.target.value); if (!isExchange) set("recCurrency", e.target.value); }}>
              {currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
            </select></Field>
            <Field label="مبلغ"><input className="input ltr" inputMode="decimal" value={f.sendAmount} onChange={(e) => set("sendAmount", e.target.value)} placeholder="0" /></Field>
          </div>
        </div>
        <div style={{ background: "var(--paper)", padding: 12, borderRadius: 12 }}>
          <div className="section-title" style={{ marginTop: 0 }}>مبلغ دریافت</div>
          <div className="field-row">
            <Field label="نوعیت نرخ"><select className="select" value={f.hawalaIsRate} onChange={(e) => set("hawalaIsRate", e.target.value)}>
              <option value="simple">ساده (هم‌ارز)</option><option value="exchange">تبادله‌ای</option>
            </select></Field>
            <Field label="ارز"><select className="select" value={f.hawalaIsRate === "simple" ? f.sendCurrency : f.recCurrency} disabled={f.hawalaIsRate === "simple"}
              onChange={(e) => set("recCurrency", e.target.value)}>
              {currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
            </select></Field>
          </div>
          {isExchange && (
            <div className="field-row" style={{ marginTop: 8 }}>
              <Field label="نرخ"><input className="input ltr" value={f.rate} onChange={(e) => set("rate", e.target.value)} /></Field>
              <Field label="مبلغ دریافت (محاسبه)"><input className="input ltr" readOnly value={computedRec || ""} style={{ background: "#fff" }} /></Field>
            </div>
          )}
        </div>
      </div>

      <div className="grid grid-3">
        <Field label="کمیشن" hint="به ارز ارسال"><input className="input ltr" inputMode="decimal" value={f.commission} onChange={(e) => set("commission", e.target.value)} placeholder="0" /></Field>
        <Field label="ولایت"><input className="input" value={f.province} onChange={(e) => set("province", e.target.value)} placeholder="مثلاً هرات" /></Field>
        <Field label="فارمول"><select className="select" value={f.formula} onChange={(e) => set("formula", e.target.value)}>
          <option value="multiply">ضرب (×)</option><option value="divide">تقسیم (÷)</option>
        </select></Field>
      </div>
      <Field label="شرح" style={{ marginTop: 12 }}><textarea className="input" value={f.description} onChange={(e) => set("description", e.target.value)} /></Field>
    </Modal>
  );
}
