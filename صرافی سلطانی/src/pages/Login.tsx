import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { login } from "../db/auth";
import { useApp } from "../state/app";
import { getMeta } from "../db/database";
import { LanguageSwitch } from "../components/LanguageSwitch";
import { useI18n, t } from "../i18n/runtime";

export default function Login() {
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  const [demo, setDemo] = useState(false);
  const { setUser } = useApp();
  const navigate = useNavigate();
  useI18n();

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
    <div className="ms-login">
      <aside className="ms-login-aside" style={{ backgroundImage: "url(/banner_login.jpg)" }} />
      <section className="ms-login-content">
        <div className="ms-login-lang"><LanguageSwitch variant="inline" /></div>
        <div className="ms-login-form">
          <a href="#" onClick={(e) => e.preventDefault()} className="ms-login-logo">
            <img src="/loginlogo.png" alt="SarafMaster" />
          </a>
          <h3>Welcom to SarafMaster</h3>
          <p className="ms-login-sub">Sarafy &amp; MSP Advenced ERP Software</p>

          {error && <div className="ms-login-error">{t(error)}</div>}

          <form onSubmit={submit} className="ms-login-body">
            <div className="form-group">
              <input className="input ms-login-input ltr" value={username} onChange={(e) => setUsername(e.target.value)}
                placeholder="Username" autoComplete="username" autoFocus />
            </div>
            <div className="form-group">
              <input className="input ms-login-input ltr" type="password" value={password} onChange={(e) => setPassword(e.target.value)}
                placeholder="Password" autoComplete="current-password" />
            </div>
            <div className="ms-login-action">
              <button type="submit" className="btn btn-gold ms-login-btn" disabled={busy}>
                {busy ? "..." : "Login"}
              </button>
            </div>
          </form>

          {demo && (
            <div className="ms-login-demo">
              <button type="button" className="btn btn-sm" onClick={() => quick("admin", "admin123")}>admin / admin123</button>
              <button type="button" className="btn btn-sm" onClick={() => quick("manager", "manager123")}>manager / manager123</button>
              <button type="button" className="btn btn-sm" onClick={() => quick("viewer", "viewer123")}>viewer / viewer123</button>
            </div>
          )}
        </div>
      </section>
    </div>
  );
}
