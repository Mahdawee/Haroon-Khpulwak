import { useState } from "react";
import { Clock3 } from "lucide-react";
import { useApp } from "../state/app";
import { useAsync, useDebounced } from "../lib/hooks";
import { all, scalar } from "../db/database";
import { DateText, Empty, Loading, PageHead, Pagination, SearchInput } from "../components/ui";

export default function Activity() {
  const { revision } = useApp();
  const [q, setQ] = useState("");
  const dq = useDebounced(q);
  const [module, setModule] = useState("");
  const [page, setPage] = useState(1);
  const { data, loading } = useAsync(async () => {
    const where = ["1=1"]; const p: any[] = [];
    if (dq) { where.push("(details LIKE ? OR user_name LIKE ? OR activity LIKE ?)"); const l = `%${dq}%`; p.push(l, l, l); }
    if (module) { where.push("module=?"); p.push(module); }
    const w = where.join(" AND ");
    const n = Number(await scalar<number>(`SELECT COUNT(*) FROM activity_alerts WHERE ${w}`, p) ?? 0);
    const rows = await all<any>(`SELECT * FROM activity_alerts WHERE ${w} ORDER BY id DESC LIMIT 40 OFFSET ?`, [...p, (page - 1) * 40]);
    const modules = await all<any>(`SELECT module, COUNT(*) n FROM activity_alerts GROUP BY module ORDER BY n DESC`);
    return { rows, total: n, pages: Math.max(1, Math.ceil(n / 40)), modules };
  }, [dq, module, page, revision]);

  return (
    <>
      <PageHead title="فعالیت‌های سیستم" desc="گزارش کامل عملیات کاربران و تغییرات" />
      <div className="card">
        <div className="toolbar">
          <SearchInput value={q} onChange={(v) => { setQ(v); setPage(1); }} placeholder="جستجو در شرح، کاربر یا عملیات…" style={{ flex: 1, minWidth: 220 }} />
          <select className="select" value={module} onChange={(e) => { setModule(e.target.value); setPage(1); }} style={{ width: 160 }}>
            <option value="">همه ماژول‌ها</option>
            {(data?.modules || []).map((m) => <option key={m.module} value={m.module}>{m.module}</option>)}
          </select>
        </div>
        {loading ? <Loading /> : (
          <div className="table-wrap">
            {data?.rows.length ? (
              <table className="tbl">
                <thead><tr><th>زمان</th><th>ماژول</th><th>عملیات</th><th>شرح</th><th>کاربر</th></tr></thead>
                <tbody>
                  {data.rows.map((a) => (
                    <tr key={a.id}>
                      <td><DateText value={a.activity_time} withTime /></td>
                      <td><span className="chip gray">{a.module || "—"}</span></td>
                      <td><span className="chip blue">{a.activity || "—"}</span></td>
                      <td style={{ fontSize: 11, maxWidth: 420 }}>{a.details || "—"}</td>
                      <td style={{ fontSize: 11 }}>{a.user_name || "سیستم"}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            ) : <Empty title="فعالیتی ثبت نشده" />}
          </div>
        )}
        {data && data.total > 0 && <Pagination page={page} pages={data.pages} total={data.total} onPage={setPage} label="فعالیت" />}
      </div>
    </>
  );
}
