import { useEffect, useState } from "react";
import { useNavigate, useSearchParams } from "react-router-dom";
import { Ban, Plus, Search, UserPlus, Users, X } from "lucide-react";
import { useApp } from "../state/app";
import { useAsync, useDebounced } from "../lib/hooks";
import { customerList } from "../db/queries";
import { insertRow, nowSql, uid } from "../db/util";
import { getCompany } from "../db/accounting";
import {
  Empty, ErrorBox, Field, Loading, Modal, PageHead, Pagination, SearchInput, useToast, UserCell,
} from "../components/ui";
import { fmt, num } from "../lib/format";

const TYPES = [
  { value: "general", label: "مشتری عادی" },
  { value: "bank", label: "بانک" },
  { value: "sarafi", label: "صرافی" },
  { value: "rep", label: "نمایندگی حواله‌جات" },
  { value: "employee", label: "کارمند" },
  { value: "expense", label: "حساب مصرف" },
];

const TYPE_LABEL: Record<string, string> = Object.fromEntries(TYPES.map((t) => [t.value, t.label]));

export default function Customers() {
  const { revision, refresh, company } = useApp();
  const toast = useToast();
  const navigate = useNavigate();
  const [params] = useSearchParams();
  const [q, setQ] = useState(params.get("q") || "");
  const dq = useDebounced(q);
  const [type, setType] = useState("");
  const [page, setPage] = useState(1);
  const [open, setOpen] = useState(params.get("new") === "1");

  useEffect(() => { if (params.get("q")) { setQ(params.get("q")!); setPage(1); } }, [params]);
  useEffect(() => { if (params.get("new") === "1") setOpen(true); }, [params]);

  const { data, loading, error, reload } = useAsync(
    () => customerList({ q: dq, type, page, pageSize: 25 }),
    [dq, type, page, revision]
  );

  return (
    <>
      <PageHead title="مشتریان" desc="مدیریت حساب‌ها، اطلاعات هویتی و مانده‌ها"
        actions={<button className="btn btn-primary" onClick={() => setOpen(true)}><UserPlus size={16} /> مشتری جدید</button>} />
      <div className="card">
        <div className="toolbar">
          <SearchInput value={q} onChange={(v) => { setQ(v); setPage(1); }} placeholder="نام، شماره حساب، تلیفون یا کد مشتری…" style={{ flex: 1, minWidth: 220 }} />
          <select className="select" value={type} onChange={(e) => { setType(e.target.value); setPage(1); }} style={{ width: 170 }}>
            <option value="">همه انواع حساب</option>
            {TYPES.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
          </select>
          {(q || type) && <button className="btn btn-sm btn-ghost" onClick={() => { setQ(""); setType(""); setPage(1); }}><X size={13} /> پاک کردن</button>}
          <div style={{ marginRight: "auto", fontSize: 10.5, color: "var(--muted-2)" }}>مانده‌ها به دالر معادل‌سازی شده‌اند</div>
        </div>
        {error && <ErrorBox error={error} onRetry={reload} />}
        {loading && !data ? <Loading /> : data ? (
          <>
            <div className="table-wrap">
              {data.rows.length ? (
                <table className="tbl">
                  <thead>
                    <tr><th>مشتری</th><th>شماره حساب</th><th>تلیفون</th><th>نوعیت</th><th className="ltr">مانده (USD)</th><th>وضعیت</th><th style={{ width: 80 }}>عملیات</th></tr>
                  </thead>
                  <tbody>
                    {data.rows.map((c) => {
                      const pos = c.balance_usd > 0.5, neg = c.balance_usd < -0.5;
                      return (
                        <tr key={c.uid} style={{ cursor: "pointer" }} onClick={() => navigate(`/customers/${c.uid}`)}>
                          <td>
                            <UserCell name={c.name_full || "(بی‌نام)"} sub={c.address || c.business_name || "—"} />
                          </td>
                          <td><span className="chip gray" dir="ltr">{c.account ?? "—"}</span></td>
                          <td dir="ltr" style={{ fontSize: 11 }}>{c.phone || "—"}</td>
                          <td>
                            <span className="chip blue">
                              {c.built_in === "yes" ? "سیستمی" : TYPE_LABEL[c.type] || c.type || "مشتری"}
                            </span>
                          </td>
                          <td className="ltr money" style={{ color: pos ? "#a4401f" : neg ? "var(--green)" : "var(--muted)" }}>
                            {pos ? "+" : neg ? "−" : ""}${fmt(Math.abs(c.balance_usd))}
                          </td>
                          <td>
                            {c.is_temporary === "yes" ? <span className="chip amber">موقت</span>
                              : c.status === "inactive" ? <span className="chip red">غیرفعال</span>
                                : <span className="chip green">فعال</span>}
                          </td>
                          <td>
                            <button className="btn btn-sm" onClick={(e) => { e.stopPropagation(); navigate(`/customers/${c.uid}`); }}>استیتمنت</button>
                          </td>
                        </tr>
                      );
                    })}
                  </tbody>
                </table>
              ) : <Empty title="مشتری پیدا نشد" desc="جستجو را تغییر دهید یا مشتری جدید بسازید" />}
            </div>
            <Pagination page={page} pages={data.pages} total={data.total} onPage={setPage} label="مشتری" />
          </>
        ) : null}
      </div>

      <CustomerModal open={open} onClose={() => setOpen(false)} onSaved={() => { reload(); refresh(); }} branchId={company.branchId} />
    </>
  );
}

export function CustomerModal({ open, onClose, onSaved, branchId, initial }: {
  open: boolean; onClose: () => void; onSaved: () => void; branchId?: string; initial?: any;
}) {
  const toast = useToast();
  const [busy, setBusy] = useState(false);
  const [f, setF] = useState<any>({
    firstname: "", lastname: "", phone: "", whatsapp: "", email: "", address: "", account: "",
    type: "general", type_h_k: "h", tazkira: "", father_name: "", job: "", source_of_income: "",
    monthly_income: "", goal_of_account: "", danger_grade: "low", is_temporary: "no",
    statement_access: "no", notes: "",
  });
  const set = (k: string, v: any) => setF((x: any) => ({ ...x, [k]: v }));

  useEffect(() => {
    if (!open) return;
    if (initial) {
      setF({ ...f, ...initial });
    } else {
      setF({
        firstname: "", lastname: "", phone: "", whatsapp: "", email: "", address: "", account: "",
        type: "general", type_h_k: "h", tazkira: "", father_name: "", job: "", source_of_income: "",
        monthly_income: "", goal_of_account: "", danger_grade: "low", is_temporary: "no",
        statement_access: "no", notes: "",
      });
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [open]);

  async function submit() {
    if (!f.firstname.trim() && !f.lastname.trim()) { toast.push("نام مشتری را وارد کنید", "error"); return; }
    setBusy(true);
    try {
      const name = `${f.firstname} ${f.lastname}`.trim();
      const cu = uid("CUS");
      const c = await getCompany();
      await insertRow("customers", {
        uid: cu,
        branch_id: branchId || c.branchId || null,
        firstname: f.firstname, lastname: f.lastname,
        phone: f.phone, whatsapp: f.whatsapp, email: f.email, address: f.address,
        account: num(f.account) || null,
        type: f.type, type_h_k: f.type_h_k,
        tazkira: f.tazkira, father_name: f.father_name, job: f.job,
        source_of_income: f.source_of_income, monthly_income: f.monthly_income,
        goal_of_account: f.goal_of_account, danger_grade: f.danger_grade,
        is_temporary: f.is_temporary, statement_access: f.statement_access,
        is_customer: "yes", built_in: "no", is_safe_equalance: "no",
        status: "active", created_at: nowSql(), import_query: "no",
      });
      toast.push(`مشتری «${name}» ساخته شد`);
      onSaved(); onClose();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); } finally { setBusy(false); }
  }

  return (
    <Modal open={open} onClose={onClose} size="lg" title={initial ? "ویرایش مشتری" : "ثبت مشتری جدید"} sub="اطلاعات هویتی و KYC"
      footer={<><button className="btn btn-primary" disabled={busy} onClick={submit}>{busy ? <span className="spinner light" /> : <Plus size={15} />} ذخیرهٔ مشتری</button><button className="btn" onClick={onClose}>انصراف</button></>}>
      <div className="section-title">اطلاعات اصلی</div>
      <div className="grid grid-2" style={{ marginBottom: 12 }}>
        <Field label="نام" req><input className="input" value={f.firstname} onChange={(e) => set("firstname", e.target.value)} /></Field>
        <Field label="تخلص / نام شرکت"><input className="input" value={f.lastname} onChange={(e) => set("lastname", e.target.value)} /></Field>
      </div>
      <div className="grid grid-3" style={{ marginBottom: 12 }}>
        <Field label="شماره حساب"><input className="input ltr" value={f.account} onChange={(e) => set("account", e.target.value)} /></Field>
        <Field label="تلیفون"><input className="input ltr" value={f.phone} onChange={(e) => set("phone", e.target.value)} placeholder="07xxxxxxxx" /></Field>
        <Field label="واتس‌اپ"><input className="input ltr" value={f.whatsapp} onChange={(e) => set("whatsapp", e.target.value)} /></Field>
      </div>
      <div className="grid grid-3" style={{ marginBottom: 12 }}>
        <Field label="نوعیت حساب"><select className="select" value={f.type} onChange={(e) => set("type", e.target.value)}>
          {TYPES.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
        </select></Field>
        <Field label="حقیقی / حقوقی"><select className="select" value={f.type_h_k} onChange={(e) => set("type_h_k", e.target.value)}>
          <option value="h">حقیقی</option><option value="k">حقوقی</option>
        </select></Field>
        <Field label="درجهٔ خطر"><select className="select" value={f.danger_grade} onChange={(e) => set("danger_grade", e.target.value)}>
          <option value="low">کم</option><option value="medium">متوسط</option><option value="high">بلند</option>
        </select></Field>
      </div>
      <Field label="آدرس" style={{ marginBottom: 12 }}><input className="input" value={f.address} onChange={(e) => set("address", e.target.value)} /></Field>
      <Field label="ایمیل" style={{ marginBottom: 16 }}><input className="input ltr" value={f.email} onChange={(e) => set("email", e.target.value)} /></Field>

      <div className="section-title">اطلاعات هویتی (KYC)</div>
      <div className="grid grid-3" style={{ marginBottom: 12 }}>
        <Field label="نمبر تذکره"><input className="input ltr" value={f.tazkira} onChange={(e) => set("tazkira", e.target.value)} /></Field>
        <Field label="نام پدر"><input className="input" value={f.father_name} onChange={(e) => set("father_name", e.target.value)} /></Field>
        <Field label="وظیفه"><input className="input" value={f.job} onChange={(e) => set("job", e.target.value)} /></Field>
      </div>
      <div className="grid grid-3" style={{ marginBottom: 12 }}>
        <Field label="منبع عاید"><input className="input" value={f.source_of_income} onChange={(e) => set("source_of_income", e.target.value)} placeholder="تجارت / معاش / زراعت" /></Field>
        <Field label="عاید ماهانه"><input className="input ltr" value={f.monthly_income} onChange={(e) => set("monthly_income", e.target.value)} /></Field>
        <Field label="هدف از حساب"><input className="input" value={f.goal_of_account} onChange={(e) => set("goal_of_account", e.target.value)} /></Field>
      </div>
      <div className="grid grid-2">
        <Field label="نوعیت مشتری"><select className="select" value={f.is_temporary} onChange={(e) => set("is_temporary", e.target.value)}>
          <option value="no">دائمی</option><option value="yes">موقت</option>
        </select></Field>
        <Field label="دسترسی به استیتمنت آنلاین"><select className="select" value={f.statement_access} onChange={(e) => set("statement_access", e.target.value)}>
          <option value="no">بدون دسترسی</option><option value="yes">فعال</option>
        </select></Field>
      </div>
    </Modal>
  );
}
