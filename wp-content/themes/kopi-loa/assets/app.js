(() => {
  "use strict";

  const KL_CONFIG = window.KOPI_LOA_CONFIG || {};
  const WA_NUMBER = KL_CONFIG.waNumber || "6281234567890"; // Ganti di WP Admin > Kopi Loa atau di sini
  const MENUS_API_URL = KL_CONFIG.menusUrl || "api/menus.php";
  const ORDERS_API_URL = KL_CONFIG.ordersUrl || "api/orders.php";
  const REVIEWS_API_URL = KL_CONFIG.reviewsUrl || "api/reviews.php";

  const CATEGORY_IMAGES = Object.assign({
    signature: "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=420&q=65",
    coffee: "https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=420&q=65",
    refresher: "https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=420&q=65",
    "non-coffee": "https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=420&q=65",
    "manual-brew": "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=420&q=65",
    snack: "https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=420&q=65",
    food: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=420&q=65"
  }, KL_CONFIG.categoryImages || {});

  const CATEGORY_LABELS = {
    signature: "Signature",
    coffee: "Coffee",
    refresher: "Refresher",
    "non-coffee": "Non Coffee",
    "manual-brew": "Manual Brew",
    snack: "Snack",
    food: "Food"
  };

  const MENU_ITEMS = [
    // SIGNATURE (6)
    { name: "Sukoren", price: 26, cat: "signature", rec: true, note: "Racikan signature kopi susu khas Kopi Loa.", tags: ["Signature", "Iced / Hot"] },
    { name: "Kopiloa", price: 26, cat: "signature", rec: true, note: "House blend andalan dengan karakter creamy seimbang.", tags: ["Signature", "Best Seller"] },
    { name: "Kopi Krim", price: 25, cat: "signature", rec: true, note: "Perpaduan espresso lembut dan krim manis gurih.", tags: ["Signature", "Creamy"] },
    { name: "Nimpuna", price: 26, cat: "signature", rec: true, note: "Racikan spesial dengan sentuhan manis aromatik.", tags: ["Signature", "Favorit"] },
    { name: "Klepon Coffee", price: 26, cat: "signature", rec: true, note: "Sensasi pandan, gula aren & kelapa dalam segelas kopi.", tags: ["Signature", "Lokal Twist"] },
    { name: "Butterscotch", price: 26, cat: "signature", rec: true, note: "Kopi susu gurih dengan karamel butterscotch.", tags: ["Signature", "Sweet & Savory"] },

    // COFFEE (16)
    { name: "Americano", price: 22, cat: "coffee", rec: false, note: "Espresso klasik dengan air mineral dingin atau panas.", tags: ["Iced / Hot", "Classic"] },
    { name: "Americano Lychee", price: 23, cat: "coffee", rec: false, note: "Segarnya Americano berpadu manis buah leci.", tags: ["Fruity Coffee", "Iced"] },
    { name: "Americano Berry", price: 24, cat: "coffee", rec: false, note: "Americano segar dengan sentuhan rasa berry.", tags: ["Fruity Coffee", "Iced"] },
    { name: "Cafe Latte", price: 23, cat: "coffee", rec: false, note: "Espresso lembut dengan susu segar steamed.", tags: ["Iced / Hot", "Milky"] },
    { name: "Cappucino", price: 23, cat: "coffee", rec: true, note: "Keseimbangan espresso, susu, dan foam tebal.", tags: ["Iced / Hot", "Classic"] },
    { name: "Vanilla Coffee", price: 26, cat: "coffee", rec: false, note: "Kopi susu dengan aroma sirup vanila klasik.", tags: ["Flavored", "Iced / Hot"] },
    { name: "Pandan Coffee", price: 26, cat: "coffee", rec: false, note: "Aroma daun pandan wangi berpadu dengan espresso susu.", tags: ["Flavored", "Aromatik"] },
    { name: "Sukomel (Caramel Machiato)", price: 26, cat: "coffee", rec: false, note: "Susu karamel lembut dengan siraman espresso.", tags: ["Caramel", "Iced / Hot"] },
    { name: "Salted Caramel Coffee", price: 25, cat: "coffee", rec: false, note: "Manis gurih karamel laut dan kopi susu.", tags: ["Salted Caramel", "Iced"] },
    { name: "Matcha Coffee", price: 27, cat: "coffee", rec: false, note: "Dirty matcha dengan shot espresso pilihan.", tags: ["Fusion", "Matcha + Espresso"] },
    { name: "Sukoco (Kopi Coklat)", price: 27, cat: "coffee", rec: false, note: "Perpaduan kopi susu dan cokelat pekat.", tags: ["Mocha", "Iced / Hot"] },
    { name: "Avocado Coffee", price: 25, cat: "coffee", rec: false, note: "Kopi susu creamy dengan rasa alpukat lembut.", tags: ["Flavored", "Creamy"] },
    { name: "Taro Coffee", price: 25, cat: "coffee", rec: false, note: "Uniknya taro manis berpadu dengan espresso.", tags: ["Flavored", "Iced"] },
    { name: "Strawberry Coffee", price: 25, cat: "coffee", rec: false, note: "Kesegaran stroberi dan susu dalam racikan kopi.", tags: ["Fruity", "Iced"] },
    { name: "Sukory (Kopi Blueberry)", price: 26, cat: "coffee", rec: false, note: "Kopi susu dengan sentuhan manis asam blueberry.", tags: ["Fruity", "Iced"] },
    { name: "Cocoloa Delight (Coconut Coffee)", price: 26, cat: "coffee", rec: false, note: "Kopi tropis dengan gurihnya kelapa segar.", tags: ["Tropical", "Iced"] },

    // REFRESHER (5)
    { name: "Squash Strawberry", price: 21, cat: "refresher", rec: false, note: "Minuman soda segar rasa stroberi.", tags: ["Sparkling", "Iced"] },
    { name: "Squash Orange", price: 21, cat: "refresher", rec: false, note: "Soda jeruk segar pelepas dahaga.", tags: ["Sparkling", "Citrus"] },
    { name: "Sunrise White", price: 22, cat: "refresher", rec: false, note: "Mocktail segar bernuansa cerah dan ringan.", tags: ["Mocktail", "Iced"] },
    { name: "Sunrise Tropical", price: 22, cat: "refresher", rec: false, note: "Paduan buah tropis yang menyegarkan.", tags: ["Tropical", "Iced"] },
    { name: "Mango Tropical", price: 21, cat: "refresher", rec: false, note: "Kesegaran mangga tropis manis dan ringan.", tags: ["Mango", "Iced"] },

    // NON COFFEE (16)
    { name: "Naraya", price: 27, cat: "non-coffee", rec: false, note: "Minuman non-kopi spesial racikan Kopi Loa.", tags: ["Special", "Non Coffee"] },
    { name: "Matcha", price: 25, cat: "non-coffee", rec: true, note: "Matcha Jepang autentik dengan susu segar.", tags: ["Creamy", "Iced / Hot"] },
    { name: "Choco Matcha", price: 27, cat: "non-coffee", rec: false, note: "Layer cokelat rich dan matcha lembut.", tags: ["Fusion", "Iced"] },
    { name: "Choco Banana", price: 26, cat: "non-coffee", rec: true, note: "Cokelat klasik dengan aroma pisang manis.", tags: ["Sweet", "Iced"] },
    { name: "Red Velvet", price: 24, cat: "non-coffee", rec: true, note: "Minuman red velvet creamy favorit banyak tamu.", tags: ["Creamy", "Iced / Hot"] },
    { name: "Cokelat", price: 26, cat: "non-coffee", rec: false, note: "Cokelat pekat yang hangat atau dingin menyegarkan.", tags: ["Classic", "Iced / Hot"] },
    { name: "Taro", price: 23, cat: "non-coffee", rec: false, note: "Susu taro lembut berwarna ungu pastel.", tags: ["Milky", "Iced"] },
    { name: "Regales", price: 22, cat: "non-coffee", rec: true, note: "Susu segar dengan remahan biskuit Marie Regal.", tags: ["Biscuit", "Iced"] },
    { name: "Milky Lychee", price: 22, cat: "non-coffee", rec: false, note: "Susu manis lembut dengan buah leci.", tags: ["Milky", "Iced"] },
    { name: "Blueberry Milk", price: 23, cat: "non-coffee", rec: false, note: "Susu segar berpadu selai blueberry.", tags: ["Fruity Milk", "Iced"] },
    { name: "Blueberry Yakult", price: 22, cat: "non-coffee", rec: false, note: "Segarnya Yakult dan blueberry yang ringan.", tags: ["Probiotic", "Iced"] },
    { name: "Thai Tea", price: 20, cat: "non-coffee", rec: true, note: "Teh Thailand autentik dengan susu kental manis.", tags: ["Tea", "Iced"] },
    { name: "Lemon Tea", price: 19, cat: "non-coffee", rec: false, note: "Teh segar dengan perasan lemon.", tags: ["Tea", "Iced / Hot"] },
    { name: "Lychee Tea", price: 19, cat: "non-coffee", rec: false, note: "Es teh manis dengan buah leci utuh.", tags: ["Tea", "Iced"] },
    { name: "Honey Lemon Tea", price: 22, cat: "non-coffee", rec: false, note: "Teh madu alami dan lemon yang menenangkan.", tags: ["Honey", "Iced / Hot"] },
    { name: "Air Mineral", price: 6, cat: "non-coffee", rec: false, note: "Air mineral kemasan dingin atau suhu ruang.", tags: ["Mineral", "600ml"] },

    // MANUAL BREW (3)
    { name: "Vietnam Drip", price: 21, cat: "manual-brew", rec: false, note: "Seduhan klasik drip dengan susu kental manis.", tags: ["Drip", "Iced / Hot"] },
    { name: "V60 Special Arabica", price: 25, cat: "manual-brew", rec: false, note: "Pour-over V60 menggunakan biji Arabica pilihan.", tags: ["Pour Over", "Single Origin"] },
    { name: "Japanese", price: 25, cat: "manual-brew", rec: false, note: "Seduhan V60 langsung di atas es untuk rasa crisp.", tags: ["Iced Filter", "Aromatik"] },

    // SNACK (7)
    { name: "Kentang Santuy", price: 17, cat: "snack", rec: false, note: "Kentang goreng renyah cocok untuk teman ngobrol.", tags: ["Crispy", "Snack"] },
    { name: "Paket Rame-rame", price: 30, cat: "snack", rec: false, note: "Platter camilan porsi besar untuk sharing.", tags: ["Sharing", "Best Value"] },
    { name: "Paket Campur Seru", price: 26, cat: "snack", rec: false, note: "Aneka camilan gurih dalam satu piring.", tags: ["Mix Platter", "Snack"] },
    { name: "Tahu Rembuk", price: 20, cat: "snack", rec: false, note: "Tahu goreng gurih bumbu spesial hangat.", tags: ["Gurih", "Hangat"] },
    { name: "Singkong Renyah", price: 20, cat: "snack", rec: false, note: "Singkong goreng empuk di dalam, renyah di luar.", tags: ["Lokal", "Renyah"] },
    { name: "Cireng Salju", price: 15, cat: "snack", rec: false, note: "Cireng renyah lengkap dengan sambal rujak.", tags: ["Sambal Rujak", "Snack"] },
    { name: "Pisang Manis Kress", price: 15, cat: "snack", rec: false, note: "Pisang goreng manis renyah teman minum kopi.", tags: ["Manis", "Hangat"] },

    // FOOD (7)
    { name: "Rice Bowl Chicken Katsu", price: 28, cat: "food", rec: false, note: "Pilihan saus: Teriyaki, Blackpepper, atau Hot Lava.", tags: ["Teriyaki", "Blackpepper", "Hot Lava"] },
    { name: "Rice Bowl Belly", price: 33, cat: "food", rec: false, note: "Pilihan saus: Teriyaki, Blackpepper, atau Hot Lava.", tags: ["Teriyaki", "Blackpepper", "Hot Lava"] },
    { name: "Spaghetti", price: 28, cat: "food", rec: false, note: "Pilihan saus: Carbonara creamy atau Bolognese.", tags: ["Carbonara", "Bolognese"] },
    { name: "Honey Chicken Karaage", price: 28, cat: "food", rec: false, note: "Ayam karaage renyah berbalut saus madu gurih.", tags: ["Rice / Main", "Honey Glaze"] },
    { name: "Nasi Telor Pontianak", price: 25, cat: "food", rec: false, note: "Nasi hangat dengan telur ceplok bumbu kecap khas.", tags: ["Comfort Food", "Hangat"] },
    { name: "Mie Goreng / Rebus", price: 15, cat: "food", rec: false, note: "Mie instan olahan kedai, bisa goreng atau kuah.", tags: ["Goreng", "Rebus"] },
    { name: "Telur", price: 5, cat: "food", rec: false, note: "Tambahan telur ceplok atau dadar untuk makanan.", tags: ["Add-on", "Ekstra"] }
  ];

  const FALLBACK_SVG =
    "data:image/svg+xml;charset=UTF-8," +
    encodeURIComponent(
      `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 400"><rect width="640" height="400" fill="#5C3420"/><circle cx="320" cy="200" r="90" fill="#9E3E1C" opacity="0.45"/><text x="320" y="208" fill="#F0E4D7" font-family="Georgia,serif" font-size="28" text-anchor="middle">Kopi Loa Indonesia</text></svg>`
    );

  const formatRupiah = (k) => `Rp ${(k * 1000).toLocaleString("id-ID")}`;

  const escapeHtml = (str) =>
    String(str ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");

  // 1. Render Catalog Grid (loaded from WP REST API / Database, with static fallback)
  const grid = document.getElementById("kl-catalog-grid");
  const visibleCountEl = document.getElementById("kl-visible-count");
  const emptyStateEl = document.getElementById("kl-empty-state");
  let activeMenuItems =
    Array.isArray(KL_CONFIG.initialMenus) && KL_CONFIG.initialMenus.length > 0
      ? KL_CONFIG.initialMenus
      : [...MENU_ITEMS];

  function updateFilterCounts(items) {
    const counts = { all: items.length };
    items.forEach((item) => {
      counts[item.cat] = (counts[item.cat] || 0) + 1;
    });
    document.querySelectorAll("[data-filter]").forEach((btn) => {
      const cat = btn.dataset.filter;
      const baseLabel = cat === "all" ? "Semua" : (CATEGORY_LABELS[cat] || cat);
      btn.textContent = `${baseLabel} (${counts[cat] || 0})`;
    });
  }

  function renderCatalog(items) {
    if (!grid) return;
    grid.innerHTML = "";
    const fragment = document.createDocumentFragment();
    items.forEach((item, idx) => {
      const card = document.createElement("article");
      card.className = "kl-unit-card kl-card-reveal";
      card.style.setProperty("--kl-card-delay", `${(idx % 4) * 55}ms`);
      card.dataset.cat = item.cat;
      card.dataset.rec = item.rec ? "true" : "false";
      card.dataset.menuIndex = String(idx);
      card.setAttribute("role", "button");
      card.setAttribute("tabindex", "0");
      card.setAttribute("aria-label", `Lihat detail menu ${item.name}`);
      const tagsList = Array.isArray(item.tags) ? item.tags : [];
      card.dataset.search = `${item.name} ${item.note || ""} ${tagsList.join(" ")} ${CATEGORY_LABELS[item.cat] || item.cat}`.toLowerCase();

      const indexLabel = String(idx + 1).padStart(2, "0");
      const badgeClass = item.cat === "signature" || item.rec ? "kl-badge kl-badge-dark" : "kl-badge";
      const unitLabel = item.cat === "food" || item.cat === "snack" ? "/porsi" : "/cup";
      const imgSrc = item.image_url || CATEGORY_IMAGES[item.cat] || CATEGORY_IMAGES.coffee;

      const tagsHtml = [
        item.rec ? `<span class="kl-facility-pill is-rec">★ Recommended</span>` : "",
        ...tagsList.map((t) => `<span class="kl-facility-pill">${escapeHtml(t)}</span>`)
      ].join("");

      card.innerHTML = `
        <div class="kl-card-media">
          <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(item.name)}" loading="lazy" decoding="async" />
        </div>
        <div class="kl-meta-head">
          <span class="${badgeClass}">${escapeHtml(CATEGORY_LABELS[item.cat] || item.cat)}</span>
          ${item.rec ? `<span class="kl-rec-star" title="Recommended">★</span>` : `<span class="kl-mono-index">${indexLabel}</span>`}
        </div>
        <h3>${escapeHtml(item.name)}</h3>
        <div class="kl-price-row">
          <strong>${formatRupiah(item.price)}</strong>
          <span>${unitLabel}</span>
        </div>
      `;

      const img = card.querySelector("img");
      img.addEventListener("error", () => {
        img.src = FALLBACK_SVG;
      }, { once: true });

      fragment.appendChild(card);
    });
    grid.appendChild(fragment);
    updateFilterCounts(items);
    applyCatalogFilter();
    if (typeof observeCatalogCards === "function") {
      observeCatalogCards();
    }
  }

  async function loadMenusFromApi() {
    try {
      const sep = MENUS_API_URL.includes("?") ? "&" : "?";
      const res = await fetch(`${MENUS_API_URL}${sep}_=${Date.now()}`, { cache: "no-store" });
      if (!res.ok) throw new Error("API unavailable");
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.items) && data.items.length > 0) {
        activeMenuItems = data.items;
        renderCatalog(activeMenuItems);
      }
    } catch (_) {
      // Fallback to static MENU_ITEMS already rendered
    }
  }

  // 2. Filtering & Search Logic
  let activeCat = "all";
  let searchQuery = "";
  let recOnly = false;

  const filterBtns = document.querySelectorAll("[data-filter]");
  const searchInput = document.getElementById("kl-menu-search");
  const recCheckbox = document.getElementById("kl-rec-only");
  const resetBtn = document.getElementById("kl-reset-filter");

  function applyCatalogFilter() {
    const cards = document.querySelectorAll(".kl-unit-card");
    let visible = 0;

    cards.forEach((card) => {
      const matchCat = activeCat === "all" || card.dataset.cat === activeCat;
      const matchRec = !recOnly || card.dataset.rec === "true";
      const matchSearch = !searchQuery || card.dataset.search.includes(searchQuery);
      const show = matchCat && matchRec && matchSearch;

      card.classList.toggle("is-hidden", !show);
      if (show) {
        visible += 1;
        if (typeof cardObserver !== "undefined" && cardObserver) {
          cardObserver.observe(card);
        } else {
          card.classList.add("is-visible");
        }
      }
    });

    if (visibleCountEl) {
      visibleCountEl.textContent = `Menampilkan ${visible} menu`;
    }
    if (emptyStateEl) {
      emptyStateEl.hidden = visible > 0;
    }
  }

  function setCategoryFilter(cat) {
    activeCat = cat;
    filterBtns.forEach((btn) => {
      const isMatch = btn.dataset.filter === cat;
      btn.classList.toggle("is-active", isMatch);
      btn.setAttribute("aria-pressed", String(isMatch));
    });
    applyCatalogFilter();
  }

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => setCategoryFilter(btn.dataset.filter));
  });

  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      searchQuery = e.target.value.trim().toLowerCase();
      applyCatalogFilter();
    });
  }

  if (recCheckbox) {
    recCheckbox.addEventListener("change", (e) => {
      recOnly = e.target.checked;
      applyCatalogFilter();
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener("click", () => {
      searchQuery = "";
      recOnly = false;
      if (searchInput) searchInput.value = "";
      if (recCheckbox) recCheckbox.checked = false;
      setCategoryFilter("all");
    });
  }

  // Quick-jump category tiles & hero arc cards
  document.querySelectorAll("[data-jump-filter]").forEach((el) => {
    el.addEventListener("click", () => {
      setCategoryFilter(el.dataset.jumpFilter);
    });
  });

  // Dark Section (#paket) Filter
  const eduBtns = document.querySelectorAll("[data-edu-filter]");
  const eduCards = document.querySelectorAll("[data-edu-cat]");
  eduBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.eduFilter;
      eduBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle("is-active", active);
        b.setAttribute("aria-pressed", String(active));
      });
      eduCards.forEach((card) => {
        const show = target === "all" || card.dataset.eduCat === target;
        card.classList.toggle("is-hidden", !show);
      });
    });
  });

  // 3. Menu Detail Popup Modal (Read-only, No Ordering)
  const detailModal = document.getElementById("kl-menu-detail-modal");
  const detailImg = document.getElementById("kl-detail-img");
  const detailCat = document.getElementById("kl-detail-cat");
  const detailRec = document.getElementById("kl-detail-rec");
  const detailTitle = document.getElementById("kl-detail-title");
  const detailPrice = document.getElementById("kl-detail-price");
  const detailUnit = document.getElementById("kl-detail-unit");
  const detailDesc = document.getElementById("kl-detail-desc");
  const detailTags = document.getElementById("kl-detail-tags");

  function openMenuDetail(item) {
    if (!detailModal || !item) return;
    const imgSrc = item.image_url || CATEGORY_IMAGES[item.cat] || CATEGORY_IMAGES.coffee;
    const unitLabel = item.cat === "food" || item.cat === "snack" ? "/porsi" : "/cup";
    const tagsList = Array.isArray(item.tags) ? item.tags : [];

    detailImg.src = imgSrc;
    detailImg.alt = item.name;
    detailImg.onerror = () => { detailImg.src = FALLBACK_SVG; };
    detailCat.textContent = CATEGORY_LABELS[item.cat] || item.cat;
    detailRec.hidden = !item.rec;
    detailTitle.textContent = item.name;
    detailPrice.textContent = formatRupiah(item.price);
    detailUnit.textContent = unitLabel;
    detailDesc.textContent = item.note || "Menu pilihan dari Kopi Loa Indonesia.";
    detailTags.innerHTML = tagsList
      .map((t) => `<span class="kl-facility-pill">${escapeHtml(t)}</span>`)
      .join("");

    detailModal.hidden = false;
    document.body.style.overflow = "hidden";
  }

  function closeMenuDetail() {
    if (!detailModal) return;
    detailModal.hidden = true;
    document.body.style.overflow = "";
  }

  document.addEventListener("click", (e) => {
    const card = e.target.closest(".kl-unit-card");
    if (card && card.dataset.menuIndex !== undefined) {
      const idx = Number(card.dataset.menuIndex);
      if (activeMenuItems[idx]) {
        openMenuDetail(activeMenuItems[idx]);
      }
      return;
    }
    if (e.target.closest("[data-close-detail]")) {
      closeMenuDetail();
    }
  });

  document.addEventListener("keydown", (e) => {
    const card = e.target.closest && e.target.closest(".kl-unit-card");
    if (card && (e.key === "Enter" || e.key === " ")) {
      e.preventDefault();
      const idx = Number(card.dataset.menuIndex);
      if (activeMenuItems[idx]) {
        openMenuDetail(activeMenuItems[idx]);
      }
    }
  });

  // 4. Reservasi Tempat / Meja & Event WhatsApp Modal
  const modal = document.getElementById("kl-reserve-modal");
  const modalUnit = document.getElementById("kl-modal-unit");
  const inputService = document.getElementById("kl-input-service");
  const inputName = document.getElementById("kl-input-name");
  const inputPhone = document.getElementById("kl-input-phone");
  const inputDate = document.getElementById("kl-input-date");
  const inputQty = document.getElementById("kl-input-qty");
  const inputTime = document.getElementById("kl-input-time");
  const inputNotes = document.getElementById("kl-input-notes");
  const reserveForm = document.getElementById("kl-reserve-form");

  if (inputDate && !inputDate.value) {
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, "0");
    const dd = String(today.getDate()).padStart(2, "0");
    inputDate.min = `${yyyy}-${mm}-${dd}`;
    inputDate.value = `${yyyy}-${mm}-${dd}`;
  }

  function openReserveModal(serviceType, defaultNote = "") {
    if (!modal) return;
    if (inputService && serviceType) {
      const exists = Array.from(inputService.options).some((opt) => opt.value === serviceType);
      inputService.value = exists ? serviceType : "Reservasi Meja / Tempat";
    }
    if (inputNotes && defaultNote) {
      inputNotes.value = defaultNote;
    }
    if (modalUnit) {
      modalUnit.textContent = `Layanan: ${inputService ? inputService.value : serviceType} · Terhubung langsung ke WhatsApp tim Kopi Loa.`;
    }
    modal.hidden = false;
    document.body.style.overflow = "hidden";
    if (inputName) inputName.focus();
  }

  function closeReserveModal() {
    if (!modal) return;
    modal.hidden = true;
    document.body.style.overflow = "";
  }

  if (inputService) {
    inputService.addEventListener("change", () => {
      if (modalUnit) {
        modalUnit.textContent = `Layanan: ${inputService.value} · Terhubung langsung ke WhatsApp tim Kopi Loa.`;
      }
    });
  }

  document.addEventListener("click", (e) => {
    const trigger = e.target.closest("[data-open-reserve]");
    if (trigger) {
      e.preventDefault();
      openReserveModal(trigger.dataset.openReserve, trigger.dataset.reserveNote || "");
    }
    if (e.target.closest("[data-close-modal]")) {
      closeReserveModal();
    }
  });

  if (reserveForm) {
    reserveForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const service = inputService ? inputService.value : "Reservasi Meja / Tempat";
      const name = inputName.value.trim();
      const phone = inputPhone ? inputPhone.value.trim() : "-";
      const date = inputDate ? inputDate.value : "-";
      const qty = Number(inputQty.value || 1);
      const time = inputTime && inputTime.value.trim() ? inputTime.value.trim() : "-";
      const notes = inputNotes && inputNotes.value.trim() ? inputNotes.value.trim() : "-";

      // Simpan data reservasi ke database WordPress REST API
      try {
        await fetch(ORDERS_API_URL, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            menu_name: service,
            price_label: `Tgl: ${date} | Jam: ${time}`,
            customer_name: `${name} (${phone})`,
            qty,
            service_type: service,
            notes
          })
        });
      } catch (_) {
        // Tetap lanjutkan ke WhatsApp walau API tidak tersedia
      }

      const message = [
        "Halo *Kopi Loa Indonesia*! Saya ingin melakukan reservasi / booking event:",
        "",
        `• *Jenis Layanan*: ${service}`,
        `• *Nama*: ${name}`,
        `• *No. HP / WA*: ${phone}`,
        `• *Tanggal*: ${date}`,
        `• *Jam*: ${time}`,
        `• *Perkiraan Tamu*: ${qty} orang`,
        `• *Catatan / Kebutuhan*: ${notes}`
      ].join("\n");

      const waUrl = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(message)}`;
      window.open(waUrl, "_blank", "noopener,noreferrer");
      reserveForm.reset();
      if (inputDate) {
        const today = new Date();
        inputDate.value = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, "0")}-${String(today.getDate()).padStart(2, "0")}`;
      }
      if (inputQty) inputQty.value = "4";
      closeReserveModal();
    });
  }

  // 5. Ulasan & Rating Pelanggan
  const REVIEW_STORAGE_KEY = "kopi_loa_reviews_v1";
  const DEFAULT_REVIEWS = [
    { id: 1, reviewer_name: "Raka Pratama", rating: 5, topic: "Signature Coffee", comment: "Sukoren dan Klepon Coffee-nya juara banget! Tempatnya adem dan nyaman buat WFC lama-lama.", created_at: "2026-12-10" },
    { id: 2, reviewer_name: "Nadia Putri", rating: 5, topic: "Reservasi Meja / Event", comment: "Kemarin booking untuk birthday party kecil-kecilan lewat WA, respon cepat dan tempatnya ditata rapi sekali.", created_at: "2026-12-12" },
    { id: 3, reviewer_name: "Dimas Saputra", rating: 4, topic: "Coffee & Manual Brew", comment: "V60 Special Arabica-nya clean dan aromatik. Harga masih ramah di kantong, cocok buat nongkrong sore.", created_at: "2026-12-14" },
    { id: 4, reviewer_name: "Siti Aisyah", rating: 5, topic: "Food & Snack", comment: "Rice Bowl Chicken Katsu saus Hot Lava bikin nagih, apalagi ditemani Matcha dingin dan Kentang Santuy.", created_at: "2026-12-16" },
    { id: 5, reviewer_name: "Budi Santoso", rating: 5, topic: "Reservasi Meja / Event", comment: "Pernah kerja sama untuk acara gathering kantor di outdoor area. Barista ramah dan pelayanan sangat memuaskan.", created_at: "2026-12-18" },
    { id: 6, reviewer_name: "Alya Rahma", rating: 5, topic: "Non Coffee & Refresher", comment: "Red Velvet dan Regales favoritku! Suasana kedainya hangat, musiknya pas, jadi langganan tiap akhir pekan.", created_at: "2026-12-19" }
  ];

  const RATING_LABELS = {
    1: "1 / 5 · Kurang",
    2: "2 / 5 · Cukup",
    3: "3 / 5 · Baik",
    4: "4 / 5 · Sangat Baik",
    5: "5 / 5 · Luar Biasa"
  };

  const reviewsGrid = document.getElementById("kl-reviews-grid");
  const avgRatingEl = document.getElementById("kl-avg-rating");
  const avgStarsEl = document.getElementById("kl-avg-stars");
  const reviewCountEl = document.getElementById("kl-review-count");
  const ratingBarsEl = document.getElementById("kl-rating-bars");
  const reviewForm = document.getElementById("kl-review-form");
  const reviewRatingInput = document.getElementById("kl-review-rating");
  const starPicker = document.getElementById("kl-star-picker");
  const starLabel = document.getElementById("kl-star-label");
  const reviewFeedback = document.getElementById("kl-review-feedback");

  let activeReviews = [];

  function renderStarsText(rating) {
    const r = Math.max(1, Math.min(5, Math.round(rating)));
    return "★".repeat(r) + "☆".repeat(5 - r);
  }

  function renderReviews(list) {
    activeReviews = Array.isArray(list) ? list : [];
    const total = activeReviews.length;
    const dist = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
    let sum = 0;

    activeReviews.forEach((rev) => {
      const r = Math.max(1, Math.min(5, Number(rev.rating) || 5));
      sum += r;
      dist[r] += 1;
    });

    const avg = total > 0 ? sum / total : 0;
    if (avgRatingEl) avgRatingEl.textContent = total > 0 ? avg.toFixed(1) : "0.0";
    if (avgStarsEl) avgStarsEl.textContent = total > 0 ? renderStarsText(avg) : "☆☆☆☆☆";
    if (reviewCountEl) reviewCountEl.textContent = `Dari ${total} ulasan pelanggan`;

    if (ratingBarsEl) {
      ratingBarsEl.innerHTML = [5, 4, 3, 2, 1]
        .map((star) => {
          const cnt = dist[star] || 0;
          const pct = total > 0 ? Math.round((cnt / total) * 100) : 0;
          return `
            <div class="kl-bar-row">
              <span>${star} ★</span>
              <div class="kl-bar-track"><div class="kl-bar-fill" style="width:${pct}%"></div></div>
              <span>${cnt}</span>
            </div>
          `;
        })
        .join("");
    }

    if (reviewsGrid) {
      if (total === 0) {
        reviewsGrid.innerHTML = `<p style="grid-column:1/-1;text-align:center;color:var(--kl-suede);">Belum ada ulasan. Jadilah yang pertama memberi rating!</p>`;
        return;
      }
      reviewsGrid.innerHTML = activeReviews
        .map((rev) => {
          const dateLabel = (rev.created_at || "").slice(0, 10) || "Baru saja";
          return `
            <article class="kl-review-card">
              <div class="kl-review-head">
                <div class="kl-review-author">
                  <strong>${escapeHtml(rev.reviewer_name)}</strong>
                  <small>${escapeHtml(dateLabel)}</small>
                </div>
                <div class="kl-review-stars" aria-label="${Number(rev.rating)} dari 5 bintang">${renderStarsText(Number(rev.rating))}</div>
              </div>
              <p class="kl-review-comment">“${escapeHtml(rev.comment)}”</p>
              <span class="kl-facility-pill kl-review-topic">${escapeHtml(rev.topic || "Pengalaman Kedai")}</span>
            </article>
          `;
        })
        .join("");
    }
  }

  function getLocalReviews() {
    try {
      const raw = localStorage.getItem(REVIEW_STORAGE_KEY);
      if (raw) {
        const parsed = JSON.parse(raw);
        if (Array.isArray(parsed) && parsed.length > 0) return parsed;
      }
    } catch (_) {}
    return [...DEFAULT_REVIEWS];
  }

  async function loadReviews() {
    try {
      const res = await fetch(REVIEWS_API_URL, { cache: "no-store" });
      if (!res.ok) throw new Error("API unavailable");
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.reviews)) {
        renderReviews(data.reviews);
        return;
      }
    } catch (_) {
      // Fallback to localStorage / default reviews
    }
    renderReviews(getLocalReviews());
  }

  function setStarPickerValue(val) {
    const rating = Math.max(1, Math.min(5, Number(val) || 5));
    if (reviewRatingInput) reviewRatingInput.value = String(rating);
    if (starPicker) {
      starPicker.querySelectorAll(".kl-star-btn").forEach((btn) => {
        btn.classList.toggle("is-active", Number(btn.dataset.rating) <= rating);
      });
    }
    if (starLabel) starLabel.textContent = RATING_LABELS[rating] || `${rating} / 5`;
  }

  if (starPicker) {
    starPicker.addEventListener("click", (e) => {
      const btn = e.target.closest(".kl-star-btn");
      if (btn) setStarPickerValue(btn.dataset.rating);
    });
  }

  if (reviewForm) {
    reviewForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const name = document.getElementById("kl-review-name").value.trim();
      const rating = Number(reviewRatingInput.value || 5);
      const topic = document.getElementById("kl-review-topic").value;
      const comment = document.getElementById("kl-review-comment").value.trim();
      if (!name || !comment) return;

      const submitBtn = document.getElementById("kl-review-submit");
      if (submitBtn) submitBtn.disabled = true;

      let saved = false;
      try {
        const res = await fetch(REVIEWS_API_URL, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            reviewer_name: name,
            rating,
            topic,
            comment
          })
        });
        if (res.ok) {
          const data = await res.json();
          if (data && data.ok && data.review) {
            renderReviews([data.review, ...activeReviews]);
            saved = true;
          }
        }
      } catch (_) {}

      if (!saved) {
        const today = new Date().toISOString().slice(0, 10);
        const localRev = {
          id: Date.now(),
          reviewer_name: name,
          rating,
          topic,
          comment,
          created_at: today
        };
        const updated = [localRev, ...activeReviews];
        try {
          localStorage.setItem(REVIEW_STORAGE_KEY, JSON.stringify(updated));
        } catch (_) {}
        renderReviews(updated);
      }

      reviewForm.reset();
      setStarPickerValue(5);
      if (submitBtn) submitBtn.disabled = false;
      if (reviewFeedback) {
        reviewFeedback.textContent = "Terima kasih! Ulasan Anda berhasil ditambahkan.";
        reviewFeedback.hidden = false;
        setTimeout(() => { reviewFeedback.hidden = true; }, 4000);
      }
    });
  }

  // 4. Gallery Lightbox
  const lightbox = document.getElementById("kl-lightbox");
  const lightboxImg = document.getElementById("kl-lightbox-img");
  const lightboxCaption = document.getElementById("kl-lightbox-caption");

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.hidden = true;
    document.body.style.overflow = "";
  }

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-lightbox-src]");
    if (btn && lightbox) {
      lightboxImg.src = btn.dataset.lightboxSrc;
      lightboxImg.alt = btn.dataset.lightboxCaption || "";
      lightboxCaption.textContent = btn.dataset.lightboxCaption || "";
      lightbox.hidden = false;
      document.body.style.overflow = "hidden";
    }
    if (e.target.closest("[data-close-lightbox]")) {
      closeLightbox();
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeMenuDetail();
      closeReserveModal();
      closeLightbox();
    }
  });

  // 5. Mobile Drawer
  const menuToggle = document.getElementById("kl-menu-toggle");
  const mobileDrawer = document.getElementById("kl-mobile-drawer");
  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener("click", () => {
      const next = mobileDrawer.hidden;
      mobileDrawer.hidden = !next;
      menuToggle.setAttribute("aria-expanded", String(next));
    });
    mobileDrawer.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        mobileDrawer.hidden = true;
        menuToggle.setAttribute("aria-expanded", "false");
      });
    });
  }

  // 6. Live Open/Closed Status (WIB 09:00 - 23:00)
  const statusDot = document.getElementById("kl-status-dot");
  const statusText = document.getElementById("kl-status-text");
  if (statusDot && statusText) {
    try {
      const hourStr = new Intl.DateTimeFormat("en-GB", {
        timeZone: "Asia/Jakarta",
        hour: "2-digit",
        hour12: false
      }).format(new Date());
      const hour = Number(hourStr);
      const isOpen = hour >= 9 && hour < 23;
      statusDot.classList.toggle("is-closed", !isOpen);
      statusText.textContent = isOpen
        ? "Sedang Buka · 09:00 – 23:00 WIB"
        : "Tutup · Buka 09:00 WIB";
    } catch (_) {
      // Fallback text already rendered
    }
  }

  // 7. Scroll Progress, Parallax, Scroll-Spy & Lively Reveal
  const prefersReducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const progressBar = document.getElementById("kl-progress-bar");
  const heroSection = document.querySelector(".kl-hero-bb");
  const storyPhoto = document.querySelector(".kl-story-photo");
  const navLinks = Array.from(document.querySelectorAll(".kl-bb-nav a[href^='#']"));
  const navSections = navLinks
    .map((link) => {
      const id = link.getAttribute("href").slice(1);
      const target = document.getElementById(id);
      return target ? { link, target } : null;
    })
    .filter(Boolean);

  // Floating Back-to-Top button
  const backTopBtn = document.createElement("button");
  backTopBtn.type = "button";
  backTopBtn.className = "kl-back-top";
  backTopBtn.setAttribute("aria-label", "Kembali ke atas");
  backTopBtn.innerHTML = `<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>`;
  backTopBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? "auto" : "smooth" });
  });
  document.body.appendChild(backTopBtn);

  function updateScrollEffects() {
    const scrollY = window.scrollY;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    const ratio = max > 0 ? Math.min(1, Math.max(0, scrollY / max)) : 0;

    if (progressBar) {
      progressBar.style.transform = `scaleX(${ratio})`;
    }

    backTopBtn.classList.toggle("is-visible", scrollY > 520);

    if (!prefersReducedMotion) {
      if (heroSection) {
        const heroH = heroSection.offsetHeight || 600;
        const heroProgress = Math.min(1.2, Math.max(0, scrollY / heroH));
        heroSection.style.setProperty("--kl-hero-p", heroProgress.toFixed(3));
      }

      if (storyPhoto) {
        const rect = storyPhoto.getBoundingClientRect();
        const vh = window.innerHeight || 800;
        if (rect.bottom > 0 && rect.top < vh) {
          const p = (vh - rect.top) / (vh + rect.height) - 0.5;
          storyPhoto.style.setProperty("--kl-story-p", p.toFixed(3));
        }
      }
    }

    if (navSections.length > 0) {
      const marker = scrollY + 140;
      let activeItem = navSections[0];
      for (const item of navSections) {
        if (item.target.offsetTop <= marker) {
          activeItem = item;
        }
      }
      navSections.forEach((item) => {
        item.link.classList.toggle("is-active", item === activeItem && scrollY > 120);
      });
    }
  }

  let scrollTicking = false;
  window.addEventListener("scroll", () => {
    if (scrollTicking) return;
    scrollTicking = true;
    requestAnimationFrame(() => {
      updateScrollEffects();
      scrollTicking = false;
    });
  }, { passive: true });
  updateScrollEffects();

  // Subtle 3D mouse tilt on hero coffee cup (desktop pointer only)
  if (heroSection && !prefersReducedMotion && window.matchMedia && window.matchMedia("(hover: hover)").matches) {
    heroSection.addEventListener("mousemove", (e) => {
      const rect = heroSection.getBoundingClientRect();
      const nx = (e.clientX - rect.left) / rect.width - 0.5;
      const ny = (e.clientY - rect.top) / rect.height - 0.5;
      heroSection.style.setProperty("--kl-tilt-y", `${(nx * 8).toFixed(2)}deg`);
      heroSection.style.setProperty("--kl-tilt-x", `${(-ny * 6).toFixed(2)}deg`);
    });
    heroSection.addEventListener("mouseleave", () => {
      heroSection.style.setProperty("--kl-tilt-y", "0deg");
      heroSection.style.setProperty("--kl-tilt-x", "0deg");
    });
  }

  // Assign stagger indices to grids & filter bars (note: .kl-story-split uses directional CSS)
  document.querySelectorAll(".kl-grid-3, .kl-reviews-grid, .kl-filter-bar").forEach((container) => {
    if (container.classList.contains("kl-reveal")) {
      container.classList.add("kl-reveal-stagger");
      Array.from(container.children).forEach((child, idx) => {
        child.style.setProperty("--kl-i", String(idx));
      });
    }
  });

  // Catalog card scroll-in cascade observer
  var cardObserver = null;
  function observeCatalogCards() {
    const cards = document.querySelectorAll(".kl-unit-card.kl-card-reveal");
    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
      cards.forEach((c) => c.classList.add("is-visible"));
      return;
    }
    if (!cardObserver) {
      cardObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              cardObserver.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.06, rootMargin: "0px 0px -24px 0px" }
      );
    }
    cards.forEach((c) => {
      if (!c.classList.contains("is-hidden")) {
        cardObserver.observe(c);
      }
    });
  }

  const reveals = document.querySelectorAll(".kl-reveal");
  if (!prefersReducedMotion && "IntersectionObserver" in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: "0px 0px -30px 0px" }
    );
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add("is-visible"));
  }

  // Smooth count-up animation for story metrics (e.g. 60+, 14+, 7)
  const metricNumbers = document.querySelectorAll(".kl-metric-box strong");
  if (metricNumbers.length > 0 && !prefersReducedMotion && "IntersectionObserver" in window) {
    const metricIo = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          metricIo.unobserve(el);
          const raw = el.textContent.trim();
          const match = raw.match(/^(\d+)(.*)$/);
          if (!match) return;
          const target = parseInt(match[1], 10);
          const suffix = match[2] || "";
          const duration = 900;
          const start = performance.now();
          function tick(now) {
            const elapsed = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - elapsed, 3);
            el.textContent = `${Math.round(target * eased)}${suffix}`;
            if (elapsed < 1) {
              requestAnimationFrame(tick);
            } else {
              el.textContent = raw;
            }
          }
          requestAnimationFrame(tick);
        });
      },
      { threshold: 0.4 }
    );
    metricNumbers.forEach((el) => metricIo.observe(el));
  }
  // Initial render from static fallback, then hydrate from database API
  renderCatalog(activeMenuItems);
  loadMenusFromApi();
  loadReviews();
})();
