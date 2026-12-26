<!doctype html><?php /* Template Name: Kopi Loa E-Katalog */ $kl_s = kl_get_settings(); ?><html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kopi Loa Indonesia — E-Katalog Menu Kedai Kopi</title>
  <meta name="description" content="E-katalog resmi Kopi Loa Indonesia (@kopiloaindonesia). Jelajahi 60+ menu Signature Coffee, Manual Brew, Refresher, Non Coffee, Snack, dan Rice Bowl. Pesan langsung via WhatsApp." />

  <!-- Google Fonts matching reference typography -->
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
  <!-- Top Scroll Progress Bar -->
  <div class="kl-scroll-progress" aria-hidden="true">
    <span id="kl-progress-bar"></span>
  </div>

  <!-- Top Announcement Bar -->
  <div class="kl-topbar">
    <div class="kl-container kl-topbar-inner">
      <div class="kl-topbar-item">
        <span><?php echo esc_html($kl_s['topbar_left']); ?></span>
      </div>
      <div class="kl-topbar-item kl-topbar-right">
        <span><?php echo esc_html($kl_s['topbar_right']); ?></span>
      </div>
    </div>
  </div>

  <!-- Top Hero Section (Cappuccino Editorial Style) -->
  <section class="kl-hero-bb" id="top">
    <div class="kl-container">
      <!-- Clean Top Navigation -->
      <header class="kl-bb-header">
        <a href="#top" class="kl-bb-brand" aria-label="<?php echo esc_attr($kl_s['brand_left'] . ' ' . $kl_s['brand_right']); ?>">
          <?php if (!empty($kl_s['logo_url'])): ?>
            <img src="<?php echo esc_url($kl_s['logo_url']); ?>" alt="<?php echo esc_attr($kl_s['brand_left'] . ' ' . $kl_s['brand_right']); ?>" style="height:40px;width:auto;object-fit:contain;" />
          <?php else: ?>
            <span><?php echo esc_html($kl_s['brand_left']); ?></span><span class="kl-bb-amp">&amp;</span><span><?php echo esc_html($kl_s['brand_right']); ?></span>
          <?php endif; ?>
        </a>

        <nav class="kl-bb-nav" aria-label="Navigasi Utama">
          <a href="#tentang">Tentang</a>
          <a href="#katalog">Katalog Menu</a>
          <a href="#kontak">Kontak</a>
        </nav>

        <div class="kl-bb-actions">
          <a href="#katalog" class="kl-bb-icon-btn" aria-label="Cari menu">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          </a>
          <button
            type="button"
            class="kl-bb-cta-pill"
            data-reserve-unit="Reservasi Meja / Order Cepat"
            data-reserve-price="Menu Pilihan"
          >
            Kontak
          </button>

          <button
            type="button"
            class="kl-menu-toggle kl-bb-toggle"
            id="kl-menu-toggle"
            aria-expanded="false"
            aria-controls="kl-mobile-drawer"
            aria-label="Buka menu navigasi"
          >
            <span></span>
            <span></span>
          </button>
        </div>
      </header>

      <!-- Mobile Nav Drawer -->
      <div class="kl-mobile-drawer" id="kl-mobile-drawer" hidden>
        <a href="#tentang">Tentang Kopi Loa</a>
        <a href="#katalog">E-Katalog Menu</a>
        <a href="#kontak">Kontak &amp; Lokasi</a>
      </div>

      <!-- Bold Layered Hero Stage -->
      <div class="kl-bb-stage">
        <div class="kl-bb-headline" aria-hidden="false">
          <div class="kl-bb-line-top">
            <span class="kl-bb-giant kl-bb-giant-top"><?php echo esc_html($kl_s['hero_top']); ?></span>
          </div>
          <div class="kl-bb-line-bottom kl-bb-giant"><?php echo esc_html($kl_s['hero_bottom']); ?></div>
        </div>

        <!-- Center Splash Cup Image -->
        <div class="kl-bb-cup-wrap">
          <img
            src="<?php echo esc_url($kl_s['hero_image']); ?>"
            alt="<?php echo esc_attr($kl_s['hero_top'] . ' ' . $kl_s['hero_bottom']); ?>"
            fetchpriority="high"
            decoding="async"
            class="kl-bb-cup"
          />
          <button
            type="button"
            class="kl-bb-burst"
            data-reserve-unit="Order Menu Signature <?php echo esc_attr($kl_s['hero_top']); ?>"
            data-reserve-price="Mulai Rp 25.000"
            aria-label="Pesan sekarang via WhatsApp"
          >
            <span><?php echo nl2br(esc_html($kl_s['hero_burst'])); ?></span>
          </button>
        </div>

        <!-- Left Info Block -->
        <div class="kl-bb-left-info">
          <strong><?php echo esc_html($kl_s['hero_title']); ?></strong>
          <p><?php echo esc_html($kl_s['hero_desc']); ?></p>
          <a href="#katalog" class="kl-bb-cta-pill"><?php echo esc_html($kl_s['hero_cta_text']); ?></a>
          <div class="kl-bb-rating">
            <span><?php echo esc_html($kl_s['hero_meta']); ?></span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Bento Section -->
  <section class="kl-section kl-section-paper" id="tentang">
    <div class="kl-container">
      <div class="kl-about-head kl-reveal">
        <span class="kl-eyebrow">01 / TENTANG KOPI LOA</span>
        <h2>
          Tempat singgah untuk
          <span class="kl-inline-badge" aria-hidden="true">☕</span>
          kopi otentik, obrolan hangat, dan
          <span class="kl-inline-badge" aria-hidden="true">🌿</span>
          momen santai setiap hari.
        </h2>
      </div>

      <div class="kl-bento-3 kl-reveal">
        <!-- Col 1: Full-bleed photo card -->
        <div class="kl-bento-photo">
          <img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=600&q=68" alt="Barista menyeduh kopi di Kopi Loa Indonesia" />
          <div class="kl-bento-photo-overlay">
            <div class="kl-bento-top-tag">
              <span>MENU HARIAN</span>
              <span>@KOPILOAINDONESIA</span>
            </div>
            <div class="kl-bento-inner-card">
              <span class="kl-mono-label">HARGA TERJANGKAU</span>
              <strong>Mulai Rp 15.000</strong>
              <p>Nikmati kopi signature, non-coffee segar, hingga rice bowl mengenyangkan tanpa bikin kantong tipis.</p>
            </div>
          </div>
        </div>

        <!-- Col 2: Story Card -->
        <div class="kl-bento-story">
          <span class="kl-mono-label">FILOSOFI SEDUH</span>
          <div class="kl-big-stat">60+</div>
          <p class="kl-story-quote">
            “Dari racikan kopi susu signature seperti Sukoren &amp; Nimpuna, hingga manual brew V60 dan camilan lokal—setiap menu diracik segar saat dipesan.”
          </p>
          <div class="kl-story-foot">
            <span>Freshly Brewed</span>
            <span>Made to Order</span>
          </div>
        </div>

        <!-- Col 3: Stacked 2-card column -->
        <div class="kl-bento-stack">
          <div class="kl-bento-sorbet">
            <span class="kl-mono-label">MENU RECOMMENDED</span>
            <div class="kl-big-stat">14+</div>
            <p>Pilihan favorit pelanggan dengan tanda khusus bintang rekomendasi di e-katalog kami.</p>
          </div>
          <div class="kl-bento-dark">
            <span class="kl-mono-label">KATEGORI LENGKAP</span>
            <div class="kl-big-stat">7</div>
            <p>Signature, Coffee, Refresher, Non Coffee, Manual Brew, Snack, dan Food.</p>
          </div>
        </div>
      </div>

      <!-- 4-Column Quick Category Tiles -->
      <div class="kl-cat-grid kl-reveal">
        <a href="#katalog" class="kl-cat-tile kl-tile-1" data-jump-filter="signature">
          <span class="kl-mono-label">01 · SIGNATURE</span>
          <h3>Racikan Khas Kopi Loa</h3>
          <p>Sukoren, Kopiloa, Kopi Krim, Nimpuna, Klepon Coffee &amp; Butterscotch.</p>
          <span class="kl-tile-link">Lihat 6 Menu ↗</span>
        </a>
        <a href="#katalog" class="kl-cat-tile kl-tile-2" data-jump-filter="coffee">
          <span class="kl-mono-label">02 · COFFEE</span>
          <h3>Espresso &amp; Flavored</h3>
          <p>Americano, Cappucino, Pandan, Sukomel, Sukoco hingga Cocoloa Delight.</p>
          <span class="kl-tile-link">Lihat 16 Menu ↗</span>
        </a>
        <a href="#katalog" class="kl-cat-tile kl-tile-3" data-jump-filter="non-coffee">
          <span class="kl-mono-label">03 · NON COFFEE &amp; FRESHER</span>
          <h3>Segar Tanpa Kafein</h3>
          <p>Matcha, Naraya, Red Velvet, Regales, Thai Tea &amp; Squash Tropical.</p>
          <span class="kl-tile-link">Lihat 21 Menu ↗</span>
        </a>
        <a href="#katalog" class="kl-cat-tile kl-tile-4" data-jump-filter="food">
          <span class="kl-mono-label">04 · FOOD &amp; SNACK</span>
          <h3>Rice Bowl &amp; Camilan</h3>
          <p>Chicken Katsu, Belly Bowl, Spaghetti, Nasi Telor Pontianak &amp; Paket Rame.</p>
          <span class="kl-tile-link">Lihat 14 Menu ↗</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Main E-Catalog Section (Sage #DCE7BE matching #gazebo) -->
  <section class="kl-section kl-section-sage" id="katalog">
    <div class="kl-container">
      <div class="kl-catalog-head kl-reveal">
        <div>
          <span class="kl-eyebrow">02 / E-KATALOG MENU</span>
          <h2>Daftar Menu Kopi Loa</h2>
        </div>

        <div class="kl-catalog-controls">
          <div class="kl-search-wrap">
            <input
              type="search"
              id="kl-menu-search"
              placeholder="Cari menu (cth: Sukoren, Matcha, Katsu)..."
              aria-label="Cari menu Kopi Loa"
            />
          </div>
          <label class="kl-rec-toggle">
            <input type="checkbox" id="kl-rec-only" />
            <span>★ Recommended Saja</span>
          </label>
        </div>
      </div>

      <!-- Category Filter Pills -->
      <div class="kl-filter-bar kl-reveal" role="group" aria-label="Filter kategori menu">
        <button type="button" class="kl-filter-btn is-active" data-filter="all" aria-pressed="true">Semua (60)</button>
        <button type="button" class="kl-filter-btn" data-filter="signature" aria-pressed="false">Signature (6)</button>
        <button type="button" class="kl-filter-btn" data-filter="coffee" aria-pressed="false">Coffee (16)</button>
        <button type="button" class="kl-filter-btn" data-filter="refresher" aria-pressed="false">Refresher (5)</button>
        <button type="button" class="kl-filter-btn" data-filter="non-coffee" aria-pressed="false">Non Coffee (16)</button>
        <button type="button" class="kl-filter-btn" data-filter="manual-brew" aria-pressed="false">Manual Brew (3)</button>
        <button type="button" class="kl-filter-btn" data-filter="snack" aria-pressed="false">Snack (7)</button>
        <button type="button" class="kl-filter-btn" data-filter="food" aria-pressed="false">Food (7)</button>
      </div>

      <!-- Dark Session / Ordering Strip -->
      <div class="kl-session-strip kl-reveal">
        <div class="kl-session-left">
          <span class="kl-session-dot" aria-hidden="true"></span>
          <strong>Info Katalog Menu:</strong>
          <span>Pilih menu favorit Anda. <em>Tersedia untuk dine-in &amp; pesan antar online.</em></span>
          <span class="kl-delivery-badges">
            <span class="kl-delivery-pill kl-delivery-grab">Available on GrabFood</span>
            <span class="kl-delivery-pill kl-delivery-go">Available on GoFood</span>
          </span>
        </div>
        <div class="kl-session-right" id="kl-visible-count">Menampilkan 60 menu</div>
      </div>

      <!-- 3-Column Catalog Grid (populated dynamically by app.js) -->
      <div class="kl-grid-3" id="kl-catalog-grid"></div>

      <div class="kl-empty-state" id="kl-empty-state" hidden>
        <h3>Menu tidak ditemukan</h3>
        <p>Coba kata kunci lain atau reset filter kategori untuk melihat semua 60 menu Kopi Loa.</p>
        <button type="button" class="kl-btn-dark" id="kl-reset-filter">Tampilkan Semua Menu</button>
      </div>
    </div>
  </section>

  <!-- Bottom CTA Banner (#kontak) -->
  <section class="kl-section kl-section-paper kl-cta-wrap" id="kontak">
    <div class="kl-container">
      <div class="kl-cta-banner kl-reveal">
        <div class="kl-cta-copy">
          <span class="kl-eyebrow">06 / KONTAK &amp; PEMESANAN</span>
          <h2>Siap Ngopi atau Pesan Rame-Rame?</h2>
          <p>Hubungi kami langsung melalui WhatsApp untuk pemesanan cepat, take-away, atau reservasi tempat bersama teman dan komunitas.</p>
        </div>
        <div class="kl-cta-actions">
          <button
            type="button"
            class="kl-btn-dark"
            data-reserve-unit="Pemesanan Menu Kopi Loa"
            data-reserve-price="Custom Order"
          >
            Pesan via WhatsApp ↗
          </button>
          <a href="https://instagram.com/kopiloaindonesia" target="_blank" rel="noopener noreferrer" class="kl-btn-outline-dark">
            Instagram @kopiloaindonesia
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Dark Espresso Editorial Footer -->
  <footer class="kl-footer">
    <div class="kl-container">
      <div class="kl-footer-top">
        <div class="kl-footer-identity">
          <div class="kl-footer-brand">
            <strong><?php echo esc_html($kl_s['hero_top'] . ' ' . $kl_s['hero_bottom']); ?></strong>
            <span class="kl-footer-handle"><?php echo esc_html($kl_s['instagram']); ?></span>
          </div>
          <p class="kl-footer-desc"><?php echo esc_html($kl_s['footer_desc']); ?></p>

          <div class="kl-social-pills">
            <a href="#kontak" class="kl-social-pill" data-reserve-unit="Chat Kasir Kopi Loa" data-reserve-price="-">
              <span class="kl-social-icon kl-icon-wa">WA</span>
              <span>WhatsApp Order</span>
            </a>
            <a href="<?php echo esc_url($kl_s['instagram_url']); ?>" target="_blank" rel="noopener noreferrer" class="kl-social-pill">
              <span class="kl-social-icon kl-icon-ig">IG</span>
              <span><?php echo esc_html($kl_s['instagram']); ?></span>
            </a>
            <a href="#katalog" class="kl-social-pill">
              <span class="kl-social-icon kl-icon-tt">KL</span>
              <span>E-Katalog Digital</span>
            </a>
          </div>
        </div>

        <div class="kl-footer-hours-card">
          <h4>Jam Operasional Kedai</h4>
          <ul class="kl-hours-list">
            <li><span>Senin – Jumat</span><strong><?php echo esc_html($kl_s['hours_weekday']); ?></strong></li>
            <li><span>Sabtu – Minggu</span><strong><?php echo esc_html($kl_s['hours_weekend']); ?></strong></li>
            <li><span>Last Order</span><strong><?php echo esc_html($kl_s['hours_last_order']); ?></strong></li>
          </ul>
        </div>
      </div>

      <div class="kl-footer-bottom">
        <span><?php echo esc_html($kl_s['copyright']); ?></span>
        <div class="kl-footer-links">
          <a href="<?php echo esc_url(admin_url('admin.php?page=kopi-loa-admin')); ?>">Kelola Menu &amp; Pesanan</a>
          <a href="#top">Kembali ke Atas ↑</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Quick-Order WhatsApp Modal -->
  <div class="kl-modal" id="kl-reserve-modal" hidden role="dialog" aria-modal="true" aria-labelledby="kl-modal-title">
    <div class="kl-modal-backdrop" data-close-modal></div>
    <div class="kl-modal-panel">
      <button type="button" class="kl-modal-close" data-close-modal aria-label="Tutup modal">×</button>
      <span class="kl-eyebrow">ORDER VIA WHATSAPP</span>
      <h3 id="kl-modal-title">Kirim Pesanan</h3>
      <p class="kl-modal-unit" id="kl-modal-unit">Menu: Sukoren</p>

      <form id="kl-reserve-form">
        <input type="hidden" id="kl-input-unit" />
        <input type="hidden" id="kl-input-price" />

        <div class="kl-form-row">
          <div>
            <label for="kl-input-name">Nama Pemesan</label>
            <input type="text" id="kl-input-name" required placeholder="Nama Anda" />
          </div>
          <div>
            <label for="kl-input-qty">Jumlah Porsi / Cup</label>
            <input type="number" id="kl-input-qty" min="1" value="1" required />
          </div>
        </div>

        <div class="kl-form-group">
          <label for="kl-input-notes">Catatan / Varian (Opsional)</label>
          <input type="text" id="kl-input-notes" placeholder="Cth: Iced, Less Sugar, atau Saus Teriyaki" />
        </div>

        <div class="kl-form-group">
          <span class="kl-form-label">Pilih Layanan</span>
          <div class="kl-radio-grid">
            <label class="kl-radio-card">
              <input type="radio" name="service" value="Dine-in / Makan di Tempat" checked />
              <span>Dine-in / Meja</span>
            </label>
            <label class="kl-radio-card">
              <input type="radio" name="service" value="Takeaway / Ambil Sendiri" />
              <span>Takeaway / Pick-up</span>
            </label>
          </div>
        </div>

        <button type="submit" class="kl-btn-dark kl-btn-full">Kirim ke WhatsApp ↗</button>
      </form>
    </div>
  </div>

  <!-- Gallery Lightbox Modal -->
  <div class="kl-lightbox" id="kl-lightbox" hidden role="dialog" aria-modal="true" aria-label="Pratinjau Foto">
    <div class="kl-lightbox-backdrop" data-close-lightbox></div>
    <button type="button" class="kl-lightbox-close" data-close-lightbox aria-label="Tutup foto">×</button>
    <div class="kl-lightbox-content">
      <img id="kl-lightbox-img" src="" alt="" />
      <p id="kl-lightbox-caption"></p>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>


