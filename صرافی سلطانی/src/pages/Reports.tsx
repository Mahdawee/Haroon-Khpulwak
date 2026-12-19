import { useMemo, useState } from "react";
import { Download, Printer } from "lucide-react";
import { useApp } from "../state/app";
import { useAsync } from "../lib/hooks";
import { all } from "../db/database";
import { trialBalance } from "../db/queries";
import { currencies, toUsd } from "../db/accounting";
import { DateText, Empty, Loading, PageHead, Tabs, useToast } from "../components/ui";
import { fmt, num } from "../lib/format";
import { exportCsv } from "../lib/csv";
import { monthRange, todayJalali } from "../lib/jalali";

export default function Reports() {
  const { revision, company } = useApp();
  const toast = useToast();
  const [tab, setTab] = useState("balance");
  const [from, setFrom] = useState("");
  const [to, setTo] = useState("");

  const { data, loading } = useAsync(async () => {
    const cs = await currencies();
    const cmap = new Map(cs.map((c) => [c.uid, c]));
    const trial = await trialBalance({ from, to });

    const balances = await all<any>(
      `SELECT customer, currency, SUM(CAST(debit AS REAL)) AS d, SUM(CAST(credit AS REAL)) AS c
       FROM statement GROUP BY customer, currency`
    );
    const custNames = new Map<string, string>();
    (await all<any>(`SELECT uid, firstname, lastname FROM customers`)).forEach((c) =>
      custNames.set(c.uid, `${c.firstname || ""} ${c.lastname || ""}`.trim() || c.uid));
    const custUSD = new Map<string, number>();
    let recv = 0, pay = 0;
    for (const b of balances) {
      const net = num(b.d) - num(b.c);
      const usd = toUsd(net, cmap.get(String(b.currency)));
      custUSD.set(b.customer, (custUSD.get(b.customer) || 0) + usd);
      if (net > 0) recv += usd; else pay += -usd;
    }
    const customerRows = [...custUSD.entries()].map(([uid, usd]) => ({
      uid, name: custNames.get(uid) || uid, usd,
      isCompany: uid === company.uid,
      isSafe: false,
    })).sort((a, b) => Math.abs(b.usd) - Math.abs(a.usd));

    const capital = await all<any>(`SELECT * FROM capital`);
    const liabilities = await all<any>(`SELECT * FROM liabilities`);
    const assets = await all<any>(`SELECT * FROM assets`);
    const taxes = await all<any>(`SELECT * FROM taxes`);
    const expenses = await all<any>(`SELECT * FROM expenses`);
    const sumUSD = (rows: any[], field = "amount") => rows.reduce((s, r) => s + toUsd(field === "rate" ? num(r.rate) : num(r[field]), cmap.get(r.currency)), 0);

    const commission = await all<any>(
      `SELECT COALESCE(SUM(CAST(credit AS REAL) - CAST(debit AS REAL)),0) AS v, currency
       FROM statement WHERE is_commission='yes' GROUP BY currency`
    );
    const commissionUSD = commission.reduce((s, r) => s + toUsd(num(r.v), cmap.get(r.currency)), 0);
    const commissionRows = await all<any>(
      `SELECT * FROM statement WHERE is_commission='yes' ORDER BY statement_date DESC, id DESC LIMIT 250`
    );
    const exProfit = await all<any>(`SELECT profit_loss, profit_status, purchase_currency FROM exchange`);
    const exPL = exProfit.reduce((s, r) => {
      const v = num(r.profit_loss);
      const c = cmap.get(String(r.purchase_currency));
      return s + toUsd(r.profit_status === "loss" ? -v : r.profit_status === "profit" ? v : 0, c);
    }, 0);

    return {
      trial, customerRows, recv, pay,
      capital: sumUSD(capital), liabilities: sumUSD(liabilities),
      assets: sumUSD(assets, "rate"), taxes: sumUSD(taxes), expenses: sumUSD(expenses, "expense_amount_1"),
      commissionUSD, commissionRows, exPL, cmap,
      counts: {
        capital: capital.length, liabilities: liabilities.length, assets: assets.length,
        taxes: taxes.length, expenses: expenses.length,
      },
    };
  }, [revision, from, to]);

  const netProfit = (data?.commissionUSD || 0) + (data?.exPL || 0) - (data?.expenses || 0);
  const equity = (data?.capital || 0) + netProfit - (data?.taxes || 0);

  async function doExport() {
    if (!data) return;
    try {
      const stamp = new Date().toISOString().slice(0, 10);
      if (tab === "trial") {
        await exportCsv(`trial-balance-${stamp}`, [
          { key: "currency_name", title: "ارز" },
          { key: "d", title: "جمع بنام" },
          { key: "c", title: "جمع جمع" },
          { key: "currency", title: "مانده", value: (r: any) => num(r.d) - num(r.c) },
          { key: "usd_d", title: "بنام (USD)" },
          { key: "usd_c", title: "جمع (USD)" },
        ], data.trial);
      } else if (tab === "customers") {
        await exportCsv(`customer-balances-${stamp}`, [
          { key: "name", title: "مشتری" },
          { key: "usd", title: "مانده (USD)" },
        ], data.customerRows);
      } else if (tab === "commission") {
        await exportCsv(`commissions-${stamp}`, [
          { key: "statement_date", title: "تاریخ" },
          { key: "module_name", title: "ماژول" },
          { key: "customer_name", title: "حساب" },
          { key: "description", title: "شرح" },
          { key: "debit", title: "بنام" },
          { key: "credit", title: "جمع" },
          { key: "currency_name", title: "ارز" },
        ], data.commissionRows);
      } else {
        const rows = tab === "profit"
          ? [
              { t: "عواید کمیشن", v: data.commissionUSD },
              { t: "مفاد / نقص تبادله", v: data.exPL },
              { t: "مصارف", v: -data.expenses },
              { t: "مالیه", v: -data.taxes },
              { t: "سود خالص", v: netProfit },
            ]
          : [
              { t: "دارایی‌های ثابت", v: data.assets },
              { t: "طلب از مشتریان", v: data.recv },
              { t: "بدهی به مشتریان", v: -data.pay },
              { t: "قرض و بدهی‌ها", v: -data.liabilities },
              { t: "مالیه", v: -data.taxes },
              { t: "سرمایه", v: data.capital },
              { t: "سود انباشته", v: netProfit },
            ];
        await exportCsv(`${tab === "profit" ? "profit-loss" : "balance-sheet"}-${stamp}`, [
          { key: "t", title: "عنوان" },
          { key: "v", title: "مبلغ (USD)" },
        ], rows);
      }
      toast.push("خروجی CSV ذخیره شد");
    } catch (e: any) { toast.push(String(e?.message || e), "error"); }
  }

  return (
    <>
      <PageHead title="گزارش‌های مالی" desc="ترازنامه، صورت حساب و کمیشن‌ها"
        actions={<><button className="btn" onClick={() => window.print()}><Printer size={15} /> چاپ</button><button className="btn" onClick={doExport} disabled={!data}><Download size={15} /> خروجی</button></>} />

      <div className="card" style={{ marginBottom: 16 }}>
        <div className="toolbar" style={{ borderRadius: 16 }}>
          <span style={{ fontSize: 11, color: "var(--muted)" }}>بازهٔ گزارش:</span>
          <input className="input" type="date" value={from} onChange={(e) => setFrom(e.target.value)} style={{ width: 145 }} />
          <span style={{ color: "var(--muted-2)" }}>—</span>
          <input className="input" type="date" value={to} onChange={(e) => setTo(e.target.value)} style={{ width: 145 }} />
          <button className="btn btn-sm" onClick={() => { const [a, b] = monthRange(); setFrom(a); setTo(b); }}>ماه جاری</button>
          {(from || to) && <button className="btn btn-sm btn-ghost" onClick={() => { setFrom(""); setTo(""); }}>همه زمان‌ها</button>}
          <span style={{ marginRight: "auto", fontSize: 10.5, color: "var(--muted-2)" }}>تاریخ گزارش: {todayJalali()}</span>
        </div>
      </div>

      <Tabs value={tab} onChange={setTab} tabs={[
        { id: "balance", label: "ترازنامه" },
        { id: "trial", label: "تراز آزمایشی" },
        { id: "customers", label: "مانده مشتریان" },
        { id: "profit", label: "سود و زیان" },
        { id: "commission", label: "کمیشن‌ها" },
      ]} />

      {loading ? <Loading text="در حال محاسبهٔ گزارش…" /> : data && (
        <>
          {tab === "balance" && (
            <>
              <div className="grid grid-4" style={{ marginBottom: 16 }}>
                <div className="stat"><div className="label">دارایی‌ها</div><div className="value" dir="ltr">${fmt(data.assets)}</div><div className="foot">املاک و دارایی‌های ثابت</div></div>
                <div className="stat"><div className="label">طلب از مشتریان</div><div className="value" dir="ltr">${fmt(data.recv)}</div><div className="foot">حساب‌های بنام</div></div>
                <div className="stat"><div className="label">بدهی‌ها</div><div className="value" dir="ltr">${fmt(data.liabilities + data.pay)}</div><div className="foot">قرض + حساب‌های جمع</div></div>
                <div className="stat hero"><div className="label">سرمایه و اندوخته</div><div className="value" dir="ltr">${fmt(equity)}</div><div className="foot">سرمایه + سود − مالیه</div></div>
              </div>
              <div className="grid grid-2">
                <div className="card">
                  <div className="card-head"><h3>دارایی‌ها</h3></div>
                  <div className="table-wrap">
                    <table className="tbl">
                      <tbody>
                        <tr><td>دارایی‌های ثابت</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.assets)}</td></tr>
                        <tr><td>طلب از مشتریان (بنام)</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.recv)}</td></tr>
                        <tr><td>موجودی نقدی / صندوق</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(Math.max(0, data.pay - data.recv))}</td></tr>
                      </tbody>
                      <tfoot><tr><td>جمع دارایی‌ها</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.assets + data.recv + Math.max(0, data.pay - data.recv))}</td></tr></tfoot>
                    </table>
                  </div>
                </div>
                <div className="card">
                  <div className="card-head"><h3>بدهی و سرمایه</h3></div>
                  <div className="table-wrap">
                    <table className="tbl">
                      <tbody>
                        <tr><td>بدهی به مشتریان (جمع)</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.pay)}</td></tr>
                        <tr><td>قرض و بدهی‌ها</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.liabilities)}</td></tr>
                        <tr><td>مالیات</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.taxes)}</td></tr>
                        <tr><td>سرمایه</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.capital)}</td></tr>
                        <tr><td>سود انباشتهٔ دوره</td><td className="ltr" style={{ textAlign: "left", color: netProfit >= 0 ? "var(--green)" : "var(--red)" }}>${fmt(netProfit)}</td></tr>
                      </tbody>
                      <tfoot><tr><td>جمع بدهی و سرمایه</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.pay + data.liabilities + data.taxes + data.capital + netProfit)}</td></tr></tfoot>
                    </table>
                  </div>
                </div>
              </div>
              <div className="notice info" style={{ marginTop: 14 }}>
                <div>ترازنامه بر اساس قیدهای استیتمنت (debit/credit) و جدول‌های سرمایه، بدهی، دارایی و مالیات محاسبه می‌شود. ارزش‌ها با نرخ «نرخ دالر» اسعار به دالر تبدیل شده‌اند.</div>
              </div>
            </>
          )}

          {tab === "trial" && (
            <div className="card">
              <div className="card-head"><h3>تراز آزمایشی به تفکیک ارز</h3><div className="spacer" /><span className="chip gold">{data.trial.length} ارز</span></div>
              <div className="table-wrap">
                <table className="tbl">
                  <thead><tr><th>ارز</th><th className="ltr">جمع بنام</th><th className="ltr">جمع جمع</th><th className="ltr">مانده</th><th className="ltr">بنام (USD)</th><th className="ltr">جمع (USD)</th><th className="ltr">تعداد قید</th></tr></thead>
                  <tbody>
                    {data.trial.map((r: any) => (
                      <tr key={r.currency}>
                        <td><b>{r.currency_name || r.currency}</b></td>
                        <td className="ltr">{fmt(r.d)}</td>
                        <td className="ltr">{fmt(r.c)}</td>
                        <td className="ltr money" style={{ color: r.d - r.c > 0 ? "#a4401f" : "var(--green)" }}>{fmt(Math.abs(r.d - r.c))}</td>
                        <td className="ltr">${fmt(r.usd_d)}</td>
                        <td className="ltr">${fmt(r.usd_c)}</td>
                        <td className="ltr">{Number(r.n).toLocaleString("fa-AF")}</td>
                      </tr>
                    ))}
                  </tbody>
                  <tfoot><tr><td colSpan={4}>جمع کل (معادل دالر)</td><td className="ltr">${fmt(data.trial.reduce((s: number, r: any) => s + r.usd_d, 0))}</td><td className="ltr">${fmt(data.trial.reduce((s: number, r: any) => s + r.usd_c, 0))}</td><td /></tr></tfoot>
                </table>
              </div>
            </div>
          )}

          {tab === "customers" && (
            <div className="grid grid-2">
              <div className="card">
                <div className="card-head"><h3>بنام — طلب از مشتریان</h3><div className="spacer" /><span className="chip red">${fmt(data.recv)}</span></div>
                <div className="table-wrap">
                  <table className="tbl">
                    <thead><tr><th>مشتری</th><th className="ltr">مانده (USD)</th></tr></thead>
                    <tbody>
                      {data.customerRows.filter((r: any) => r.usd > 0.5).slice(0, 60).map((r: any) => (
                        <tr key={r.uid}><td>{r.name}</td><td className="ltr" style={{ color: "#a4401f" }}>${fmt(r.usd)}</td></tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
              <div className="card">
                <div className="card-head"><h3>جمع — قابل پرداخت</h3><div className="spacer" /><span className="chip green">${fmt(data.pay)}</span></div>
                <div className="table-wrap">
                  <table className="tbl">
                    <thead><tr><th>مشتری</th><th className="ltr">مانده (USD)</th></tr></thead>
                    <tbody>
                      {data.customerRows.filter((r: any) => r.usd < -0.5).slice(0, 60).map((r: any) => (
                        <tr key={r.uid}><td>{r.name}</td><td className="ltr" style={{ color: "var(--green)" }}>${fmt(Math.abs(r.usd))}</td></tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          )}

          {tab === "profit" && (
            <>
              <div className="grid grid-3" style={{ marginBottom: 16 }}>
                <div className="stat"><div className="label">عواید کمیشن</div><div className="value" dir="ltr">${fmt(data.commissionUSD)}</div><div className="foot">کمیشن حواله‌ها و انتقالات</div></div>
                <div className="stat"><div className="label">مصارف</div><div className="value" dir="ltr">${fmt(data.expenses)}</div><div className="foot">{data.counts.expenses} قید مصرف</div></div>
                <div className="stat hero"><div className="label">سود / زیان خالص</div><div className="value" dir="ltr" style={{ color: netProfit >= 0 ? "#f7e2b0" : "#ffb4a8" }}>${fmt(Math.abs(netProfit))}</div><div className="foot">{netProfit >= 0 ? "سود دوره" : "زیان دوره"}</div></div>
              </div>
              <div className="card">
                <div className="card-head"><h3>صورت سود و زیان</h3></div>
                <div className="table-wrap">
                  <table className="tbl">
                    <tbody>
                      <tr><td>عواید کمیشن</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(data.commissionUSD)}</td></tr>
                      <tr><td>مفاد / نقص تبادله</td><td className="ltr" style={{ textAlign: "left", color: data.exPL >= 0 ? "var(--green)" : "var(--red)" }}>${fmt(data.exPL)}</td></tr>
                      <tr><td>مصارف عملیاتی</td><td className="ltr" style={{ textAlign: "left", color: "var(--red)" }}>(${fmt(data.expenses)})</td></tr>
                      <tr><td>مالیات</td><td className="ltr" style={{ textAlign: "left", color: "var(--red)" }}>(${fmt(data.taxes)})</td></tr>
                    </tbody>
                    <tfoot><tr><td>سود خالص</td><td className="ltr" style={{ textAlign: "left" }}>${fmt(netProfit)}</td></tr></tfoot>
                  </table>
                </div>
              </div>
            </>
          )}

          {tab === "commission" && (
            <div className="card">
              <div className="card-head"><h3>فهرست کمیشن‌ها</h3><div className="spacer" /><span className="chip gold">${fmt(data.commissionUSD)}</span></div>
              <div className="table-wrap">
                {data.commissionRows.length ? (
                  <table className="tbl">
                    <thead><tr><th>تاریخ</th><th>ماژول</th><th>حساب</th><th>شرح</th><th className="ltr">بنام</th><th className="ltr">جمع</th><th>ارز</th></tr></thead>
                    <tbody>
                      {data.commissionRows.map((r: any) => (
                        <tr key={r.id}>
                          <td><DateText value={r.statement_date} /></td>
                          <td><span className="chip blue">{r.module_name}</span></td>
                          <td style={{ fontSize: 11 }}>{r.customer_name}</td>
                          <td style={{ fontSize: 11, color: "var(--muted)" }}>{r.description || "—"}</td>
                          <td className="ltr">{num(r.debit) ? fmt(r.debit) : "—"}</td>
                          <td className="ltr" style={{ color: "var(--green)" }}>{num(r.credit) ? fmt(r.credit) : "—"}</td>
                          <td style={{ fontSize: 11 }}>{r.currency_name}</td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                ) : <Empty title="کمیشنی ثبت نشده" />}
              </div>
            </div>
          )}
        </>
      )}
    </>
  );
}
