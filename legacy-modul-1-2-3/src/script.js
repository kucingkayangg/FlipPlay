// ============================================================
// FLIPPLAY - DEMO MODUL 2
// JavaScript Fundamentals, DOM Manipulation, Event Handling,
// Fetch API, Template Literal, dan Array Methods
// ============================================================

// Modul memberikan Jikan API sebagai contoh public API.
// Public Jikan dihentikan pada Oktober 2026, sehingga demo ini
// memakai Tenrai, public REST API yang mengikuti skema Jikan v4.
const API_URL = "https://api.tenrai.org/v1/anime?limit=24";

const searchInput = document.querySelector("#search-input");
const auraButtons = document.querySelectorAll(".aura-button");
const mediaGrid = document.querySelector("#media-grid");
const loadingState = document.querySelector("#loading-state");
const errorState = document.querySelector("#error-state");
const errorMessage = document.querySelector("#error-message");
const retryButton = document.querySelector("#retry-button");
const reloadDataButton = document.querySelector("#reload-data-button");
const emptyState = document.querySelector("#empty-state");
const resultInfo = document.querySelector("#result-info");

let mediaData = [];
let activeAura = "all";

// -------------------------
// DOM + MOBILE NAV TOGGLE
// -------------------------
const menuButton = document.querySelector("#menu-button");
const mobileMenu = document.querySelector("#mobile-menu");
const mobileLinks = document.querySelectorAll(".mobile-link");

menuButton.addEventListener("click", () => {
  mobileMenu.classList.toggle("hidden");
  const isOpen = !mobileMenu.classList.contains("hidden");
  menuButton.setAttribute("aria-expanded", String(isOpen));
  menuButton.textContent = isOpen ? "✕" : "☰";
});

mobileLinks.forEach((link) => {
  link.addEventListener("click", () => {
    mobileMenu.classList.add("hidden");
    menuButton.setAttribute("aria-expanded", "false");
    menuButton.textContent = "☰";
  });
});

// -------------------------
// LOADING & ERROR STATE
// -------------------------
const showLoading = (show) => {
  loadingState.classList.toggle("hidden", !show);
};

const showError = (message = "") => {
  const hasError = Boolean(message);
  errorState.classList.toggle("hidden", !hasError);
  errorMessage.textContent = message;
};

const setDiscoveryEnabled = (enabled) => {
  searchInput.disabled = !enabled;
  searchInput.classList.toggle("opacity-50", !enabled);

  auraButtons.forEach((button) => {
    button.disabled = !enabled;
    button.classList.toggle("opacity-50", !enabled);
    button.classList.toggle("cursor-not-allowed", !enabled);
  });
};

// -------------------------
// AURA FILTER
// -------------------------
const isAuraMatch = (item, aura) => {
  if (aura === "all") return true;

  const genres = (item.genres ?? []).map((genre) => genre.name.toLowerCase());
  const themes = (item.themes ?? []).map((theme) => theme.name.toLowerCase());
  const labels = [...genres, ...themes];

  if (aura === "high-energy") {
    return labels.some((label) =>
      ["action", "adventure", "sports", "super power", "martial arts"].includes(label)
    );
  }

  if (aura === "melancholy") {
    return labels.some((label) =>
      ["drama", "romance", "psychological", "slice of life"].includes(label)
    );
  }

  if (aura === "binge-mode") {
    return item.status === "Finished Airing" || (item.episodes ?? 0) >= 12;
  }

  return true;
};

// -------------------------
// TEMPLATE LITERAL + MAP()
// Render data API menjadi card dinamis
// -------------------------
const renderMedia = (items) => {
  if (items.length === 0) {
    mediaGrid.innerHTML = "";
    emptyState.classList.remove("hidden");
    resultInfo.textContent = "0 media ditemukan";
    return;
  }

  emptyState.classList.add("hidden");
  resultInfo.textContent = `${items.length} media ditampilkan`;

  const cards = items.map((item) => {
    const title = item.title_english || item.title || "Tanpa Judul";
    const image = item.images?.jpg?.large_image_url || item.images?.jpg?.image_url || "./assets/anime.svg";
    const score = item.score ?? "N/A";
    const episodes = item.episodes ?? "?";
    const type = item.type ?? "Media";
    const genreText = (item.genres ?? []).slice(0, 3).map((genre) => genre.name).join(" • ") || "Genre belum tersedia";
    const synopsis = item.synopsis
      ? `${item.synopsis.slice(0, 115)}${item.synopsis.length > 115 ? "..." : ""}`
      : "Sinopsis belum tersedia.";

    return `
      <article class="group overflow-hidden rounded-2xl border border-white/10 bg-slate-950 transition duration-300 hover:-translate-y-1 hover:border-brand-400/40">
        <div class="relative overflow-hidden">
          <img src="${image}" alt="Poster ${title}" class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
          <div class="absolute left-3 top-3 rounded-full bg-slate-950/85 px-3 py-1 text-xs font-bold backdrop-blur">${type}</div>
          <div class="absolute right-3 top-3 rounded-full bg-amber-300 px-3 py-1 text-xs font-black text-slate-950">★ ${score}</div>
        </div>
        <div class="p-5">
          <h3 class="line-clamp-2 text-lg font-black">${title}</h3>
          <p class="mt-2 text-xs font-semibold text-brand-400">${genreText}</p>
          <p class="mt-3 text-sm leading-6 text-slate-400">${synopsis}</p>
          <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-4 text-xs text-slate-500">
            <span>${episodes} episode</span>
            <span>${item.status ?? "Status N/A"}</span>
          </div>
        </div>
      </article>
    `;
  });

  mediaGrid.innerHTML = cards.join("");
};

// -------------------------
// FILTER() + UNIFIED SEARCH
// -------------------------
const applyFilters = () => {
  const keyword = searchInput.value.trim().toLowerCase();

  const filteredMedia = mediaData.filter((item) => {
    const title = `${item.title ?? ""} ${item.title_english ?? ""}`.toLowerCase();
    const matchSearch = title.includes(keyword);
    const matchAura = isAuraMatch(item, activeAura);
    return matchSearch && matchAura;
  });

  renderMedia(filteredMedia);
};

// EVENT HANDLING #1: input -> search real-time
searchInput.addEventListener("input", applyFilters);

// EVENT HANDLING #2: click -> Aura-Based Discovery
auraButtons.forEach((button) => {
  button.addEventListener("click", () => {
    activeAura = button.dataset.aura;

    auraButtons.forEach((item) => {
      item.classList.remove("bg-brand-600", "text-white");
      item.classList.add("border", "border-white/10", "bg-slate-900", "text-slate-300");
    });

    button.classList.remove("border", "border-white/10", "bg-slate-900", "text-slate-300");
    button.classList.add("bg-brand-600", "text-white");

    applyFilters();
  });
});

// -------------------------
// FETCH API (GET) + ASYNC/AWAIT
// -------------------------
const fetchMedia = async () => {
  // Hapus data lama agar kondisi loading/error benar-benar terlihat.
  mediaData = [];
  mediaGrid.innerHTML = "";
  emptyState.classList.add("hidden");
  showError("");
  showLoading(true);
  setDiscoveryEnabled(false);
  resultInfo.textContent = "Mengambil data dari public API...";

  // Loading dibuat terlihat minimal 1,5 detik agar state dapat diamati saat demo.
  await new Promise((resolve) => setTimeout(resolve, 1500));

  let success = false;

  try {
    // cache: "no-store" memastikan pengujian benar-benar mencoba jaringan/API lagi.
    const response = await fetch(API_URL, { cache: "no-store" });

    if (!response.ok) {
      throw new Error(`HTTP ${response.status} - ${response.statusText}`);
    }

    const result = await response.json();
    mediaData = Array.isArray(result.data) ? result.data : [];

    if (mediaData.length === 0) {
      throw new Error("API tidak mengembalikan data media.");
    }

    success = true;
    setDiscoveryEnabled(true);
    applyFilters();
  } catch (error) {
    console.error("Fetch error:", error);
    mediaData = [];
    mediaGrid.innerHTML = "";
    resultInfo.textContent = "Pengambilan data gagal";
    showError(`Gagal mengambil data dari public API. ${error.message}`);
  } finally {
    showLoading(false);

    // Jika gagal, search dan Aura tetap nonaktif karena belum ada data API.
    if (!success) {
      setDiscoveryEnabled(false);
    }
  }
};

retryButton.addEventListener("click", fetchMedia);
reloadDataButton.addEventListener("click", fetchMedia);

// -------------------------
// FORM VALIDATION (interaksi tambahan)
// -------------------------
const contactForm = document.querySelector("#contact-form");
const formMessage = document.querySelector("#form-message");

contactForm.addEventListener("submit", (event) => {
  event.preventDefault();

  const name = document.querySelector("#name").value.trim();
  const email = document.querySelector("#email").value.trim();
  const message = document.querySelector("#message").value.trim();

  if (!name || !email || !message) {
    formMessage.className = "mt-3 text-sm text-red-300";
    formMessage.textContent = "Semua input wajib diisi.";
    return;
  }

  if (!email.includes("@")) {
    formMessage.className = "mt-3 text-sm text-red-300";
    formMessage.textContent = "Format email belum sesuai.";
    return;
  }

  formMessage.className = "mt-3 text-sm text-emerald-300";
  formMessage.textContent = `Terima kasih, ${name}. Pesan berhasil divalidasi.`;
  contactForm.reset();
});

// Ambil data saat halaman selesai dibaca.
fetchMedia();
