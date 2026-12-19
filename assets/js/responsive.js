/* SARAFI responsive helpers — additive only, no logic changes */
(function () {
  "use strict";

  function sidebar() { return document.getElementById("sidebar"); }
  function backdrop() { return document.querySelector(".sidebar-backdrop"); }

  function openBackdrop() {
    if (backdrop() || !sidebar() || !sidebar().classList.contains("show")) return;
    var b = document.createElement("div");
    b.className = "sidebar-backdrop";
    b.addEventListener("click", closeSidebar);
    document.body.appendChild(b);
  }
  function removeBackdrop() {
    var b = backdrop();
    if (b && b.parentNode) b.parentNode.removeChild(b);
  }
  function closeSidebar() {
    var s = sidebar();
    if (s) s.classList.remove("show");
    removeBackdrop();
  }

  document.addEventListener("click", function (e) {
    var t = e.target && e.target.closest ? e.target.closest("#sidebarToggle") : null;
    if (t) {
      // بعد از toggle شدن توسط app.js، بک‌دراپ را همگام کن
      setTimeout(function () {
        if (sidebar() && sidebar().classList.contains("show")) openBackdrop();
        else removeBackdrop();
      }, 30);
      return;
    }
    // کلیک روی لینک منو در موبایل/تبلت => بستن سایدبار (فقط زیر 992px)
    var nav = e.target && e.target.closest ? e.target.closest(".sidebar .menu a") : null;
    if (nav && window.innerWidth <= 992) {
      // اگر ساب‌منو است (href="#") نبند، فقط لینک واقعی
      var href = nav.getAttribute("href") || "";
      if (href && href !== "#") closeSidebar();
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeSidebar();
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > 992) removeBackdrop();
  });
})();
