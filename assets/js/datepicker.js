/* =====================================================================
 * SARAFI datepicker — تقویم شمسى / قمری / میلادی (آفلاین، بدون وابستگی)
 * - نوع تقویم از تنظیمات سیستم (window.SARAFI_CAL.type) می‌آید
 * - همه input[type=date] ها به نمایش همان تقویم تبدیل می‌شوند؛
 *   مقدار ارسالی به سرور همیشه میلادی YYYY-MM-DD می‌ماند (بدون تغییر بک‌اند)
 * - تبدیل‌ها دقیقاً همان الگوریتم‌های سمت سرور است (lib/jalali.php و lib/datex.php)
 *   + معکوس‌های تأییدشده با ۱۸٬۶۲۸ تاریخ (۱۹۹۰ تا ۲۰۴۰، بدون خطا)
 * ===================================================================== */
(function () {
  'use strict';

  var CFG = window.SARAFI_CAL || {};
  var TYPE = (CFG.type === 'qamari' || CFG.type === 'miladi') ? CFG.type : 'shamsi';

  var LANG = (document.documentElement.getAttribute('lang') || 'fa').toLowerCase();
  if (LANG !== 'ps' && LANG !== 'en') LANG = 'fa';

  var MONTHS = {
    miladi: LANG === 'en'
      ? ['January','February','March','April','May','June','July','August','September','October','November','December']
      : ['جنوری','فبروری','مارچ','اپریل','می','جون','جولای','آگست','سپتمبر','اکتوبر','نومبر','دسمبر'],
    shamsi: (CFG.shamsi && CFG.shamsi.length === 12) ? CFG.shamsi
      : ['حمل','ثور','جوزا','سرطان','اسد','سنبله','میزان','عقرب','قوس','جدی','دلو','حوت'],
    qamari: (CFG.hijri && CFG.hijri.length === 12) ? CFG.hijri
      : ['محرم','صفر','ربیع‌الاول','ربیع‌الثانی','جمادی‌الاول','جمادی‌الثانی','رجب','شعبان','رمضان','شوال','ذی‌القعده','ذی‌الحجه']
  };
  var WD = {
    fa: ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'],
    ps: ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'],
    en: ['Sa', 'Su', 'Mo', 'Tu', 'We', 'Th', 'Fr']
  }[LANG];
  var LBL = {
    fa: { today: 'امروز', clear: 'پاک', close: 'بستن', calendar: 'تقویم میلادی', prev: 'ماه قبل', next: 'ماه بعد', month: 'ماه', year: 'سال', invalid: 'تاریخ معتبر و در محدوده وارد کنید' },
    ps: { today: 'نن', clear: 'پاک', close: 'تړل', calendar: 'میلادي کلیزه', prev: 'تېره میاشت', next: 'راتلونکې میاشت', month: 'میاشت', year: 'کال', invalid: 'سمه نېټه ولیکئ' },
    en: { today: 'Today', clear: 'Clear', close: 'Close', calendar: 'Gregorian calendar', prev: 'Previous month', next: 'Next month', month: 'Month', year: 'Year', invalid: 'Enter a valid date within the allowed range' }
  }[LANG];

  // ---------------- تبدیل‌ها (پورت دقیق PHP + معکوس‌های تست‌شده) ----------------
  function g2j(gy, gm, gd) {
    var g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    var gy2 = (gm > 2) ? (gy + 1) : gy;
    var days = 355666 + 365 * gy + Math.floor((gy2 + 3) / 4) - Math.floor((gy2 + 99) / 100)
      + Math.floor((gy2 + 399) / 400) + gd + g_d_m[gm - 1];
    var jy = -1595 + 33 * Math.floor(days / 12053); days %= 12053;
    jy += 4 * Math.floor(days / 1461); days %= 1461;
    if (days > 365) { jy += Math.floor((days - 1) / 365); days = (days - 1) % 365; }
    var jm = (days < 186) ? 1 + Math.floor(days / 31) : 7 + Math.floor((days - 186) / 30);
    var jd = 1 + ((days < 186) ? (days % 31) : ((days - 186) % 30));
    return [jy, jm, jd];
  }
  function j2g(jy, jm, jd) {
    jy += 1595;
    var days = -355668 + (365 * jy) + Math.floor(jy / 33) * 8 + Math.floor(((jy % 33) + 3) / 4)
      + jd + ((jm < 7) ? (jm - 1) * 31 : ((jm - 7) * 30) + 186);
    var gy = 400 * Math.floor(days / 146097); days %= 146097;
    var leap = true;
    if (days > 36524) {
      days--; gy += 100 * Math.floor(days / 36524); days %= 36524;
      if (days >= 365) days++; else leap = false;
    }
    gy += 4 * Math.floor(days / 1461); days %= 1461;
    if (days > 365) { gy += Math.floor((days - 1) / 365); days = (days - 1) % 365; leap = false; }
    var gd = days + 1;
    var sal = [0, 31, (leap ? 29 : 28), 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    var gm = 0;
    while (gm < 13 && gd > sal[gm]) { gd -= sal[gm]; gm++; }
    return [gy, gm, gd];
  }
  function g2jd(y, m, d) {
    if (m <= 2) { y--; m += 12; }
    var a = Math.floor(y / 100), b = 2 - a + Math.floor(a / 4);
    return Math.floor(365.25 * (y + 4716)) + Math.floor(30.6001 * (m + 1)) + d + b - 1524;
  }
  function jd2h(jd) {
    var l = jd - 1948440 + 10632;
    var n = Math.floor((l - 1) / 10631);
    l = l - 10631 * n + 354;
    var j = Math.floor((10985 - l) / 5316) * Math.floor((50 * l) / 17719)
      + Math.floor(l / 5670) * Math.floor((43 * l) / 15238);
    l = l - Math.floor((30 - j) / 15) * Math.floor((17719 * j) / 50)
      - Math.floor(j / 16) * Math.floor((15238 * j) / 43) + 29;
    var hm = Math.floor((24 * l) / 709);
    var hd = l - Math.floor((709 * hm) / 24);
    var hy = 30 * n + j - 30;
    return [hy, hm, hd];
  }
  function h2jd(hy, hm, hd) {
    return hd + Math.ceil(29.5 * (hm - 1)) + (hy - 1) * 354 + Math.floor((3 + 11 * hy) / 30) + 1948439;
  }
  function jd2g(jd) {
    var l = jd + 68569, n = Math.floor(4 * l / 146097);
    l = l - Math.floor((146097 * n + 3) / 4);
    var i = Math.floor(4000 * (l + 1) / 1461001);
    l = l - Math.floor(1461 * i / 4) + 31;
    var j = Math.floor(80 * l / 2447);
    var d = l - Math.floor(2447 * j / 80); l = Math.floor(j / 11);
    return [100 * (n - 49) + i + l, j + 2 - 12 * l, d];
  }
  function g2h(y, m, d) { return jd2h(g2jd(y, m, d)); }
  function h2g(hy, hm, hd) { return jd2g(h2jd(hy, hm, hd)); }

  // طول ماه شمسی — اسفند از اختلاف واقعی اول فروردین‌ها (کبیسه دقیق، بدون فرمول حدسی)
  function jLen(jy, jm) {
    if (jm <= 6) return 31;
    if (jm <= 11) return 30;
    var a = j2g(jy, 1, 1), b = j2g(jy + 1, 1, 1);
    return Math.round((Date.UTC(b[0], b[1] - 1, b[2]) - Date.UTC(a[0], a[1] - 1, a[2])) / 864e5) - 336;
  }
  // طول ماه قمری (جدولی/حسابی — همان مبنای سرور)
  function hLen(hy, hm) {
    if (hm === 12) return (((11 * hy + 14) % 30) < 11) ? 30 : 29;
    return (hm % 2 === 1) ? 30 : 29;
  }
  function mLen(y, m) {
    if (TYPE === 'miladi') {
      if (m === 2) return (y % 4 === 0 && (y % 100 !== 0 || y % 400 === 0)) ? 29 : 28;
      return [4,6,9,11].indexOf(m) >= 0 ? 30 : 31;
    }
    return TYPE === 'qamari' ? hLen(y, m) : jLen(y, m);
  }
  function fromGreg(y, m, d) { if (TYPE === 'miladi') return [y, m, d]; return TYPE === 'qamari' ? g2h(y, m, d) : g2j(y, m, d); }
  function toGreg(y, m, d) { if (TYPE === 'miladi') return [y, m, d]; return TYPE === 'qamari' ? h2g(y, m, d) : j2g(y, m, d); }
  // روز هفته با شروع شنبه: 0=شنبه … 6=جمعه
  function weekdaySat0(y, m, d) { return (g2jd(y, m, d) + 2) % 7; }

  function pad(n) { n = parseInt(n, 10); return (n < 10 ? '0' : '') + n; }
  function parseGreg(s) {
    var m = /^(\d{4})-(\d{1,2})-(\d{1,2})$/.exec(String(s || '').trim());
    if (!m) return null;
    var y = +m[1], mo = +m[2], d = +m[3];
    if (mo < 1 || mo > 12 || d < 1 || d > 31) return null;
    var t = new Date(Date.UTC(y, mo - 1, d));
    if (t.getUTCFullYear() !== y || t.getUTCMonth() + 1 !== mo || t.getUTCDate() !== d) return null;
    return [y, mo, d];
  }
  function fmtLocal(y, m, d) {
    var l = fromGreg(y, m, d);
    var sep = TYPE === 'miladi' ? '-' : '/';
    return String(l[0]).padStart(4, '0') + sep + pad(l[1]) + sep + pad(l[2]);
  }
  // ورودی دستی کاربر (YYYY/MM/DD یا YYYY-MM-DD یا DD-MM-YYYY) در تقویم فعال → میلادی
  function parseLocal(s) {
    var parts = String(s || '').trim().replace(/[۰-۹]/g, function (ch) {
      return String('۰۱۲۳۴۵۶۷۸۹'.indexOf(ch));
    }).split(/[\/\.\-\s]+/);
    if (parts.length !== 3) return null;
    var y, m, d;
    if (parts[0].length === 4) { y = +parts[0]; m = +parts[1]; d = +parts[2]; }
    else if (parts[2].length === 4) { d = +parts[0]; m = +parts[1]; y = +parts[2]; }
    else return null;
    if (!Number.isInteger(y) || !Number.isInteger(m) || !Number.isInteger(d) || y < 100 || y > 9999 || m < 1 || m > 12 || d < 1 || d > mLen(y, m)) return null;
    return toGreg(y, m, d);
  }

  // ---------------- پاپ‌آپ تقویم ----------------
  var pop = null, curInput = null, curHidden = null, viewY = 0, viewM = 0, selG = null, restoringFocus = false;

  function faDigits(s) { return s; } // ارقام لاتین (تایپ آسان + هماهنگ با نمایش عددی سرور)

  function buildPop() {
    pop = document.createElement('div');
    pop.id = 'sarafiDp';
    pop.className = 'sarafi-dp' + (TYPE === 'miladi' ? ' sdp-miladi' : '');
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-label', TYPE === 'miladi' ? LBL.calendar : LBL.month);
    pop.setAttribute('hidden', '');
    pop.innerHTML =
      (TYPE === 'miladi' ? '<div class="sdp-caption">' + LBL.calendar + '</div>' : '') +
      '<div class="sdp-head">' +
        '<button type="button" class="sdp-nav" data-nav="-1" title="‹">‹</button>' +
        '<select data-month data-own="1"></select>' +
        '<select data-year data-own="1"></select>' +
        '<button type="button" class="sdp-nav" data-nav="1" title="›">›</button>' +
      '</div>' +
      '<div class="sdp-week"></div>' +
      '<div class="sdp-grid"></div>' +
      '<div class="sdp-foot">' +
        '<button type="button" data-today></button>' +
        '<button type="button" data-clear></button>' +
        '<button type="button" data-close></button>' +
      '</div>';
    document.body.appendChild(pop);

    pop.querySelector('[data-nav="-1"]').setAttribute('aria-label', LBL.prev);
    pop.querySelector('[data-nav="-1"]').title = LBL.prev;
    pop.querySelector('[data-nav="1"]').setAttribute('aria-label', LBL.next);
    pop.querySelector('[data-nav="1"]').title = LBL.next;
    pop.querySelector('[data-month]').setAttribute('aria-label', LBL.month);
    pop.querySelector('[data-year]').setAttribute('aria-label', LBL.year);
    var wk = pop.querySelector('.sdp-week');
    WD.forEach(function (w) { var s = document.createElement('span'); s.textContent = w; wk.appendChild(s); });
    pop.querySelector('[data-today]').textContent = LBL.today;
    pop.querySelector('[data-clear]').textContent = LBL.clear;
    pop.querySelector('[data-close]').textContent = LBL.close;

    var msel = pop.querySelector('[data-month]');
    MONTHS[TYPE].forEach(function (name, i) {
      var o = document.createElement('option');
      o.value = String(i + 1); o.textContent = name; msel.appendChild(o);
    });

    pop.addEventListener('click', function (e) {
      var t = e.target;
      if (t.hasAttribute('data-nav')) { moveMonth(parseInt(t.getAttribute('data-nav'), 10)); return; }
      if (t.hasAttribute('data-today')) { pickToday(); return; }
      if (t.hasAttribute('data-clear')) { pickClear(); return; }
      if (t.hasAttribute('data-close')) { close(true); return; }
      if (t.classList && t.classList.contains('sdp-day') && !t.disabled) {
        selectDay(parseInt(t.getAttribute('data-d'), 10));
      }
    });
    msel.addEventListener('change', function () { viewM = +msel.value; render(); });
    pop.querySelector('[data-year]').addEventListener('change', function () {
      viewY = +pop.querySelector('[data-year]').value; render();
    });
    document.addEventListener('pointerdown', function (e) {
      if (!pop.hasAttribute('hidden') && !pop.contains(e.target) && e.target !== curInput) close();
    }, true);
    document.addEventListener('keydown', function (e) {
      if (!curInput) return;
      if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); close(true); }
    }, true); // Escape closes the calendar, not its containing Bootstrap modal
    pop.addEventListener('keydown', function (e) {
      if (!e.target.classList.contains('sdp-day')) return;
      var delta = {ArrowLeft: LANG === 'en' ? -1 : 1, ArrowRight: LANG === 'en' ? 1 : -1, ArrowUp: -7, ArrowDown: 7}[e.key];
      if (!delta) return;
      e.preventDefault();
      var day = +e.target.getAttribute('data-d') + delta;
      if (day < 1) { moveMonth(-1); day += mLen(viewY, viewM); }
      else if (day > mLen(viewY, viewM)) { day -= mLen(viewY, viewM); moveMonth(1); }
      var next = pop.querySelector('[data-d="' + day + '"]');
      if (next && !next.disabled) next.focus();
    });
    document.addEventListener('focusin', function (e) {
      if (curInput && e.target !== curInput && !pop.contains(e.target)) close();
    });
    window.addEventListener('scroll', function (e) { if (!(e.target instanceof Node) || !pop.contains(e.target)) close(); }, true);
    window.addEventListener('resize', function () { close(); });
  }

  function yearRange() {
    var c = viewY;
    if (TYPE === 'miladi') return [Math.max(100, c - 100), Math.min(9999, c + 30)];
    if (TYPE === 'qamari') return [Math.min(c - 30, 1410), Math.max(c + 30, 1490)];
    return [Math.min(c - 40, 1350), Math.max(c + 30, 1470)];
  }

  function render() {
    if (!pop) buildPop();
    var ysel = pop.querySelector('[data-year]');
    var r = yearRange(), h = '';
    if (ysel.dataset.range !== r.join(':')) {
      for (var y = r[0]; y <= r[1]; y++) h += '<option value="' + y + '"' + (y === viewY ? ' selected' : '') + '>' + faDigits(String(y)) + '</option>';
      ysel.innerHTML = h; ysel.dataset.range = r.join(':');
    }
    ysel.value = String(viewY);
    pop.querySelector('[data-month]').value = String(viewM);

    var grid = pop.querySelector('.sdp-grid');
    grid.innerHTML = '';
    var firstG = toGreg(viewY, viewM, 1);
    var off = weekdaySat0(firstG[0], firstG[1], firstG[2]);
    for (var i = 0; i < off; i++) {
      var b = document.createElement('span'); b.className = 'sdp-blank'; grid.appendChild(b);
    }
    var now = new Date();
    var tG = [now.getFullYear(), now.getMonth() + 1, now.getDate()];
    pop.querySelector('[data-today]').disabled = !inRange(tG, curHidden);
    var len = mLen(viewY, viewM);
    for (var d = 1; d <= len; d++) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'sdp-day';
      btn.textContent = faDigits(String(d));
      btn.setAttribute('data-d', String(d));
      var g = toGreg(viewY, viewM, d);
      if (g[0] === tG[0] && g[1] === tG[1] && g[2] === tG[2]) btn.classList.add('today');
      if (selG && g[0] === selG[0] && g[1] === selG[1] && g[2] === selG[2]) btn.classList.add('sel');
      btn.setAttribute('aria-label', fmtLocal(g[0], g[1], g[2]));
      btn.setAttribute('aria-pressed', btn.classList.contains('sel') ? 'true' : 'false');
      if (btn.classList.contains('today')) btn.setAttribute('aria-current', 'date');
      btn.disabled = !inRange(g, curHidden);
      grid.appendChild(btn);
    }
  }

  function place() {
    if (!curInput) return;
    pop.removeAttribute('hidden');
    var r = curInput.getBoundingClientRect();
    var pw = pop.offsetWidth || 304, ph = pop.offsetHeight || 350;
    var left = Math.max(8, Math.min(r.left, window.innerWidth - pw - 8));
    var top = r.bottom + 6;
    if (top + ph > window.innerHeight - 8) top = Math.max(8, r.top - ph - 6);
    pop.style.left = left + 'px';
    pop.style.top = top + 'px';
  }

  function openFor(vis, hid) {
    if (restoringFocus || vis.disabled || vis.readOnly) return;
    if (curInput === vis && pop && !pop.hidden) return; // focus + click: render only once
    if (!pop) buildPop();
    // Keep keyboard focus inside Bootstrap's modal focus trap.
    var host = vis.closest('.modal') || document.body;
    if (pop.parentNode !== host) host.appendChild(pop);
    if (curInput) curInput.setAttribute('aria-expanded', 'false');
    vis.setAttribute('aria-expanded', 'true');
    curInput = vis; curHidden = hid;
    selG = parseGreg(hid.value);
    var base;
    if (selG) base = fromGreg(selG[0], selG[1], selG[2]);
    else { var n = new Date(); base = fromGreg(n.getFullYear(), n.getMonth() + 1, n.getDate()); }
    viewY = base[0]; viewM = base[1];
    render();
    place();
  }
  function close(restore) {
    var input = curInput;
    if (pop) pop.setAttribute('hidden', '');
    if (input) input.setAttribute('aria-expanded', 'false');
    curInput = null; curHidden = null;
    if (restore && input) { restoringFocus = true; input.focus({preventScroll:true}); restoringFocus = false; }
  }
  function inRange(g, hid) {
    var iso = String(g[0]).padStart(4, '0') + '-' + pad(g[1]) + '-' + pad(g[2]);
    return !hid || ((!hid.min || iso >= hid.min) && (!hid.max || iso <= hid.max));
  }
  function moveMonth(d) {
    viewM += d;
    if (viewM < 1) { viewM = 12; viewY--; }
    if (viewM > 12) { viewM = 1; viewY++; }
    if (TYPE === 'miladi') viewY = Math.max(100, Math.min(9999, viewY));
    render();
  }
  function commit(g) {
    if (!curHidden || !curInput || !inRange(g, curHidden)) return;
    curInput.setCustomValidity('');
    curHidden.value = String(g[0]).padStart(4, '0') + '-' + pad(g[1]) + '-' + pad(g[2]);
    curInput.value = fmtLocal(g[0], g[1], g[2]);
    curInput.classList.remove('sdp-invalid');
    selG = g;
    fireChange(curHidden);
  }
  function selectDay(d) {
    var g = toGreg(viewY, viewM, d);
    commit(g);
    close(true);
  }
  function pickToday() {
    var n = new Date();
    var g = [n.getFullYear(), n.getMonth() + 1, n.getDate()];
    var l = fromGreg(g[0], g[1], g[2]);
    viewY = l[0]; viewM = l[1];
    if (!inRange(g, curHidden)) return;
    commit(g);
    close(true);
  }
  function pickClear() {
    if (!curHidden || !curInput) return;
    curHidden.value = '';
    curInput.value = '';
    curInput.classList.remove('sdp-invalid');
    selG = null;
    fireChange(curHidden);
    curInput.setCustomValidity('');
    close(true);
  }
  function fireChange(el) {
    try {
      el.dispatchEvent(new Event('change', { bubbles: true }));
    } catch (e) { /* ignore */ }
  }

  // ---------------- اتصال به input ها ----------------
  function syncVisible(hid, vis) {
    var g = parseGreg(hid.value);
    vis.value = g ? fmtLocal(g[0], g[1], g[2]) : '';
    vis.classList.remove('sdp-invalid');
    vis.setCustomValidity('');
  }

  function convert(input) {
    if (input.dataset.dpDone === '1') return;
    input.dataset.dpDone = '1';

    var hid = document.createElement('input');
    hid.type = 'hidden';
    hid.name = input.getAttribute('name') || '';
    var initialValue = input.defaultValue || '';
    hid.defaultValue = initialValue;
    hid.value = input.value || '';
    hid.min = input.min || ''; hid.max = input.max || '';
    if (input.hasAttribute('form')) hid.setAttribute('form', input.getAttribute('form'));
    hid.setAttribute('data-dp-hidden', '1');

    var vis = document.createElement('input');
    vis.type = 'text';
    vis.className = input.className || 'form-control';
    vis.setAttribute('autocomplete', 'off');
    vis.setAttribute('inputmode', 'numeric');
    vis.setAttribute('placeholder', TYPE === 'miladi' ? 'YYYY-MM-DD' : (TYPE === 'qamari' ? '1447/02/15' : '1405/06/28'));
    vis.setAttribute('aria-haspopup', 'dialog');
    vis.setAttribute('aria-controls', 'sarafiDp');
    vis.setAttribute('aria-expanded', 'false');
    if (TYPE === 'miladi') vis.classList.add('sdp-miladi-input');
    ['readonly','aria-label','aria-labelledby','aria-describedby','form','tabindex'].forEach(function (attr) {
      if (input.hasAttribute(attr)) vis.setAttribute(attr, input.getAttribute(attr));
    });
    vis.setAttribute('data-dp-visible', '1');
    if (input.hasAttribute('required')) vis.setAttribute('required', '');
    if (input.hasAttribute('disabled')) { vis.setAttribute('disabled', ''); hid.setAttribute('disabled', ''); }
    if (input.id) vis.id = input.id;

    syncVisible(hid, vis);
    vis.defaultValue = vis.value;

    input.parentNode.insertBefore(vis, input);
    input.parentNode.insertBefore(hid, input);
    input.parentNode.removeChild(input);

    if (!vis.hasAttribute('disabled') && !vis.hasAttribute('readonly')) {
      vis.addEventListener('focus', function () { openFor(vis, hid); });
      vis.addEventListener('click', function () { openFor(vis, hid); });
    }
    vis.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown' && !vis.disabled && !vis.readOnly) {
        e.preventDefault(); openFor(vis, hid);
        if (!pop || pop.hidden) return;
        var day = pop.querySelector('.sdp-day.sel:not(:disabled)') || pop.querySelector('.sdp-day:not(:disabled)');
        if (day) day.focus();
      }
    });
    if (vis.form) vis.form.addEventListener('reset', function () {
      close(); setTimeout(function () { hid.value = initialValue; syncVisible(hid, vis); }, 0);
    });
    // تایپ دستی → اعتبارسنجی و ثبت
    vis.addEventListener('change', function () {
      var t = vis.value.trim();
      if (t === '') { hid.value = ''; selG = null; vis.classList.remove('sdp-invalid'); vis.setCustomValidity(''); fireChange(hid); return; }
      var g = parseLocal(t);
      if (!g || !inRange(g, hid)) {
        vis.classList.add('sdp-invalid');
        vis.setCustomValidity(LBL.invalid);
        return;
      }
      vis.setCustomValidity('');
      hid.value = String(g[0]).padStart(4, '0') + '-' + pad(g[1]) + '-' + pad(g[2]);
      vis.value = fmtLocal(g[0], g[1], g[2]);
      vis.classList.remove('sdp-invalid');
      selG = g;
      fireChange(hid);
    });
    // ست شدن برنامه‌نویسی‌شده مقدار میلادی (مثل ویرایش تبادله) → به‌روزرسانی نمایش
    var onHiddenChange = function () {
      if (document.activeElement === vis && vis.value !== '') return; // وسط تایپ کاربر دخالت نکن
      syncVisible(hid, vis);
    };
    hid.addEventListener('change', onHiddenChange);
    if (window.jQuery) { try { window.jQuery(hid).on('change', onHiddenChange); } catch (e) {} }
  }

  function refresh(root) {
    (root || document).querySelectorAll('input[type="date"]').forEach(convert);
  }

  window.SarafiDatepicker = { refresh: refresh, type: TYPE };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { refresh(document); });
  } else {
    refresh(document);
  }
})();
