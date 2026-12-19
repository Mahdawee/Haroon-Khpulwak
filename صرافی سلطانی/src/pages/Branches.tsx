import { useEffect, useState } from "react";
import { Building2, Pencil, Plus } from "lucide-react";
import { useApp } from "../state/app";
import { useAsync } from "../lib/hooks";
import { all, run } from "../db/database";
import { insertRow, nowSql, uid, updateRow } from "../db/util";
import { DateText, Empty, Field, Modal, PageHead, useToast } from "../components/ui";
import { fmt } from "../lib/format";

export default function Branches() {
  const { revision, refresh } = useApp();
  const toast = useToast();
  const [open, setOpen] = useState(false);
  const [editing, setEditing] = useState<any>(null);
  const { data, reload } = useAsync(() => all<any>(`SELECT * FROM branches ORDER BY central DESC, id`), [revision]);

  const [f, setF] = useState<any>({ name: "", address: "", phone_1: "", phone_2: "", central: "no" });
  const set = (k: string, v: any) => setF((x: any) => ({ ...x, [k]: v }));

  useEffect(() => {
    if (!open) return;
    if (editing) setF({ ...editing });
    else setF({ name: "", address: "", phone_1: "", phone_2: "", central: "no" });
  }, [open, editing]);

  async function submit() {
    if (!f.name?.trim()) { toast.push("نام شعبه ضروری است", "error"); return; }
    try {
      if (editing) {
        await updateRow("branches", editing.id, { name: f.name, address: f.address, phone_1: f.phone_1, phone_2: f.phone_2, central: f.central });
      } else {
        if (f.central === "yes") await run(`UPDATE branches SET central='no'`);
        await insertRow("branches", {
          uid: uid("BCH"), name: f.name, address: f.address, phone_1: f.phone_1, phone_2: f.phone_2,
          central: f.central, created_at: nowSql(), import_query: "no",
        });
      }
      toast.push("شعبه ذخیره شد"); setOpen(false); setEditing(null); reload(); refresh();
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  return (
    <>
      <PageHead title="شعبات" desc="مدیریت شعبات و حساب‌های شرکت"
        actions={<button className="btn btn-primary" onClick={() => { setEditing(null); setOpen(true); }}><Plus size={16} /> شعبهٔ جدید</button>} />
      <div className="grid grid-3">
        {(data || []).map((b) => (
          <div className="card" key={b.uid}>
            <div className="card-body">
              <div style={{ display: "flex", gap: 10, alignItems: "center", marginBottom: 12 }}>
                <span style={{ width: 40, height: 40, borderRadius: 11, background: "var(--gold-soft)", color: "#7c5f21", display: "grid", placeItems: "center" }}><Building2 size={19} /></span>
                <div>
                  <div style={{ fontWeight: 900, fontSize: 13.5 }}>{b.name}</div>
                  <div style={{ fontSize: 10, color: "var(--muted-2)" }}>{b.central === "yes" ? "شعبهٔ مرکزی" : "شعبه"}</div>
                </div>
                <button className="icon-x" style={{ marginRight: "auto" }} onClick={() => { setEditing(b); setOpen(true); }}><Pencil size={14} /></button>
              </div>
              <div className="kv">
                <dt>آدرس</dt><dd style={{ fontWeight: 400 }}>{b.address || "—"}</dd>
                <dt>تلیفون</dt><dd dir="ltr" style={{ fontWeight: 400 }}>{b.phone_1 || "—"} {b.phone_2 ? ` / ${b.phone_2}` : ""}</dd>
                <dt>تاریخ ایجاد</dt><dd><DateText value={b.created_at} long /></dd>
              </div>
            </div>
          </div>
        ))}
        {!data?.length && <Empty title="شعبه‌ای ایجاد نشده" />}
      </div>

      <Modal open={open} onClose={() => { setOpen(false); setEditing(null); }} title={editing ? "ویرایش شعبه" : "شعبهٔ جدید"}
        footer={<><button className="btn btn-primary" onClick={submit}>{editing ? "ذخیره" : "ایجاد شعبه"}</button><button className="btn" onClick={() => { setOpen(false); setEditing(null); }}>انصراف</button></>}>
        <Field label="نام شعبه" req style={{ marginBottom: 12 }}><input className="input" value={f.name || ""} onChange={(e) => set("name", e.target.value)} /></Field>
        <Field label="آدرس" style={{ marginBottom: 12 }}><textarea className="input" value={f.address || ""} onChange={(e) => set("address", e.target.value)} /></Field>
        <div className="grid grid-3">
          <Field label="تلیفون ۱"><input className="input ltr" value={f.phone_1 || ""} onChange={(e) => set("phone_1", e.target.value)} /></Field>
          <Field label="تلیفون ۲"><input className="input ltr" value={f.phone_2 || ""} onChange={(e) => set("phone_2", e.target.value)} /></Field>
          <Field label="مرکزی"><select className="select" value={f.central || "no"} onChange={(e) => set("central", e.target.value)}><option value="no">خیر</option><option value="yes">بلی</option></select></Field>
        </div>
      </Modal>
    </>
  );
}
