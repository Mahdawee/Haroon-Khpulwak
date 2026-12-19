// منطق خالص لیست ثبت انتقالات: افزایش نمبر + گروه‌بندی + جمع‌فرعی ارزی
// وابسته به هیچ کتابخانه‌ای نیست — مستقیماً در تست‌های گرهی هم لود می‌شود.
(function (w) {
  'use strict';
  // آخرین دنباله رقمی یک نمبر را +۱ می‌کند و پیشوند و صفرهای جلو را حفظ می‌کند (T-009→T-010)
  function bump(v) {
    const s = String(v == null ? '' : v).trim();
    const m = s.match(/^(.*?)(\d+)$/);
    if (!m) return s;
    return m[1] + String(parseInt(m[2], 10) + 1).padStart(m[2].length, '0');
  }
  // rows را بر اساس کلید (از: from_account | به: to_account | ارز: currency)گروه می‌کند؛
  // ترتیب ظهور گروه‌ها و ترتیب اقلام درون هر گروه مثل ترتیب کلی حفظ می‌شود.
  // naming(id,row) عنوان نمایشی هر گروه را می‌سازد.
  function group(rows, key, naming) {
    const list = Array.isArray(rows) ? rows : [];
    if (!key) return [{ id: '', name: '', rows: list.slice() }];
    const map = {}, order = [];
    list.forEach(function (r, i) {
      const k = String(r[key] == null ? '' : r[key]);
      if (!map[k]) { map[k] = { id: k, name: naming ? naming(k, r) : k, rows: [] }; order.push(k); }
      map[k].rows.push(r);
    });
    return order.map(function (k) { return map[k]; });
  }
  // جمع‌فرعی هر ارز یک لیست (مبلغ + کمیشن برد + کمیشن رسید) — در همان ارز معامله.
  function subtotals(rows) {
    const m = {};
    (rows || []).forEach(function (r) {
      const c = String(r.currency == null ? '' : r.currency);
      const a = m[c] = m[c] || { amount: 0, from_comm: 0, to_comm: 0 };
      a.amount += (+r.amount || 0);
      a.from_comm += (+r.from_comm || 0);
      a.to_comm += (+r.to_comm || 0);
    });
    return m;
  }
  w.TransNum = { bump: bump, group: group, subtotals: subtotals };
})(typeof window !== 'undefined' ? window : globalThis);
