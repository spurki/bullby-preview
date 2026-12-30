/**
 * BullBy Editorial — Progressive Enhancement JS
 * Live WP REST API ⌘K Search, Reading Progress, Font Sizing, Lightbox, Auto-TOC, Member Filter & Mobile Drawer
 */
(function () {
  "use strict";

  const cfg = window.BULLBY_CFG || { restUrl: "/wp-json/wp/v2/", homeUrl: "/" };

  function esc(s) {
    return String(s || "").replace(/[&<>"']/g, (c) => ({
      "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    }[c]));
  }

  function stripTags(html) {
    const tmp = document.createElement("div");
    tmp.innerHTML = html || "";
    return (tmp.textContent || tmp.innerText || "").trim();
  }

  function showToast(msg) {
    const el = document.getElementById("bullby-toast");
    if (!el) return;
    el.textContent = msg;
    el.classList.add("show");
    clearTimeout(window._bbToast);
    window._bbToast = setTimeout(() => el.classList.remove("show"), 2600);
  }

  // 1. Mobile Navigation Drawer
  window.bullbyToggleMobMenu = function (force) {
    const drawer = document.getElementById("bullby-mob-drawer");
    const btn = document.getElementById("bullby-mob-menu-btn");
    if (!drawer) return;
    const isOpen = typeof force === "boolean" ? drawer.classList.toggle("open", force) : drawer.classList.toggle("open");
    if (btn) btn.setAttribute("aria-expanded", isOpen ? "true" : "false");
  };

  // 2. Reading Progress Bar (on single posts & pages)
  const progressBar = document.getElementById("bullby-read-progress");
  if (progressBar) {
    const updateProgress = () => {
      const docH = document.documentElement.scrollHeight - window.innerHeight;
      const pct = docH > 0 ? Math.min(100, Math.max(0, (window.scrollY / docH) * 100)) : 0;
      progressBar.style.width = pct.toFixed(1) + "%";
    };
    window.addEventListener("scroll", updateProgress, { passive: true });
    updateProgress();
  }

  // 3. Reading Font Size (A- / A+) persisted in localStorage
  let proseSize = parseFloat(localStorage.getItem("bullby_prose_size") || "19");
  if (!isNaN(proseSize) && proseSize >= 15 && proseSize <= 24) {
    document.documentElement.style.setProperty("--prose-size", proseSize + "px");
  }
  window.bullbyAdjustFont = function (delta) {
    proseSize = Math.min(24, Math.max(15, proseSize + delta * 1.5));
    document.documentElement.style.setProperty("--prose-size", proseSize + "px");
    try { localStorage.setItem("bullby_prose_size", String(proseSize)); } catch (e) {}
    showToast("Skriftstørrelse: " + Math.round(proseSize) + " px");
  };

  window.bullbyCopyLink = function () {
    const url = window.location.href;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(() => showToast("Lenke kopiert")).catch(() => showToast("Klar til deling"));
    } else {
      showToast("Klar til deling");
    }
  };

  // 4. Image Lightbox inside .prose
  const lb = document.getElementById("bullby-lightbox");
  const lbImg = document.getElementById("bullby-lightbox-img");
  const lbCap = document.getElementById("bullby-lightbox-cap");

  window.bullbyOpenLightbox = function (src, cap) {
    if (!lb || !lbImg) return;
    lbImg.src = src;
    if (lbCap) lbCap.textContent = cap || "";
    lb.classList.add("open");
  };
  window.bullbyCloseLightbox = function () {
    if (lb) lb.classList.remove("open");
  };

  document.querySelectorAll(".prose a[href]").forEach((a) => {
    const href = a.getAttribute("href") || "";
    const img = a.querySelector("img");
    if (img && /\.(jpe?g|png|webp|gif)(\?|$)/i.test(href)) {
      a.addEventListener("click", (e) => {
        e.preventDefault();
        const capEl = a.closest(".wp-caption, figure")?.querySelector(".wp-caption-text, figcaption");
        window.bullbyOpenLightbox(href, capEl ? capEl.textContent.trim() : img.alt);
      });
    }
  });
  document.querySelectorAll(".prose img").forEach((img) => {
    if (!img.closest("a")) {
      img.addEventListener("click", () => {
        const capEl = img.closest(".wp-caption, figure")?.querySelector(".wp-caption-text, figcaption");
        window.bullbyOpenLightbox(img.src, capEl ? capEl.textContent.trim() : img.alt);
      });
    }
  });

  // 5. Auto-generated Table of Contents in Reader Sidebar (when page/post has 3+ subheadings)
  const tocSlot = document.getElementById("bullby-toc-slot");
  const proseEl = document.querySelector(".reader-article .prose");
  if (tocSlot && proseEl) {
    const heads = Array.from(proseEl.querySelectorAll("h2, h3, h4")).filter((h) => h.textContent.trim().length > 2);
    if (heads.length >= 3) {
      const items = heads.slice(0, 12).map((h, i) => {
        if (!h.id) h.id = "avsnitt-" + (i + 1);
        return '<li><a href="#' + esc(h.id) + '"><span>' + esc(h.textContent.trim()) + '</span><svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a></li>';
      }).join("");
      tocSlot.innerHTML = '<div class="sbox"><span class="kicker">Innhold på siden</span><h4>Hopp til seksjon</h4><ul class="s-links">' + items + "</ul></div>";
    }
  }

  // 6. Live Member Directory Search Filter (on Hvem er vi?)
  const memInput = document.getElementById("bullby-member-search");
  const memGrid = document.getElementById("bullby-member-grid");
  const memCount = document.getElementById("bullby-member-count");
  if (memInput && memGrid) {
    const cards = Array.from(memGrid.querySelectorAll(".member-card"));
    memInput.addEventListener("input", () => {
      const q = memInput.value.trim().toLowerCase();
      let shown = 0;
      cards.forEach((card) => {
        const hay = (card.getAttribute("data-search") || card.textContent || "").toLowerCase();
        const ok = !q || hay.includes(q);
        card.style.display = ok ? "" : "none";
        if (ok) shown++;
      });
      if (memCount) memCount.textContent = "Viser " + shown + " av " + cards.length;
    });
  }

  // 7. ⌘K Live Command Search Modal (Queries native WordPress REST API)
  const searchModal = document.getElementById("bullby-search-modal");
  const searchInput = document.getElementById("bullby-modal-search-input");
  const searchBody = document.getElementById("bullby-modal-search-results");
  let searchDebounce = null;
  let searchAbort = null;

  function renderDefaultSuggestions() {
    if (!searchBody) return;
    const base = cfg.homeUrl.replace(/\/+$/, "");
    searchBody.innerHTML =
      '<div class="sr-group">' +
        '<div class="sr-group-title">Populære innganger</div>' +
        '<a class="sr-item" href="' + base + '/byhistorie/bymiljoarkivet/"><span class="sr-item-title">BYMILJØARKIVET — Historisk kildesamling</span><span class="sr-item-sub">Fagside</span></a>' +
        '<a class="sr-item" href="' + base + '/hvem-er-vi/"><span class="sr-item-title">Hvem er vi? — Alle fagfolk i BullBy</span><span class="sr-item-sub">Nettverk</span></a>' +
        '<a class="sr-item" href="' + base + '/referater-fra-tidligere-bullby-moter/"><span class="sr-item-title">Referater fra tidligere BullBy-møter</span><span class="sr-item-sub">Arkiv</span></a>' +
        '<a class="sr-item" href="' + base + '/vi-mener/"><span class="sr-item-title">Vi mener — Høringsuttalelser &amp; kronikker</span><span class="sr-item-sub">Debatt</span></a>' +
        '<a class="sr-item" href="' + base + '/send-inn-innlegg/"><span class="sr-item-title">Send inn innlegg til redaksjonen</span><span class="sr-item-sub">Bidra</span></a>' +
      "</div>";
  }

  window.bullbyOpenSearch = function () {
    if (!searchModal) return;
    searchModal.classList.add("open");
    if (searchInput) {
      searchInput.focus();
      if (!searchInput.value.trim()) renderDefaultSuggestions();
    }
  };
  window.bullbyCloseSearch = function () {
    if (searchModal) searchModal.classList.remove("open");
  };

  if (searchInput && searchBody) {
    searchInput.addEventListener("input", () => {
      const q = searchInput.value.trim();
      clearTimeout(searchDebounce);
      if (q.length < 2) {
        renderDefaultSuggestions();
        return;
      }
      searchBody.innerHTML = '<p style="padding:14px 4px;font-size:13.5px;color:var(--ink-3);">Søker i arkivet…</p>';
      searchDebounce = setTimeout(async () => {
        if (searchAbort) searchAbort.abort();
        searchAbort = new AbortController();
        try {
          const enc = encodeURIComponent(q);
          const [postsRes, pagesRes] = await Promise.all([
            fetch(cfg.restUrl + "posts?search=" + enc + "&per_page=8&_fields=title,link,date", { signal: searchAbort.signal }),
            fetch(cfg.restUrl + "pages?search=" + enc + "&per_page=6&_fields=title,link", { signal: searchAbort.signal })
          ]);
          const posts = postsRes.ok ? await postsRes.json() : [];
          const pages = pagesRes.ok ? await pagesRes.json() : [];
          if (!posts.length && !pages.length) {
            searchBody.innerHTML = '<p style="padding:14px 4px;font-size:14px;color:var(--ink-2);">Ingen direkte treff for «' + esc(q) + '». Trykk Enter for fullt WordPress-søk.</p>';
            return;
          }
          let html = "";
          if (posts.length) {
            html += '<div class="sr-group"><div class="sr-group-title">Innlegg (' + posts.length + (posts.length === 8 ? "+" : "") + ")</div>" +
              posts.map((p) =>
                '<a class="sr-item" href="' + esc(p.link) + '"><span class="sr-item-title">' + esc(stripTags(p.title.rendered)) + '</span><span class="sr-item-sub">' + esc((p.date || "").slice(0, 4)) + "</span></a>"
              ).join("") + "</div>";
          }
          if (pages.length) {
            html += '<div class="sr-group"><div class="sr-group-title">Fagsider &amp; medlemmer (' + pages.length + ")</div>" +
              pages.map((pg) =>
                '<a class="sr-item" href="' + esc(pg.link) + '"><span class="sr-item-title">' + esc(stripTags(pg.title.rendered)) + '</span><span class="sr-item-sub">Side</span></a>'
              ).join("") + "</div>";
          }
          html += '<div style="padding-top:10px;border-top:1px solid var(--rule);text-align:right;"><a class="author-link" href="' + esc(cfg.homeUrl) + '?s=' + enc + '">Vis alle søkeresultater for «' + esc(q) + '» →</a></div>';
          searchBody.innerHTML = html;
        } catch (err) {
          if (err.name !== "AbortError") {
            searchBody.innerHTML = '<p style="padding:14px 4px;font-size:14px;color:var(--ink-2);">Trykk Enter for å søke etter «' + esc(q) + '».</p>';
          }
        }
      }, 220);
    });
  }

  // Global keyboard shortcuts (⌘K / Ctrl+K and Escape)
  window.addEventListener("keydown", (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === "k") {
      e.preventDefault();
      window.bullbyOpenSearch();
    }
    if (e.key === "Escape") {
      window.bullbyCloseSearch();
      window.bullbyCloseLightbox();
      window.bullbyToggleMobMenu(false);
    }
  });
})();
