// @vitest-environment jsdom
import { afterEach, describe, expect, it } from "vitest";
import { LANGS, setLang, t, translationStats, hasTranslation } from "../src/i18n/runtime";

describe("موتور زبان سه‌زبانه", () => {
  afterEach(() => setLang("fa"));

  it("دیکشنری برای هر دو زبان پشتو و انگلیسی کامل است", () => {
    const s = translationStats();
    expect(s.total).toBeGreaterThan(500);
    expect(s.en).toBe(s.total);
    expect(s.ps).toBe(s.total);
  });

  it("متن دری به پشتو و انگلیسی ترجمه می‌شود و به دری برمی‌گردد", () => {
    setLang("en");
    expect(t("نام")).toBe("Name");
    setLang("ps");
    expect(t("نام")).toBe("نوم");
    setLang("fa");
    expect(t("نام")).toBe("نام");
  });

  it("متغیرهای {{0}} و {{name}} در هر سه زبان جای‌گذاری می‌شوند", () => {
    for (const l of LANGS) {
      setLang(l.id);
      expect(t("{{0}} سند ثبت شد", [7])).toContain("7");
      expect(t("خوش آمدید {{name}}", { name: "احمد" })).toContain("احمد");
    }
  });

  it("کلید بدون ترجمه، متن اصلی را نشان می‌دهد نه کلید خام", () => {
    setLang("en");
    expect(t("این عبارت در دیکشنری نیست")).toBe("این عبارت در دیکشنری نیست");
    expect(hasTranslation("این عبارت در دیکشنری نیست")).toBe(false);
  });

  it("جهت و زبان سند با تغییر زبان عوض می‌شود", () => {
    setLang("en");
    expect(document.documentElement.dir).toBe("ltr");
    expect(document.documentElement.lang).toBe("en");
    setLang("ps");
    expect(document.documentElement.dir).toBe("rtl");
    expect(document.documentElement.lang).toBe("ps-AF");
  });
});
