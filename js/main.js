/**
 * NovaWeb Studios — site interactions
 */
(function () {
  "use strict";

  const qs = (sel, root = document) => root.querySelector(sel);
  const qsa = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  /* --- Page loader --- */
  function hideLoader() {
    const loader = qs("#pageLoader");
    const body = document.body;
    if (!loader || !body) return;
    loader.classList.add("is-done");
    body.classList.remove("page-loading");
  }

  function scheduleHideLoader(delay) {
    window.setTimeout(hideLoader, delay);
  }

  /* Hide as soon as DOM is ready — do not wait for window "load" (fonts/images can block Simple Browser forever). */
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => scheduleHideLoader(120), { once: true });
  } else {
    scheduleHideLoader(80);
  }
  window.addEventListener("load", () => scheduleHideLoader(40));
  scheduleHideLoader(2200);

  /* --- Sticky header shadow --- */
  const header = qs("#siteHeader");
  function onScrollHeader() {
    if (!header) return;
    header.classList.toggle("is-scrolled", window.scrollY > 8);
  }
  window.addEventListener("scroll", onScrollHeader, { passive: true });
  onScrollHeader();

  /* --- Mobile nav --- */
  const nav = qs("#mainNav");
  const toggle = qs("#navToggle");
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!open));
      nav.classList.toggle("is-open", !open);
    });
    nav.querySelectorAll("a").forEach((a) => {
      a.addEventListener("click", () => {
        toggle.setAttribute("aria-expanded", "false");
        nav.classList.remove("is-open");
      });
    });
  }

  /* --- Smooth in-page anchors --- */
  qsa('a[href^="#"]').forEach((link) => {
    link.addEventListener("click", (e) => {
      const id = link.getAttribute("href");
      if (!id || id === "#") return;
      const target = document.querySelector(id);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  });

  /* --- Scroll reveal --- */
  const revealEls = qsa(".reveal");
  if ("IntersectionObserver" in window && revealEls.length) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((en) => {
          if (en.isIntersecting) {
            en.target.classList.add("is-visible");
            io.unobserve(en.target);
          }
        });
      },
      { rootMargin: "0px 0px -8% 0px", threshold: 0.08 }
    );
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add("is-visible"));
  }

  /* --- Back to top --- */
  const backTop = qs("#backTop");
  function toggleBackTop() {
    if (!backTop) return;
    backTop.classList.toggle("is-visible", window.scrollY > 500);
  }
  window.addEventListener("scroll", toggleBackTop, { passive: true });
  toggleBackTop();
  backTop?.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  /* --- Toasts --- */
  const host = qs("#toastHost");
  function showToast(message, type) {
    if (!host || !message) return;
    const t = document.createElement("div");
    t.className = "toast toast--" + (type || "success");
    t.textContent = message;
    host.appendChild(t);
    window.setTimeout(() => {
      t.style.opacity = "0";
      t.style.transform = "translateY(6px)";
      window.setTimeout(() => t.remove(), 320);
    }, 4200);
  }

  window.showToast = showToast;

  const flash = window.__INITIAL_FLASH;
  if (flash && flash.message) {
    window.setTimeout(() => showToast(flash.message, flash.type || "success"), 500);
  }

  const qp = new URLSearchParams(window.location.search);
  if (qp.get("sent") === "1") {
    window.setTimeout(() => showToast("Thanks! Your message has been received.", "success"), 400);
    try {
      window.history.replaceState({}, "", window.location.pathname + window.location.hash);
    } catch (_) {}
  }
  if (qp.get("err") === "1") {
    window.setTimeout(() => showToast("Please check your fields and try again.", "error"), 400);
    try {
      window.history.replaceState({}, "", window.location.pathname + window.location.hash);
    } catch (_) {}
  }
  if (qp.get("applied") === "1") {
    window.setTimeout(() => showToast("Application received. We will be in touch soon!", "success"), 400);
    try {
      window.history.replaceState({}, "", window.location.pathname + window.location.hash);
    } catch (_) {}
  }
  if (qp.get("applyerr") === "1") {
    window.setTimeout(() => showToast("Could not submit application. Check file type and size.", "error"), 400);
    try {
      window.history.replaceState({}, "", window.location.pathname + window.location.hash);
    } catch (_) {}
  }

  /* --- Form subtle animation on focus --- */
  qsa(".form-card .input, .form-card .textarea, .form-card .select").forEach((el) => {
    el.addEventListener("focus", () => el.closest(".field")?.classList.add("is-focused"));
    el.addEventListener("blur", () => el.closest(".field")?.classList.remove("is-focused"));
  });

  /* --- Stat counters (home) --- */
  function animateValue(el, target, suffix) {
    const duration = 1400;
    const start = performance.now();
    const from = 0;
    function frame(now) {
      const p = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - p, 3);
      const val = Math.floor(from + (target - from) * eased);
      el.textContent = val + (suffix || "");
      if (p < 1) requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }

  qsa("[data-count]").forEach((el) => {
    const target = parseInt(el.getAttribute("data-count") || "0", 10);
    const suffix = el.getAttribute("data-suffix") || "";
    if (!target || !("IntersectionObserver" in window)) {
      el.textContent = target + suffix;
      return;
    }
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((en) => {
          if (en.isIntersecting) {
            animateValue(el, target, suffix);
            io.disconnect();
          }
        });
      },
      { threshold: 0.4 }
    );
    io.observe(el);
  });

  /* --- Parallax tilt on hero card (mouse) --- */
  const heroCard = qs("[data-tilt]");
  if (heroCard && window.matchMedia("(pointer:fine)").matches) {
    heroCard.addEventListener("mousemove", (e) => {
      const r = heroCard.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      heroCard.style.transform =
        "perspective(900px) rotateY(" + x * 10 + "deg) rotateX(" + -y * 8 + "deg) translateY(-4px)";
    });
    heroCard.addEventListener("mouseleave", () => {
      heroCard.style.transform = "";
    });
  }
  /* --- Spotlight on glass cards --- */
  document.querySelectorAll(".glass-card, .hero-card").forEach((card) => {
    card.addEventListener(
      "mousemove",
      (e) => {
        const r = card.getBoundingClientRect();
        card.style.setProperty("--mx", `${e.clientX - r.left}px`);
        card.style.setProperty("--my", `${e.clientY - r.top}px`);
      },
      { passive: true }
    );
  });
})();
