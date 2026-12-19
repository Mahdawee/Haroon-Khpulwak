import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { Eye, EyeOff, LockKeyhole, ArrowLeft, ShieldCheck, WifiOff } from "lucide-react";
import { login } from "../db/auth";
import { useApp } from "../state/app";
import { Logo } from "../components/ui";
import { getMeta } from "../db/database";

export default function Login() {
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [show, setShow] = useState(false);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  const [demo, setDemo] = useState(false);
  const { setUser } = useApp();
  const navigate = useNavigate();

  useEffect(() => { getMeta("demo_seeded").then((v) => setDemo(v === "1")); }, []);

  async function submit(e: React.FormEvent) {
    e.preventDefault();
    setBusy(true); setError("");
    try {
      const r = await login(username, password);
      if (!r.ok) { setError(r.error || "ورود ناموفق"); return; }
      setUser(r.user!);
      navigate("/", { replace: true });
    } catch (e: any) {
      setError(String(e?.message || e));
    } finally { setBusy(false); }
  }

  function quick(u: string, p: string) {
    setUsername(u); setPassword(p); setError("");
  }

  return (
    <div className="login">
      <section className="login-art">
        <div className="brandline">
          <Logo size={46} />
          <div>
            <b>صرافی سلطانی</b>
            <span>SARAFI SOLTANI</span>
          </div>
        </div>
        <div className="login-hero">
          <div className="eyebrow">سیستم جامع مدیریت صرافی</div>
          <h1>حساب‌ها، حواله‌ها و اسعار؛<br />همه در یک جای مطمئن.</h1>
          <p>
            دفتر روزنامچه، جمع و بنام، حواله‌های ارسالی و دریافتی، تبادله، انتقالات،
            استیتمنت مشتریان و ترازنامه — با پایگاه‌دادهٔ محلی، آماده برای میلیون‌ها رکورد
            و سازگار با بکاپ‌های Mastersoft.
          </p>
        </div>
        <div className="login-stats">
          <div><b>۴۶+</b><span>جدول هم‌ساختار Mastersoft</span></div>
          <div><b>آفلاین</b><span>بدون نیاز به اینترنت</span></div>
          <div><b>SQLite</b><span>پرسرعت و قابل حمل</span></div>
        </div>
      </section>

      <section className="login-form-wrap">
        <div className="login-card">
          <div className="mobile-brand">
            <Logo size={36} />
            <b>صرافی سلطانی</b>
          </div>
          <h2>خوش آمدید</h2>
          <p className="sub">برای ورود به سیستم، نام کاربری و رمز عبور خود را وارد کنید.</p>

          {error && <div className="login-error">{error}</div>}

          <form onSubmit={submit}>
            <div className="field">
              <label>نام کاربری</label>
              <input className="input" value={username} onChange={(e) => setUsername(e.target.value)} placeholder="مثلاً admin" autoFocus autoComplete="username" />
            </div>
            <div className="field">
              <label>رمز عبور</label>
              <div style={{ position: "relative" }}>
                <input className="input" type={show ? "text" : "password"} value={password}
                  onChange={(e) => setPassword(e.target.value)} placeholder="••••••••" autoComplete="current-password"
                  style={{ paddingLeft: 40 }} />
                <button type="button" className="btn btn-ghost" onClick={() => setShow(!show)}
                  style={{ position: "absolute", left: 2, top: 2, height: 35, width: 36, padding: 0 }}>
                  {show ? <EyeOff size={16} /> : <Eye size={16} />}
                </button>
              </div>
            </div>
            <button className="btn btn-primary" disabled={busy} type="submit">
              {busy ? <span className="spinner light" /> : <LockKeyhole size={17} />}
              {busy ? "در حال ورود…" : "ورود به سیستم"}
              {!busy && <ArrowLeft size={16} />}
            </button>
          </form>

          {demo && (
            <div className="login-note">
              <div style={{ fontWeight: 700, marginBottom: 6 }}>حساب‌های نمونه (داده‌های نمایشی):</div>
              <div style={{ display: "flex", gap: 6, flexWrap: "wrap" }}>
                <button type="button" className="btn btn-sm" onClick={() => quick("admin", "admin123")}>admin / admin123</button>
                <button type="button" className="btn btn-sm" onClick={() => quick("manager", "manager123")}>manager / manager123</button>
                <button type="button" className="btn btn-sm" onClick={() => quick("viewer", "viewer123")}>viewer / viewer123</button>
              </div>
            </div>
          )}

          <div style={{ display: "flex", gap: 16, marginTop: 20, color: "var(--muted-2)", fontSize: 10.5 }}>
            <span style={{ display: "flex", alignItems: "center", gap: 5 }}><ShieldCheck size={13} /> داده‌ها روی همین دستگاه</span>
            <span style={{ display: "flex", alignItems: "center", gap: 5 }}><WifiOff size={13} /> کارکرد کاملاً آفلاین</span>
          </div>
          <div className="login-footer">صرافی سلطانی · نسخهٔ ۱.۰ · ساخته‌شده با Tauri + React + SQLite</div>
        </div>
      </section>
    </div>
  );
}
