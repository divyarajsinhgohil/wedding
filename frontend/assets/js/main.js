/* WedEase front-end interactions (no dependencies). */
(function () {
  "use strict";

  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));
  const body = document.body;
  const inr = (n) => "₹" + Math.round(n).toLocaleString("en-IN");

  /* Header shadow on scroll */
  const header = $("#siteHeader");
  if (header) {
    const onScroll = () => header.classList.toggle("scrolled", window.scrollY > 8);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* Mobile nav */
  const navToggle = $("[data-nav-toggle]");
  const mobileNav = $("#mobileNav");
  if (navToggle && mobileNav) {
    navToggle.addEventListener("click", () => {
      const open = mobileNav.classList.toggle("open");
      navToggle.setAttribute("aria-expanded", String(open));
      navToggle.innerHTML = open ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
    });
  }

  /* Overlays: filters drawer, customer sidebar, side drawer */
  const closeOverlays = () => body.classList.remove("filters-open", "sidebar-open", "drawer-open");
  $$("[data-filters-open]").forEach((b) => b.addEventListener("click", () => body.classList.add("filters-open")));
  $$("[data-sidebar-toggle]").forEach((b) => b.addEventListener("click", () => body.classList.toggle("sidebar-open")));
  $$("[data-drawer-open]").forEach((b) =>
    b.addEventListener("click", () => {
      body.classList.add("drawer-open");
      const first = $(".drawer input, .drawer select");
      if (first) setTimeout(() => first.focus(), 250);
    })
  );
  $$("[data-close-overlays], [data-drawer-close], [data-filters-close]").forEach((b) => b.addEventListener("click", closeOverlays));
  document.addEventListener("keydown", (e) => e.key === "Escape" && closeOverlays());

  /* Wishlist hearts */
  $$("[data-wish]").forEach((btn) =>
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const on = btn.classList.toggle("active");
      const icon = $("i", btn);
      if (icon) icon.className = (on ? "fas" : "far") + " fa-heart";
      btn.setAttribute("aria-pressed", String(on));
      const label = $("[data-wish-label]", btn);
      if (label) label.textContent = on ? "Saved" : "Save";
    })
  );

  /* Scroll reveal */
  const reveals = $$(".reveal");
  if (reveals.length && "IntersectionObserver" in window) {
    const io = new IntersectionObserver(
      (entries) =>
        entries.forEach((en) => {
          if (en.isIntersecting) {
            en.target.classList.add("in");
            io.unobserve(en.target);
          }
        }),
      { rootMargin: "0px 0px -60px 0px" }
    );
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add("in"));
  }

  /* Segmented controls (login / register role switch) */
  $$("[data-segmented]").forEach((group) => {
    const target = group.dataset.segmented ? $(group.dataset.segmented) : null;
    const hidden = $("input[type=hidden]", group);
    $$("button", group).forEach((btn) =>
      btn.addEventListener("click", () => {
        $$("button", group).forEach((b) => {
          b.classList.toggle("active", b === btn);
          b.setAttribute("aria-pressed", String(b === btn));
        });
        if (hidden) hidden.value = btn.dataset.value;
        if (target) target.classList.toggle("is-vendor", btn.dataset.value === "vendor");
        $$("[data-role-text]").forEach((el) => (el.textContent = el.dataset[btn.dataset.value] || el.textContent));
      })
    );
  });

  /* Password visibility + strength */
  $$(".toggle-pass").forEach((btn) =>
    btn.addEventListener("click", () => {
      const input = btn.parentElement.querySelector("input");
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.innerHTML = show ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
      btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
    })
  );
  $$("[data-pass-meter]").forEach((input) => {
    const bars = $$("i", $(input.dataset.passMeter));
    input.addEventListener("input", () => {
      const v = input.value;
      const score = [v.length >= 8, /[A-Z]/.test(v) && /[a-z]/.test(v), /\d/.test(v), /[^A-Za-z0-9]/.test(v)].filter(Boolean).length;
      bars.forEach((b, i) => b.classList.toggle("on", i < score));
    });
  });

  /* Package builder (plan.php) */
  const builder = $("[data-builder]");
  if (builder) {
    const boxes = $$("input[name='features[]']", builder);
    const list = $("#summaryList");
    const empty = $("#summaryEmpty");
    const total = $("#summaryTotal");
    const count = $("#summaryCount");
    const update = () => {
      let sum = 0;
      list.innerHTML = "";
      boxes.filter((b) => b.checked).forEach((b) => {
        const price = parseFloat(b.dataset.price) || 0;
        sum += price;
        const li = document.createElement("li");
        li.innerHTML = "<span></span><b>" + inr(price) + "</b>";
        li.firstChild.textContent = b.dataset.name;
        list.appendChild(li);
      });
      const n = list.children.length;
      empty.hidden = n > 0;
      list.hidden = n === 0;
      total.textContent = inr(sum);
      count.textContent = n + (n === 1 ? " service" : " services");
    };
    boxes.forEach((b) => b.addEventListener("change", update));
    const all = $("[data-select-all]");
    if (all)
      all.addEventListener("click", () => {
        const every = boxes.every((b) => b.checked);
        boxes.forEach((b) => (b.checked = !every));
        all.textContent = every ? "Select all" : "Clear all";
        update();
      });
    update();
  }

  /* Vendor booking estimate (vendor_details.php) */
  const bookForm = $("[data-booking-form]");
  if (bookForm) {
    const pkg = $("select[name=service_id]", bookForm);
    const guests = $("input[name=guest_count]", bookForm);
    const out = $("#bookingTotal");
    const calc = () => {
      const opt = pkg.selectedOptions[0];
      const price = parseFloat(opt.dataset.price) || 0;
      const perPlate = opt.dataset.unit === "per plate";
      out.textContent = inr(perPlate ? price * (parseInt(guests.value, 10) || 0) : price);
    };
    pkg.addEventListener("change", calc);
    guests.addEventListener("input", calc);
    $$("[data-pick-package]").forEach((btn) =>
      btn.addEventListener("click", () => {
        pkg.value = btn.dataset.pickPackage;
        calc();
        bookForm.scrollIntoView({ behavior: "smooth", block: "center" });
      })
    );
    calc();
  }

  /* Vendor details tabs: highlight on click + scroll */
  const tabs = $$("[data-tabs] a");
  if (tabs.length) {
    const setActive = (id) => tabs.forEach((t) => t.classList.toggle("active", t.getAttribute("href") === "#" + id));
    tabs.forEach((t) => t.addEventListener("click", () => setActive(t.getAttribute("href").slice(1))));
    if ("IntersectionObserver" in window) {
      const io = new IntersectionObserver(
        (entries) => entries.forEach((en) => en.isIntersecting && setActive(en.target.id)),
        { rootMargin: "-30% 0px -60% 0px" }
      );
      tabs.forEach((t) => {
        const sec = $(t.getAttribute("href"));
        if (sec) io.observe(sec);
      });
    }
  }

  /* Compare bar (vendors.php) */
  const compareBar = $("#compareBar");
  if (compareBar) {
    const boxes = $$("[data-compare]");
    const n = $("#compareCount");
    boxes.forEach((b) =>
      b.addEventListener("change", () => {
        const c = boxes.filter((x) => x.checked).length;
        n.textContent = c;
        compareBar.classList.toggle("show", c > 0);
      })
    );
  }

  /* Range output */
  $$("[data-range-out]").forEach((r) => {
    const out = $(r.dataset.rangeOut);
    const set = () => (out.textContent = inr(r.value) + (r.value == r.max ? "+" : ""));
    r.addEventListener("input", set);
    set();
  });

  /* Countdown */
  $$("[data-countdown]").forEach((el) => {
    const target = new Date(el.dataset.countdown + "T00:00:00").getTime();
    const parts = { d: $("[data-d]", el), h: $("[data-h]", el), m: $("[data-m]", el), s: $("[data-s]", el) };
    const tick = () => {
      let diff = Math.max(0, target - Date.now());
      const d = Math.floor(diff / 864e5);
      diff -= d * 864e5;
      const h = Math.floor(diff / 36e5);
      diff -= h * 36e5;
      const m = Math.floor(diff / 6e4);
      const s = Math.floor((diff - m * 6e4) / 1000);
      if (parts.d) parts.d.textContent = d;
      if (parts.h) parts.h.textContent = String(h).padStart(2, "0");
      if (parts.m) parts.m.textContent = String(m).padStart(2, "0");
      if (parts.s) parts.s.textContent = String(s).padStart(2, "0");
    };
    tick();
    setInterval(tick, 1000);
  });

  /* Checklist progress (checklist.php / dashboard) */
  const checklist = $("[data-checklist]");
  if (checklist) {
    const boxes = $$(".task input[type=checkbox]", checklist);
    const ring = $("[data-ring]");
    const doneOut = $$("[data-done-count]");
    const bar = $("[data-check-bar]");
    const update = () => {
      const done = boxes.filter((b) => b.checked).length;
      const pct = boxes.length ? Math.round((done / boxes.length) * 100) : 0;
      boxes.forEach((b) => b.closest(".task").classList.toggle("done", b.checked));
      if (ring) {
        ring.style.setProperty("--v", pct);
        ring.textContent = pct + "%";
      }
      if (bar) bar.style.width = pct + "%";
      doneOut.forEach((o) => (o.textContent = done + " of " + boxes.length));
      $$(".task-group", checklist).forEach((g) => {
        const gb = $$("input[type=checkbox]", g);
        const s = $("h4 small", g);
        if (s) s.textContent = gb.filter((b) => b.checked).length + "/" + gb.length + " done";
      });
    };
    boxes.forEach((b) => b.addEventListener("change", update));
    update();
  }

  /* Pill-tab filters for tables / lists */
  $$("[data-filter-tabs]").forEach((group) => {
    const scope = $(group.dataset.filterTabs);
    $$("button", group).forEach((btn) =>
      btn.addEventListener("click", () => {
        $$("button", group).forEach((b) => b.classList.toggle("active", b === btn));
        const f = btn.dataset.filter;
        $$("[data-status]", scope).forEach((row) => {
          row.hidden = f !== "all" && row.dataset.status !== f;
        });
      })
    );
  });

  /* Live search inside a table/list */
  $$("[data-search]").forEach((input) => {
    const scope = $(input.dataset.search);
    input.addEventListener("input", () => {
      const q = input.value.trim().toLowerCase();
      $$("[data-status]", scope).forEach((row) => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? "" : "none";
      });
    });
  });

  /* Demo forms: stop navigation and show a confirmation */
  $$("form[data-demo]").forEach((form) =>
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const msg = $("[data-demo-msg]", form.parentElement) || $("[data-demo-msg]");
      if (msg) {
        msg.hidden = false;
        msg.scrollIntoView({ behavior: "smooth", block: "center" });
      }
      closeOverlays();
    })
  );

  /* ---- Option 2 (Peacock Royale) home ---- */
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* Falling rose and marigold petals */
  $$("[data-petals]").forEach((box) => {
    if (reduceMotion) return;
    const colours = [
      "linear-gradient(135deg, #f48fb1, #c2185b)",
      "linear-gradient(135deg, #f8bbd0, #e05a8d)",
      "linear-gradient(135deg, #ffd27a, #e9a21a)",
      "linear-gradient(135deg, #f06292, #a3104a)",
    ];
    const count = window.innerWidth < 720 ? 12 : 22;
    const rand = (min, max) => min + Math.random() * (max - min);
    const setFall = () => box.style.setProperty("--fall", box.offsetHeight + 60 + "px");
    setFall();
    window.addEventListener("resize", setFall, { passive: true });
    for (let i = 0; i < count; i++) {
      const p = document.createElement("i");
      p.style.left = rand(0, 100) + "%";
      p.style.setProperty("--size", rand(8, 15).toFixed(1) + "px");
      p.style.setProperty("--dur", rand(9, 17).toFixed(1) + "s");
      p.style.setProperty("--delay", (-rand(0, 17)).toFixed(1) + "s");
      p.style.setProperty("--drift", rand(-90, 90).toFixed(0) + "px");
      p.style.setProperty("--petal", colours[i % colours.length]);
      box.appendChild(p);
    }
  });

  /* Wedding countdown */
  $$("[data-countdown]").forEach((box) => {
    const target = new Date(box.dataset.countdown).getTime();
    const units = { d: 86400000, h: 3600000, m: 60000, s: 1000 };
    const tick = () => {
      let left = Math.max(0, target - Date.now());
      Object.entries(units).forEach(([key, ms]) => {
        const el = $('[data-unit="' + key + '"]', box);
        const value = Math.floor(left / ms);
        left -= value * ms;
        if (el) el.textContent = String(value).padStart(key === "d" ? 3 : 2, "0");
      });
    };
    tick();
    setInterval(tick, 1000);
  });

  /* Testimonial slider */
  $$("[data-slider]").forEach((slider) => {
    const slides = $$("[data-slide]", slider);
    const dots = $$("[data-slide-to]", slider);
    if (slides.length < 2) return;
    let index = 0;
    let timer;
    const show = (n) => {
      index = (n + slides.length) % slides.length;
      slides.forEach((s, i) => {
        s.classList.toggle("active", i === index);
        s.setAttribute("aria-hidden", String(i !== index));
      });
      dots.forEach((d, i) => d.classList.toggle("active", i === index));
    };
    const play = () => {
      clearInterval(timer);
      if (!reduceMotion) timer = setInterval(() => show(index + 1), 7000);
    };
    $("[data-slide-prev]", slider)?.addEventListener("click", () => (show(index - 1), play()));
    $("[data-slide-next]", slider)?.addEventListener("click", () => (show(index + 1), play()));
    dots.forEach((d) => d.addEventListener("click", () => (show(+d.dataset.slideTo), play())));
    slider.addEventListener("mouseenter", () => clearInterval(timer));
    slider.addEventListener("mouseleave", play);
    play();
  });
})();
