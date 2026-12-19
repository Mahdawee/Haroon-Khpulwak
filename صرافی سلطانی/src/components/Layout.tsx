import { useEffect, useMemo, useRef, useState } from "react";
import { NavLink, useLocation, useNavigate } from "react-router-dom";
import {
  ArrowLeftRight, BadgeDollarSign, Banknote, BarChart3, Bell, BookOpen, CalendarDays,
  ChevronLeft, CreditCard, FileSpreadsheet, Landmark, LayoutDashboard, LogOut, Menu,
  ReceiptText, Search, Settings, ShieldCheck, SlidersHorizontal, Users, Wallet, X,
  Building2, CircleDollarSign, Scale, PiggyBank, ArrowDownUp, Coins, UserCog, Clock3,
} from "lucide-react";
import { useApp } from "../state/app";
import { logout } from "../db/auth";
import { Logo } from "./ui";
import { initials } from "../lib/format";
import { todayJalali } from "../lib/jalali";

const NAV: any[] = [
  {
    label: "مرور کلی",
    items: [
      { to: "/", label: "داشبورد", icon: LayoutDashboard, end: true },
      { to: "/roznamcha", label: "روزنامچه", icon: BookOpen },
    ],
  },
  {
    label: "معاملات",
    items: [
      { to: "/journal", label: "جمع / بنام", icon: ReceiptText },
      { to: "/sent", label: "حوالهٔ ارسالی", icon: ArrowLeftRight },
      { to: "/received", label: "حوالهٔ دریافتی", icon: BadgeDollarSign },
      { to: "/exchange", label: "تبادله", icon: ArrowDownUp },
      { to: "/transactions", label: "انتقالات", icon: ArrowLeftRight },
    ],
  },
  {
    label: "حساب‌ها",
    items: [
      { to: "/customers", label: "مشتریان", icon: Users },
      { to: "/cheques", label: "چک‌ها", icon: CreditCard },
      { to: "/expenses", label: "مصارف", icon: Wallet },
      { to: "/accounts", label: "سرمایه و دارایی", icon: Landmark },
    ],
  },
  {
    label: "گزارش‌ها",
    items: [
      { to: "/reports", label: "ترازنامه و سود", icon: BarChart3 },
      { to: "/activity", label: "فعالیت‌ها", icon: Clock3 },
    ],
  },
  {
    label: "مدیریت",
    items: [
      { to: "/currencies", label: "اسعار و نرخ‌ها", icon: CircleDollarSign },
      { to: "/branches", label: "شعبات", icon: Building2 },
      { to: "/users", label: "کاربران", icon: UserCog, admin: true },
      { to: "/settings", label: "تنظیمات و بکاپ", icon: Settings },
    ],
  },
];

const TITLES: Record<string, { title: string; crumb: string }> = {
  "/": { title: "داشبورد", crumb: "نمای کلی صرافی" },
  "/roznamcha": { title: "روزنامچه", crumb: "دفتر روزانه معاملات" },
  "/journal": { title: "جمع / بنام", crumb: "ژورنال روزنامچه" },
  "/sent": { title: "حوالهٔ ارسالی", crumb: "حواله‌های صادره" },
  "/received": { title: "حوالهٔ دریافتی", crumb: "حواله‌های وارده" },
  "/exchange": { title: "تبادله", crumb: "خرید و فروش اسعار" },
  "/transactions": { title: "انتقالات", crumb: "انتقال بین حساب‌ها" },
  "/customers": { title: "مشتریان", crumb: "حساب‌ها و استیتمنت" },
  "/cheques": { title: "چک‌ها", crumb: "چک‌های دریافتنی و پرداختنی" },
  "/expenses": { title: "مصارف", crumb: "هزینه‌های صرافی" },
  "/accounts": { title: "سرمایه و دارایی", crumb: "سرمایه، بدهی، دارایی و مالیه" },
  "/reports": { title: "ترازنامه و سود و زیان", crumb: "گزارش‌های مالی" },
  "/activity": { title: "فعالیت‌ها", crumb: "گزارش عملیات کاربران" },
  "/currencies": { title: "اسعار و نرخ‌ها", crumb: "مدیریت ارزها" },
  "/branches": { title: "شعبات", crumb: "مدیریت شعبات" },
  "/users": { title: "کاربران", crumb: "دسترسی‌ها" },
  "/settings": { title: "تنظیمات و بکاپ", crumb: "پایگاه‌داده و سیستم" },
};

export function Layout({ children }: { children: React.ReactNode }) {
  const { user, branchName, setUser } = useApp();
  const location = useLocation();
  const navigate = useNavigate();
  const [open, setOpen] = useState(false);
  const [search, setSearch] = useState("");
  const searchRef = useRef<HTMLInputElement>(null);

  useEffect(() => { setOpen(false); }, [location.pathname]);

  useEffect(() => {
    const fn = (e: KeyboardEvent) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
        e.preventDefault(); searchRef.current?.focus();
      }
    };
    document.addEventListener("keydown", fn);
    return () => document.removeEventListener("keydown", fn);
  }, []);

  const info = useMemo(() => {
    if (location.pathname.startsWith("/customers/")) return { title: "پروفایل مشتری", crumb: "استیتمنت و گردش حساب" };
    return TITLES[location.pathname] || { title: "صرافی سلطانی", crumb: "" };
  }, [location.pathname]);

  const submitSearch = (e: React.FormEvent) => {
    e.preventDefault();
    if (!search.trim()) return;
    navigate(`/customers?q=${encodeURIComponent(search.trim())}`);
    setSearch("");
  };

  return (
    <div className="app">
      <aside className={`sidebar ${open ? "open" : ""}`}>
        <div className="sidebar-head">
          <Logo size={39} />
          <div>
            <b>صرافی سلطانی</b>
            <span>سیستم مدیریت صرافی · MASTERSOFT STYLE</span>
          </div>
          <button className="icon-btn sidebar-close" onClick={() => setOpen(false)} aria-label="بستن منو"><X size={16} /></button>
        </div>
        <div className="sidebar-branch">
          <span className="dot" />
          <span style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{branchName}</span>
        </div>
        <nav className="sidebar-nav">
          {NAV.map((group) => (
            <div className="nav-group" key={group.label}>
              <span>{group.label}</span>
              {group.items.filter((i: any) => !i.admin || user?.role === "admin").map((item: any) => (
                <NavLink key={item.to} to={item.to} end={(item as any).end}
                  className={({ isActive }) => `nav-item ${isActive ? "active" : ""}`}>
                  <item.icon />
                  {item.label}
                </NavLink>
              ))}
            </div>
          ))}
        </nav>
        <div className="sidebar-foot">
          <div className="user-chip">
            <span className="avatar">{initials(user?.name || "م")}</span>
            <div style={{ minWidth: 0 }}>
              <b>{user?.name || "کاربر"}</b>
              <span>{user?.role === "admin" ? "مدیر سیستم" : user?.role === "viewer" ? "بیننده" : "مدیر"}</span>
            </div>
            <button className="icon-btn" style={{ width: 30, height: 30, marginRight: "auto", background: "transparent", borderColor: "#ebedf3", color: "#7e8299" }}
              title="خروج" onClick={() => { logout(); setUser(null); }}>
              <LogOut size={14} />
            </button>
          </div>
        </div>
      </aside>
      {open && <div className="mobile-scrim" onClick={() => setOpen(false)} />}

      <div className="main">
        <header className="topbar">
          <button className="icon-btn hamburger" onClick={() => setOpen(true)}><Menu /></button>
          <div>
            <h2>{info.title}</h2>
            <div className="crumb">{info.crumb} · {todayJalali()}</div>
          </div>
          <form className="topbar-search" onSubmit={submitSearch}>
            <Search />
            <input ref={searchRef} value={search} onChange={(e) => setSearch(e.target.value)} placeholder="جستجوی مشتری، حساب، حواله…" />
            <span className="hint">Ctrl K</span>
          </form>
          <button className="icon-btn" title="روزنامچه" onClick={() => navigate("/roznamcha")}><CalendarDays /></button>
          <button className="icon-btn" title="اعلان‌ها" onClick={() => navigate("/activity")}>
            <Bell /><span className="ping" />
          </button>
          <button className="icon-btn" title="تنظیمات" onClick={() => navigate("/settings")}><SlidersHorizontal /></button>
          <button className="topbar-user" title="پروفایل و خروج" onClick={() => navigate("/settings")}>
            <span className="avatar">{initials(user?.name || "م")}</span>
            <span style={{ textAlign: "right", minWidth: 0 }}>
              <b>{user?.name || "کاربر"}</b>
              <span>{user?.role === "admin" ? "مدیر سیستم" : user?.role === "viewer" ? "بیننده" : "مدیر"} · {branchName}</span>
            </span>
          </button>
        </header>
        <main className="page">{children}</main>
      </div>

      <nav className="bottom-nav">
        <NavLink to="/" end><LayoutDashboard /><span>داشبورد</span></NavLink>
        <NavLink to="/journal"><ReceiptText /><span>ژورنال</span></NavLink>
        <NavLink to="/customers"><Users /><span>مشتریان</span></NavLink>
        <NavLink to="/reports"><BarChart3 /><span>گزارش</span></NavLink>
        <NavLink to="/settings"><Settings /><span>تنظیمات</span></NavLink>
      </nav>
    </div>
  );
}
