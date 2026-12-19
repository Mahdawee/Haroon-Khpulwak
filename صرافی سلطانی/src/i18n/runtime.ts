/**
 * موتور زبان سه‌زبانه (دری / پشتو / انگلیسی)
 * ---------------------------------------------------------------
 * مدل قدیمی «یک زبان در جدول languages و ترجمه با کلید» حذف شده است.
 * متن اصلی برنامه به دری نوشته شده و کلید ترجمه، همان متن دری است.
 * این کار باعث می‌شود هیچ متن بدون ترجمه در رابط کاربری نماند و
 * افزودن زبان چهارم فقط با یک فایل ترجمه ممکن باشد.
 */
import { useEffect, useState } from "react";
import strings from "./strings.json";
import manual from "./manual.json";

export type Lang = "fa" | "ps" | "en";

export interface LangMeta {
  id: Lang;
  native: string;
  english: string;
  dir: "rtl" | "ltr";
  htmlLang: string;
  flag: string;
}

export const LANGS: LangMeta[] = [
  { id: "fa", native: "دری", english: "Dari", dir: "rtl", htmlLang: "fa-AF", flag: "🇦🇫" },
  { id: "ps", native: "پښتو", english: "Pashto", dir: "rtl", htmlLang: "ps-AF", flag: "🇦🇫" },
  { id: "en", native: "English", english: "English", dir: "ltr", htmlLang: "en", flag: "🇬🇧" },
];

type Entry = { en?: string; ps?: string };
const RAW = { ...(strings as Record<string, Entry>), ...(manual as Record<string, Entry>) };
const normalizeKey = (key: string) => String(key).replace(/\s+/g, " ").trim();
const DICT: Record<string, Entry> = {};
for (const [k, v] of Object.entries(RAW)) {
  const nk = normalizeKey(k);
  if (!DICT[nk] || (!DICT[nk].en && v.en)) DICT[nk] = v;
}
const STORAGE = "soltani.language.v2";
const listeners = new Set<(l: Lang) => void>();

function isLang(v: any): v is Lang { return v === "fa" || v === "ps" || v === "en"; }

function readStored(): Lang {
  try {
    const v = localStorage.getItem(STORAGE);
    if (isLang(v)) return v;
    const old = localStorage.getItem("soltani.language.v1") || localStorage.getItem("language");
    if (old === "en" || old === "english" || old === "English") return "en";
    if (old === "ps" || old === "pashto" || old === "پښتو") return "ps";
  } catch { /* محیط بدون localStorage */ }
  return "fa";
}

let current: Lang = typeof localStorage === "undefined" ? "fa" : readStored();

export function getLang(): Lang { return current; }
export function langMeta(l: Lang = current): LangMeta { return LANGS.find((x) => x.id === l) || LANGS[0]; }
export function isRtl(l: Lang = current): boolean { return langMeta(l).dir === "rtl"; }

function applyDocument(l: Lang) {
  if (typeof document === "undefined") return;
  const meta = langMeta(l);
  document.documentElement.lang = meta.htmlLang;
  document.documentElement.dir = meta.dir;
  document.documentElement.classList.toggle("lang-en", l === "en");
  document.documentElement.classList.toggle("lang-ps", l === "ps");
  document.documentElement.classList.toggle("lang-fa", l === "fa");
  document.documentElement.dataset.lang = l;
}

export function initI18n(): Lang {
  applyDocument(current);
  return current;
}

export function setLang(l: Lang, persist = true): void {
  if (!isLang(l)) return;
  current = l;
  applyDocument(l);
  if (persist) {
    try { localStorage.setItem(STORAGE, l); } catch { /* ignore */ }
  }
  listeners.forEach((fn) => { try { fn(l); } catch { /* ignore */ } });
}


function interpolate(text: string, vars?: any[] | Record<string, any>): string {
  if (!vars) return text;
  return text.replace(/\{\{\s*(\d+|[a-zA-Z_][\w]*)\s*\}\}/g, (_m, k) => {
    const v = Array.isArray(vars) ? vars[Number(k)] : vars[k];
    return v == null ? "" : String(v);
  });
}

/**
 * ترجمهٔ یک متن دری. اگر ترجمه موجود نباشد، متن اصلی برمی‌گردد؛
 * بنابراین UI هرگز خالی یا کلید فنی نشان نمی‌دهد.
 */
export function t(key: string, vars?: any[] | Record<string, any>): string {
  const source = String(key ?? "");
  if (current === "fa") return interpolate(source, vars);
  const entry = DICT[normalizeKey(source)];
  const out = current === "en" ? entry?.en : entry?.ps;
  return interpolate(out || source, vars);
}

export function hasTranslation(key: string, l: Lang = current): boolean {
  if (l === "fa") return true;
  const e = DICT[normalizeKey(key)];
  return !!(l === "en" ? e?.en : e?.ps);
}

export function translationStats(): { total: number; en: number; ps: number } {
  const keys = Object.keys(DICT);
  let en = 0, ps = 0;
  for (const k of keys) { if (DICT[k].en) en++; if (DICT[k].ps) ps++; }
  return { total: keys.length, en, ps };
}

export function subscribeLanguage(fn: (l: Lang) => void): () => void {
  listeners.add(fn);
  return () => { listeners.delete(fn); };
}

export function useI18n() {
  const [lang, setLangState] = useState<Lang>(current);
  useEffect(() => subscribeLanguage(setLangState), []);
  return {
    lang,
    dir: langMeta(lang).dir,
    meta: langMeta(lang),
    setLang: (l: Lang) => setLang(l),
    t,
  };
}
