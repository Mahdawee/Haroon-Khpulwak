import { useEffect, useRef, useState } from "react";
import { Check, ChevronDown, Globe2 } from "lucide-react";
import { LANGS, useI18n, type Lang } from "../i18n/runtime";

export function LanguageSwitch({ variant = "topbar" }: { variant?: "topbar" | "inline" }) {
  const { lang, meta, setLang } = useI18n();
  const [open, setOpen] = useState(false);
  const box = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (!open) return;
    const close = (e: MouseEvent) => {
      if (box.current && !box.current.contains(e.target as Node)) setOpen(false);
    };
    document.addEventListener("mousedown", close);
    return () => document.removeEventListener("mousedown", close);
  }, [open]);

  const pick = (id: Lang) => { setLang(id); setOpen(false); };

  if (variant === "inline") {
    return (
      <div className="lang-inline" role="group" aria-label="Language">
        {LANGS.map((l) => (
          <button key={l.id} type="button" className={l.id === lang ? "active" : ""} onClick={() => pick(l.id)}>
            <span>{l.native}</span>
          </button>
        ))}
      </div>
    );
  }

  return (
    <div className="lang-switch" ref={box}>
      <button type="button" className="lang-switch-btn" onClick={() => setOpen((v) => !v)}
        title={meta.english} aria-haspopup="menu" aria-expanded={open}>
        <Globe2 size={13} />
        <span>{meta.native}</span>
        <ChevronDown size={11} className={open ? "open" : ""} />
      </button>
      {open && (
        <div className="lang-menu" role="menu">
          {LANGS.map((l) => (
            <button key={l.id} type="button" role="menuitem" className={l.id === lang ? "active" : ""} onClick={() => pick(l.id)}>
              <span className="lang-code">{l.id.toUpperCase()}</span>
              <span className="lang-name"><b>{l.native}</b><small>{l.english} · {l.dir.toUpperCase()}</small></span>
              {l.id === lang && <Check size={13} />}
            </button>
          ))}
        </div>
      )}
    </div>
  );
}
