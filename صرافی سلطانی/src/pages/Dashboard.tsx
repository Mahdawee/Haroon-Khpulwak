import { useMemo } from "react";
import { useNavigate } from "react-router-dom";
import {
  ArrowDownToLine, ArrowLeftRight, ArrowUpFromLine, BadgeDollarSign, BookOpen,
  ChevronLeft, CircleDot, Clock3, CreditCard, Landmark, Plus, ReceiptText, TrendingUp,
  Users, Wallet, ArrowRight, Sparkles, ShieldCheck,
} from "lucide-react";
import { useApp } from "../state/app";
import { useAsync } from "../lib/hooks";
import { dashboardData } from "../db/queries";
import { Empty, ErrorBox, Loading, Money, PageHead, UserCell, DateText } from "../components/ui";
import { initials, colorFor, fmt, compact, faDigits } from "../lib/format";
import { toJalaliLong } from "../lib/jalali";

function Donut({ items, size = 130 }: { items: { label: string; value: number; color: string }[]; size?: number }) {
  const total = items.reduce((s, i) => s + i.value, 0) || 1;
  let acc = 0;
  const stops = items.map((i) => {
    const start = (acc / total) * 100;
    acc += i.value;
    const end = (acc / total) * 100;
    return `${i.color} ${start}% ${end}%`;
  }).join(", ");
  return (
    <div style={{ position: "relative", width: size, height: size, flex: "0 0 auto" }}>
      <div style={{ width: "100%", height: "100%", borderRadius: "50%", background: `conic-gradient(${stops})` }} />
      <div style={{
        position: "absolute", inset: 15, background: "var(--card)", borderRadius: "50%",
        display: "grid", placeItems: "center", textAlign: "center", boxShadow: "inset 0 0 0 1px var(--line-2)",
      }}>
        <div>
          <div style={{ fontSize: 9.5, color: "var(--muted-2)" }}>ارزش کل</div>
          <div style={{ fontSize: 13, fontWeight: 900 }} dir="ltr">{compact(total)}</div>
          <div style={{ fontSize: 9, color: "var(--muted-2)" }}>USD</div>
        </div>
      </div>
    </div>
  );
}

export default function Dashboard() {
  const { user, revision, currencies } = useApp();
  const navigate = useNavigate();
  const { data, loading, error, reload } = useAsync(() => dashboardData(), [revision]);

  const totalVolume = data?.volume ?? 0;
  const maxMonth = Math.max(1, ...(data?.months.map((m) => m.count) ?? [1]));

  const ccyName = useMemo(() => {
    const m = new Map<string, string>();
    (data?.rates ?? []).forEach((r: any) => m.set(r.uid, r.name));
    currencies.forEach((c) => m.set(c.uid, c.name));
    return m;
  }, [data, currencies]);

  const greeting = (() => {
    const h = new Date().getHours();
    if (h < 5) return "شب بخیر";
    if (h < 12) return "صبح بخیر";
    if (h < 17) return "روز بخیر";
    return "عصر بخیر";
  })();

  return (
    <>
      <PageHead
        title={`${greeting}، ${user?.name || ""}`}
        desc={`${toJalaliLong(new Date())} — نمای کامل صرافی شما`}
        actions={
          <>
            <button className="btn" onClick={() => navigate("/received")}><ArrowDownToLine size={16} /> حوالهٔ دریافتی</button>
            <button className="btn btn-primary" onClick={() => navigate("/journal?new=1")}><Plus size={16} /> ثبت ژورنال</button>
          </>
        }
      />

      {error && <ErrorBox error={error} onRetry={reload} />}
      {loading && !data && <Loading text="در حال محاسبهٔ آمار…" />}

      {data && (
        <>
          <div className="grid grid-4" style={{ marginBottom: 16 }}>
            <div className="stat hero">
              <div className="icon"><TrendingUp /></div>
              <div className="label">ارزش کل حساب‌ها <span style={{ opacity: .6, fontSize: 9 }}>· معادل دالر</span></div>
              <div className="value" dir="ltr">${fmt(totalVolume)}</div>
              <div className="foot"><ShieldCheck size={12} /> {faDigits(data.customerCount)} حساب فعال</div>
            </div>
            <div className="stat">
              <div className="icon" style={{ background: "var(--green-soft)", color: "var(--green)" }}><ArrowUpFromLine /></div>
              <div className="label">طلب از مشتریان</div>
              <div className="value" dir="ltr">${fmt(data.recv)}</div>
              <div className="foot"><span className="chip green">بنام</span> قابل وصول</div>
            </div>
            <div className="stat">
              <div className="icon" style={{ background: "var(--red-soft)", color: "var(--red)" }}><ArrowDownToLine /></div>
              <div className="label">قابل پرداخت به مشتریان</div>
              <div className="value" dir="ltr">${fmt(data.pay)}</div>
              <div className="foot"><span className="chip amber">جمع</span> تعهد صرافی</div>
            </div>
            <div className="stat">
              <div className="icon" style={{ background: "var(--blue-soft)", color: "var(--blue)" }}><BadgeDollarSign /></div>
              <div className="label">حواله‌های نااجرا</div>
              <div className="value">{faDigits(data.pendingRec)} <small>حواله</small></div>
              <div className="foot"><span style={{ color: "var(--amber)" }}>{faDigits(data.pendingTx)} انتقال</span> و {faDigits(data.pendingCheque)} چک در انتظار</div>
            </div>
          </div>

          <div className="grid grid-dash" style={{ marginBottom: 16 }}>
            <div className="grid" style={{ gap: 16 }}>
              <div className="card">
                <div className="card-head">
                  <div>
                    <h3>فعالیت شش ماه اخیر</h3>
                    <div className="sub">تعداد اسناد ثبت‌شده در ژورنال</div>
                  </div>
                  <div className="spacer" />
                  <span className="chip gold"><Sparkles size={11} /> {faDigits(data.monthJournals)} سند در ماه جاری</span>
                </div>
                <div className="card-body">
                  <div className="bars">
                    {data.months.map((m, i) => (
                      <div className="bar" key={m.key}>
                        <div style={{ fontSize: 9, color: "var(--muted-2)", fontWeight: 700 }}>{faDigits(m.count)}</div>
                        <i className={i === data.months.length - 1 ? "b" : ""} style={{ height: `${Math.max(4, (m.count / maxMonth) * 100)}%` }} />
                        <span>{m.label}</span>
                      </div>
                    ))}
                  </div>
                  <div style={{ display: "flex", gap: 16, marginTop: 12, borderTop: "1px dashed var(--line)", paddingTop: 12, flexWrap: "wrap" }}>
                    <div style={{ fontSize: 11 }}><b>{faDigits(data.journalCount)}</b> <span style={{ color: "var(--muted-2)" }}>ژورنال</span></div>
                    <div style={{ fontSize: 11 }}><b>{faDigits(data.sentCount)}</b> <span style={{ color: "var(--muted-2)" }}>ارسالی</span></div>
                    <div style={{ fontSize: 11 }}><b>{faDigits(data.recCount)}</b> <span style={{ color: "var(--muted-2)" }}>دریافتی</span></div>
                    <div style={{ fontSize: 11 }}><b>{faDigits(data.exchangeCount)}</b> <span style={{ color: "var(--muted-2)" }}>تبادله</span></div>
                  </div>
                </div>
              </div>

              <div className="card">
                <div className="card-head">
                  <div>
                    <h3>آخرین اسناد ژورنال</h3>
                    <div className="sub">تازه‌ترین جمع و بنام‌ها</div>
                  </div>
                  <div className="spacer" />
                  <button className="btn btn-sm btn-ghost" onClick={() => navigate("/journal")}>همه <ChevronLeft size={14} /></button>
                </div>
                <div className="table-wrap">
                  {data.recentJournal.length ? (
                    <table className="tbl">
                      <thead>
                        <tr>
                          <th>حساب</th><th>شرح</th><th>نوع</th><th className="ltr">مبلغ</th><th>تاریخ</th>
                        </tr>
                      </thead>
                      <tbody>
                        {data.recentJournal.map((j: any) => {
                          const credit = j.transaction_type === "credit";
                          const cur = credit ? j.recieved_currency : j.paid_currency;
                          const amt = credit ? j.recieved_amount : j.paid_amount;
                          return (
                            <tr key={j.uid} style={{ cursor: "pointer" }} onClick={() => navigate("/journal")}>
                              <td>
                                <div className="cust-cell">
                                  <span className="avatar-sm" style={{ background: colorFor(j.account_name || "?") }}>{initials(j.account_name)}</span>
                                  <div><b>{j.account_name || "—"}</b><span>{j.journal_date}</span></div>
                                </div>
                              </td>
                              <td style={{ maxWidth: 260, color: "var(--muted)", fontSize: 11 }}>{j.description || "—"}</td>
                              <td><span className={`chip ${credit ? "green" : "red"}`}>{credit ? "جمع" : "بنام"}</span></td>
                              <td className="ltr money">{fmt(amt)} <span style={{ fontSize: 9.5, color: "var(--muted-2)" }}>{ccyName.get(cur) || ""}</span></td>
                              <td><DateText value={j.journal_date} /></td>
                            </tr>
                          );
                        })}
                      </tbody>
                    </table>
                  ) : <Empty title="هنوز سندی ثبت نشده" desc="از دکمهٔ ثبت ژورنال شروع کنید" />}
                </div>
              </div>
            </div>

            <div className="grid" style={{ gap: 16, alignContent: "start" }}>
              <div className="card">
                <div className="card-head"><h3>نرخ اسعار</h3><div className="spacer" /><button className="btn btn-sm btn-ghost" onClick={() => navigate("/currencies")}>مدیریت <ChevronLeft size={13} /></button></div>
                <div className="card-body" style={{ padding: 12 }}>
                  <div className="rate-strip">
                    {data.rates.filter((r: any) => r.is_high === "yes" || r.usd_rate > 0).slice(0, 6).map((r: any) => (
                      <div className="rate-pill" key={r.uid}>
                        <div className="ccy">{r.name?.slice(0, 3)}</div>
                        <div>
                          <b>{r.name}</b>
                          <span>{r.is_high === "yes" ? "بالاتر از دالر" : "در برابر دالر"}</span>
                        </div>
                        <div className="vv" dir="ltr">{fmt(r.usd_rate, 2)}</div>
                      </div>
                    ))}
                  </div>
                </div>
              </div>

              <div className="card">
                <div className="card-head"><h3>دسترسی سریع</h3><div className="spacer" /><Sparkles size={15} style={{ color: "var(--gold)" }} /></div>
                <div className="card-body">
                  <div className="quick-actions">
                    <button className="quick" onClick={() => navigate("/journal?new=1")}><ReceiptText /> ژورنال جدید</button>
                    <button className="quick" onClick={() => navigate("/sent?new=1")}><ArrowUpFromLine /> حوالهٔ ارسالی</button>
                    <button className="quick" onClick={() => navigate("/received?new=1")}><ArrowDownToLine /> حوالهٔ دریافتی</button>
                    <button className="quick" onClick={() => navigate("/exchange?new=1")}><ArrowLeftRight /> تبادله</button>
                    <button className="quick gold" onClick={() => navigate("/customers?new=1")}><Users /> مشتری جدید</button>
                    <button className="quick gold" onClick={() => navigate("/reports")}><Landmark /> ترازنامه</button>
                  </div>
                </div>
              </div>

              <div className="card">
                <div className="card-head"><h3>مشتریان برتر</h3><div className="spacer" /><Users size={14} style={{ color: "var(--muted-2)" }} /></div>
                <div className="card-body" style={{ paddingTop: 6, paddingBottom: 6 }}>
                  <div className="list-activity">
                    {data.top.map((c) => (
                      <div className="item" key={c.uid} style={{ cursor: "pointer" }} onClick={() => navigate(`/customers/${c.uid}`)}>
                        <span className="avatar-sm" style={{ background: colorFor(c.name) }}>{initials(c.name)}</span>
                        <div style={{ minWidth: 0 }}>
                          <b>{c.name}</b>
                          <span>{faDigits(c.n)} سند</span>
                        </div>
                        <div style={{ marginRight: "auto", textAlign: "left" }}>
                          <div style={{ fontSize: 11, fontWeight: 900, direction: "ltr", color: c.usd >= 0 ? "#8a3418" : "var(--green)" }}>
                            {c.usd >= 0 ? "+" : "−"}${fmt(Math.abs(c.usd))}
                          </div>
                          <span style={{ fontSize: 9, color: "var(--muted-2)" }}>{c.usd >= 0 ? "بنام" : "جمع"}</span>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div className="grid grid-2">
            <div className="card">
              <div className="card-head">
                <div><h3>توزیع ارزش حساب‌ها</h3><div className="sub">به تفکیک ارز (معادل دالر)</div></div>
              </div>
              <div className="card-body">
                {data.byCur.filter((c) => Math.abs(c.usd) > 0.5).length ? (
                  <div className="donut-wrap">
                    <Donut items={data.byCur.filter((c) => Math.abs(c.usd) > 0.5).slice(0, 6).map((c, i) => ({
                      label: c.name, value: Math.abs(c.usd), color: ["#0f766e", "#c8a45c", "#1d4ed8", "#b45309", "#6d28d9", "#be123c"][i % 6],
                    }))} />
                    <div className="donut-legend">
                      {data.byCur.filter((c) => Math.abs(c.usd) > 0.5).slice(0, 6).map((c, i) => (
                        <div className="item" key={c.uid}>
                          <i style={{ background: ["#0f766e", "#c8a45c", "#1d4ed8", "#b45309", "#6d28d9", "#be123c"][i % 6] }} />
                          {c.name}
                          <b dir="ltr">{c.net >= 0 ? "+" : "−"}{fmt(Math.abs(c.usd))} $</b>
                        </div>
                      ))}
                    </div>
                  </div>
                ) : <Empty title="حساب‌ها خالی هستند" />}
              </div>
            </div>

            <div className="card">
              <div className="card-head">
                <div><h3>آخرین فعالیت‌ها</h3><div className="sub">گزارش عملیات کاربران</div></div>
                <div className="spacer" />
                <button className="btn btn-sm btn-ghost" onClick={() => navigate("/activity")}>بیشتر <ChevronLeft size={13} /></button>
              </div>
              <div className="card-body" style={{ paddingTop: 8, paddingBottom: 8 }}>
                {data.activity.length ? (
                  <div className="list-activity">
                    {data.activity.slice(0, 6).map((a: any) => (
                      <div className="item" key={a.id}>
                        <span className="dot"><Clock3 /></span>
                        <div style={{ minWidth: 0 }}>
                          <b>{a.details || a.activity}</b>
                          <span>{a.user_name || "سیستم"} · {a.module}</span>
                        </div>
                        <time><DateText value={a.activity_time} /></time>
                      </div>
                    ))}
                  </div>
                ) : <Empty title="فعالیتی ثبت نشده" />}
              </div>
            </div>
          </div>
        </>
      )}
    </>
  );
}
