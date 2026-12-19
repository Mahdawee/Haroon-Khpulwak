import { useEffect, useState } from "react";
import { useSearchParams } from "react-router-dom";
import { ArrowLeftRight, Check, Plus, Trash2, X } from "lucide-react";
import { useApp, loadCustomersForPicker } from "../state/app";
import { useAsync, useDebounced } from "../lib/hooks";
import { all, scalar } from "../db/database";
import { createTransactions, deleteByUid, nextNumber, setTransactionStatus } from "../db/accounting";
import {
  Confirm, CustomerPicker, DateText, Empty, ErrorBox, Field, Loading, Modal, PageHead,
  Pagination, SearchInput, useToast,
} from "../components/ui";
import { fmt, num } from "../lib/format";
import { todaySql } from "../db/util";

export default function Transactions() {
  const { currencies, revision, refresh, company } = useApp();
  const toast = useToast();
  const [params, setParams] = useSearchParams();
  const [q, setQ] = useState("");
  const dq = useDebounced(q);
  const [status, setStatus] = useState("");
  const [page, setPage] = useState(1);
  const [open, setOpen] = useState(params.get("new") === "1");
  const [deleting, setDeleting] = useState<any>(null);
  const [customers, setCustomers] = useState<any[]>([]);

  useEffect(() => { loadCustomersForPicker().then(setCustomers); }, [revision]);
  const { data, loading, error, reload } = useAsync(async () => {
    const where = ["1=1"];
    const p: any[] = [];
    if (dq) { where.push("(t.transaction_from_account_name LIKE ? OR t.transaction_to_account_name LIKE ? OR t.description LIKE ? OR t.transaction_num LIKE ?)"); const l = `%${dq}%`; p.push(l, l, l, l); }
    if (status) { where.push("t.status=?"); p.push(status); }
    const w = where.join(" AND ");
    const n = Number(await scalar<number>(`SELECT COUNT(*) FROM transactions t WHERE ${w}`, p) ?? 0);
    const rows = await all<any>(
      `SELECT t.*, c.name AS ccy FROM transactions t LEFT JOIN currencies c ON c.uid=t.transaction_currency
       WHERE ${w} ORDER BY t.transaction_date DESC, t.id DESC LIMIT 25 OFFSET ?`, [...p, (page - 1) * 25]);
    return { rows, total: n, pages: Math.max(1, Math.ceil(n / 25)) };
  }, [dq, status, page, revision]);

  useEffect(() => {
    if (params.get("new") === "1") { setOpen(true); params.delete("new"); setParams(params, { replace: true }); }
  }, []);

  async function remove() {
    if (!deleting) return;
    try { await deleteByUid("Transaction", deleting.uid); toast.push("انتقال حذف شد"); setDeleting(null); reload(); refresh(); }
    catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }
  async function changeStatus(row: any, st: string) {
    try { await setTransactionStatus(row.uid, st); toast.push("وضعیت به‌روز شد"); reload(); refresh(); }
    catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  return (
    <>
      <PageHead title="لیست انتقالات" desc="انتقال وجه بین حساب‌ها با ثبت کمیشن"
        actions={<button className="btn btn-primary" onClick={() => setOpen(true)}><Plus size={16} /> انتقال جدید</button>} />
      <div className="card">
        <div className="toolbar">
          <SearchInput value={q} onChange={(v) => { setQ(v); setPage(1); }} placeholder="حساب مبدأ، مقصد یا شرح…" style={{ flex: 1, minWidth: 200 }} />
          <select className="select" value={status} onChange={(e) => { setStatus(e.target.value); setPage(1); }} style={{ width: 130 }}>
            <option value="">همه وضعیت‌ها</option>
            <option value="pending">در انتظار</option>
            <option value="approved">تأییدشده</option>
            <option value="done">اجراشده</option>
          </select>
        </div>
        {error && <ErrorBox error={error} onRetry={reload} />}
        {loading && !data ? <Loading /> : data ? (
          <>
            <div className="table-wrap">
              {data.rows.length ? (
                <table className="tbl">
                  <thead>
                    <tr>
                      <th style={{ width: 44 }}>شماره</th>
                      <th>تاریخ</th>
                      <th>نمبر انتقال</th>
                      <th>حساب بنام</th>
                      <th>حساب جمع</th>
                      <th className="ltr">مبلغ بنام</th>
                      <th className="ltr">مبلغ جمع</th>
                      <th>تفصیل</th>
                      <th>وضعیت</th>
                      <th>ثبت‌کننده</th>
                      <th style={{ width: 58 }}>عملیات</th>
                    </tr>
                  </thead>
                  <tbody>
                    {data.rows.map((t, i) => (
                      <tr key={t.uid}>
                        <td>{(page - 1) * 25 + i + 1}</td>
                        <td><DateText value={t.transaction_date} /></td>
                        <td><span className="chip gray" dir="ltr">{t.transaction_num || "—"}</span></td>
                        <td style={{ fontSize: 10.5 }}>{t.transaction_debit_account_name || t.transaction_from_account_name || "—"}</td>
                        <td style={{ fontSize: 10.5 }}>{t.transaction_credit_account_name || t.transaction_to_account_name || "—"}</td>
                        <td className="ltr money" style={{ color: "#f64e60" }}>
                          {fmt(t.transaction_debit_amount || t.transaction_amount)} <span style={{ fontSize: 9, color: "var(--muted-2)" }}>{t.transaction_debit_currency_name || t.ccy}</span>
                        </td>
                        <td className="ltr money" style={{ color: "#0e9f98" }}>
                          {fmt(t.transaction_credit_amount || t.transaction_amount)} <span style={{ fontSize: 9, color: "var(--muted-2)" }}>{t.transaction_credit_currency_name || t.ccy}</span>
                        </td>
                        <td style={{ maxWidth: 210, fontSize: 10.5, color: "var(--muted)", overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }} title={t.description || ""}>{t.description || "—"}</td>
                        <td>
                          {t.status === "approved" ? <span className="chip green">تأییدشده</span>
                            : t.status === "done" ? <span className="chip blue">اجراشده</span>
                              : t.status === "cancelled" ? <span className="chip red">لغو</span>
                                : <span className="chip amber">در انتظار</span>}
                        </td>
                        <td style={{ fontSize: 10.5, color: "var(--muted)" }}>{t.user_name || "—"}</td>
                        <td>
                          <div className="tbl-act">
                            {t.status === "pending" && <button className="act" title="تأیید" onClick={() => changeStatus(t, "approved")}><Check /></button>}
                            <button className="act danger" title="حذف" onClick={() => setDeleting(t)}><Trash2 /></button>
                          </div>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              ) : <Empty title="انتقالی ثبت نشده" desc="اولین انتقال را ثبت کنید" />}
            </div>
            <Pagination page={page} pages={data.pages} total={data.total} onPage={setPage} label="انتقال" />
          </>
        ) : null}
      </div>

      <TxModal open={open} onClose={() => setOpen(false)} currencies={currencies} customers={customers}
        onSaved={() => { reload(); refresh(); }} />
      <Confirm open={!!deleting} onClose={() => setDeleting(null)} onConfirm={remove}
        text="این انتقال و قیدهای حساب مرتبط حذف شوند؟" />
    </>
  );
}

function TxModal({ open, onClose, currencies, customers, onSaved }: {
  open: boolean; onClose: () => void; currencies: any[]; customers: any[]; onSaved: () => void;
}) {
  const toast = useToast();
  const [busy, setBusy] = useState(false);
  const [f, setF] = useState<any>({
    date: todaySql(), num: "", currency: currencies[0]?.uid || "", amount: "", fromAccount: "", toAccount: "",
    fromCommission: "", toCommission: "", description: "", status: "pending",
  });
  const set = (k: string, v: any) => setF((x: any) => ({ ...x, [k]: v }));
  useEffect(() => {
    if (open) {
      nextNumber("transactions", "transaction_num").then((n) => setF((x: any) => ({ ...x, num: n })));
      setF((x: any) => ({ ...x, date: todaySql(), amount: "", fromAccount: "", toAccount: "", fromCommission: "", toCommission: "", description: "" }));
    }
  }, [open]);

  async function submit() {
    setBusy(true);
    try {
      const n = await createTransactions([{
        date: f.date, num: f.num, currency: f.currency, amount: num(f.amount),
        fromAccount: f.fromAccount, toAccount: f.toAccount,
        fromCommission: num(f.fromCommission), toCommission: num(f.toCommission),
        description: f.description, status: f.status,
      }]);
      toast.push(`${n} انتقال ثبت شد`);
      onSaved(); onClose();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); } finally { setBusy(false); }
  }

  return (
    <Modal open={open} onClose={onClose} size="lg" title="ثبت انتقال" sub="انتقال وجه بین دو حساب"
      footer={<><button className="btn btn-primary" disabled={busy} onClick={submit}>{busy ? <span className="spinner light" /> : <ArrowLeftRight size={15} />} ثبت انتقال</button><button className="btn" onClick={onClose}>انصراف</button></>}>
      <div className="grid grid-3" style={{ marginBottom: 12 }}>
        <Field label="تاریخ"><input className="input" type="date" value={f.date} onChange={(e) => set("date", e.target.value)} /></Field>
        <Field label="نمبر"><input className="input ltr" value={f.num} onChange={(e) => set("num", e.target.value)} /></Field>
        <Field label="وضعیت"><select className="select" value={f.status} onChange={(e) => set("status", e.target.value)}>
          <option value="pending">در انتظار</option><option value="approved">تأییدشده</option><option value="done">اجراشده</option>
        </select></Field>
      </div>
      <div className="grid grid-2" style={{ marginBottom: 12 }}>
        <Field label="از حساب" req><CustomerPicker customers={customers} value={f.fromAccount} onChange={(v) => set("fromAccount", v)} allowEmpty={false} /></Field>
        <Field label="به حساب" req><CustomerPicker customers={customers} value={f.toAccount} onChange={(v) => set("toAccount", v)} allowEmpty={false} /></Field>
      </div>
      <div className="grid grid-3" style={{ marginBottom: 12 }}>
        <Field label="ارز"><select className="select" value={f.currency} onChange={(e) => set("currency", e.target.value)}>
          {currencies.map((c: any) => <option key={c.uid} value={c.uid}>{c.name}</option>)}
        </select></Field>
        <Field label="مبلغ" req><input className="input ltr" value={f.amount} onChange={(e) => set("amount", e.target.value)} placeholder="0" /></Field>
        <Field label="شرح"><input className="input" value={f.description} onChange={(e) => set("description", e.target.value)} /></Field>
      </div>
      <div className="grid grid-2">
        <Field label="کمیشن حساب مبدأ"><input className="input ltr" value={f.fromCommission} onChange={(e) => set("fromCommission", e.target.value)} placeholder="0" /></Field>
        <Field label="کمیشن حساب مقصد"><input className="input ltr" value={f.toCommission} onChange={(e) => set("toCommission", e.target.value)} placeholder="0" /></Field>
      </div>
      <div className="notice info" style={{ marginTop: 12 }}><div>کمیشن‌ها به حساب شرکت منتقل می‌شوند و در گزارش کمیشن قابل مشاهده‌اند.</div></div>
    </Modal>
  );
}
