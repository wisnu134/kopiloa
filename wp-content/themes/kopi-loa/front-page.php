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
      <div class="kl-topbar-item kl-topbar-status">
        <span class="kl-status-dot" id="kl-status-dot" aria-hidden="true"></span>
        <span id="kl-status-text">Sedang Buka · <?php echo esc_html($kl_s['hours_weekday']); ?> WIB</span>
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
          <a href="#brew">Manual Brew</a>
          <a href="#reservasi">Reservasi &amp; Event</a>
          <a href="#ulasan">Ulasan</a>
          <a href="#galeri">Galeri</a>
        </nav>

        <div class="kl-bb-actions">
          <a href="#katalog" class="kl-bb-icon-btn" aria-label="Cari menu">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          </a>
          <button
            type="button"
            class="kl-bb-cta-pill"
            data-open-reserve="Reservasi Meja / Tempat"
          >
            Reservasi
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
        <a href="#brew">Manual Brew &amp; Food</a>
        <a href="#reservasi">Reservasi &amp; Event</a>
        <a href="#paket">Paket Nongkrong</a>
        <a href="#ulasan">Ulasan &amp; Rating</a>
        <a href="#galeri">Galeri Suasana</a>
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
            data-open-reserve="Reservasi Meja / Tempat"
            aria-label="Reservasi tempat atau event via WhatsApp"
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

  <!-- Marquee Strip -->
  <div class="kl-marquee" aria-hidden="true">
    <div class="kl-marquee-track">
      <span>SIGNATURE COFFEE</span><span class="kl-dot">·</span>
      <span>MANUAL BREW V60 &amp; JAPANESE</span><span class="kl-dot">·</span>
      <span>REFRESHER TROPICAL</span><span class="kl-dot">·</span>
      <span>NON COFFEE FAVORIT</span><span class="kl-dot">·</span>
      <span>SNACK SANTUY</span><span class="kl-dot">·</span>
      <span>RICE BOWL HANGAT</span><span class="kl-dot">·</span>
      <span>KOPI LOA INDONESIA</span><span class="kl-dot">·</span>
      <span>SIGNATURE COFFEE</span><span class="kl-dot">·</span>
      <span>MANUAL BREW V60 &amp; JAPANESE</span><span class="kl-dot">·</span>
      <span>REFRESHER TROPICAL</span><span class="kl-dot">·</span>
      <span>NON COFFEE FAVORIT</span><span class="kl-dot">·</span>
      <span>SNACK SANTUY</span><span class="kl-dot">·</span>
      <span>RICE BOWL HANGAT</span><span class="kl-dot">·</span>
      <span>KOPI LOA INDONESIA</span><span class="kl-dot">·</span>
    </div>
  </div>

  <!-- Coffee House Story & Highlights Section -->
  <section class="kl-section kl-section-paper" id="tentang">
    <div class="kl-container">
      <div class="kl-story-split kl-reveal">
        <div class="kl-story-visual">
          <div class="kl-story-photo">
            <img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=800&q=72" alt="Barista menyeduh kopi di Kopi Loa Indonesia" />
            <div class="kl-story-photo-badge">
              <span>FRESHLY BREWED</span>
              <strong>Mulai Rp 15.000</strong>
            </div>
          </div>
        </div>

        <div class="kl-story-content">
          <h2>Seduhan Otentik &amp; Ruang Hangat untuk Setiap Cerita.</h2>
          <p class="kl-story-lead">
            Dari racikan kopi susu signature seperti <strong>Sukoren</strong>, <strong>Kopiloa</strong>, dan <strong>Klepon Coffee</strong>, hingga manual brew V60 Arabica, minuman segar non-kopi, serta rice bowl hangat—semuanya diracik segar saat Anda berkunjung.
          </p>

          <div class="kl-story-metrics">
            <div class="kl-metric-box">
              <strong>60+</strong>
              <span>Pilihan Menu</span>
            </div>
            <div class="kl-metric-box">
              <strong>14+</strong>
              <span>Menu Favorit ★</span>
            </div>
            <div class="kl-metric-box">
              <strong>7</strong>
              <span>Kategori Sajian</span>
            </div>
          </div>

          <div class="kl-quick-cats">
            <a href="#katalog" class="kl-quick-cat-pill" data-jump-filter="signature">Signature (6) ↗</a>
            <a href="#katalog" class="kl-quick-cat-pill" data-jump-filter="coffee">Coffee (16) ↗</a>
            <a href="#katalog" class="kl-quick-cat-pill" data-jump-filter="non-coffee">Non Coffee (16) ↗</a>
            <a href="#katalog" class="kl-quick-cat-pill" data-jump-filter="manual-brew">Manual Brew (3) ↗</a>
            <a href="#katalog" class="kl-quick-cat-pill" data-jump-filter="food">Food &amp; Snack (14) ↗</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Main E-Catalog Section -->
  <section class="kl-section kl-section-cream" id="katalog">
    <div class="kl-container">
      <div class="kl-catalog-head kl-reveal">
        <div>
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

      <!-- Dark Session / Info Strip -->
      <div class="kl-session-strip kl-reveal">
        <div class="kl-session-left">
          <span class="kl-session-dot" aria-hidden="true"></span>
          <strong>Info Katalog Menu:</strong>
          <span>Klik kartu menu untuk melihat detail lengkap. <em>Katalog hanya untuk informasi &amp; tidak melayani pemesanan menu online.</em></span>
        </div>
        <div class="kl-session-right" id="kl-visible-count">Menampilkan 60 menu</div>
      </div>

      <!-- 2/3-Column Catalog Grid (populated dynamically by app.js) -->
      <div class="kl-catalog-grid" id="kl-catalog-grid"></div>

      <div class="kl-empty-state" id="kl-empty-state" hidden>
        <h3>Menu tidak ditemukan</h3>
        <p>Coba kata kunci lain atau reset filter kategori untuk melihat semua 60 menu Kopi Loa.</p>
        <button type="button" class="kl-btn-dark" id="kl-reset-filter">Tampilkan Semua Menu</button>
      </div>
    </div>
  </section>

  <!-- Manual Brew, Signature & Food Price Tables (Paper background matching #wahana) -->
  <section class="kl-section kl-section-paper" id="brew">
    <div class="kl-container">
      <div class="kl-section-center kl-reveal">
        <h2>Manual Brew, Signature &amp; Food</h2>
        <p>Ringkasan daftar harga cepat untuk kategori unggulan di kedai kami.</p>
      </div>

      <div class="kl-grid-3 kl-reveal">
        <!-- Card 1: Manual Brew -->
        <article class="kl-activity-card">
          <div class="kl-card-media">
            <img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=520&q=68" alt="Seduhan Manual Brew V60" />
          </div>
          <span class="kl-mono-label">KATEGORI MANUAL BREW</span>
          <h3>Seduhan Klasik &amp; Arabica</h3>
          <p>Diseduh perlahan menggunakan biji kopi pilihan untuk karakter rasa yang bersih dan aromatik.</p>
          <table class="kl-price-table">
            <thead>
              <tr>
                <th>Menu</th>
                <th>Harga</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>Vietnam Drip</td><td>Rp 21.000</td></tr>
              <tr><td>V60 Special Arabica</td><td>Rp 25.000</td></tr>
              <tr><td>Japanese Iced Coffee</td><td>Rp 25.000</td></tr>
            </tbody>
          </table>
        </article>

        <!-- Card 2: Highlighted Signature -->
        <article class="kl-activity-card kl-activity-highlight">
          <div class="kl-card-media">
            <img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=520&q=68" alt="Signature Kopi Loa" />
          </div>
          <span class="kl-mono-label">MENU RECOMMENDED ★</span>
          <h3>Signature Kopi Loa</h3>
          <p>Enam racikan signature andalan yang seluruhnya menjadi menu rekomendasi di kedai kami.</p>
          <table class="kl-price-table">
            <thead>
              <tr>
                <th>Menu</th>
                <th>Harga</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>Sukoren ★</td><td>Rp 26.000</td></tr>
              <tr><td>Kopiloa ★</td><td>Rp 26.000</td></tr>
              <tr><td>Kopi Krim ★</td><td>Rp 25.000</td></tr>
              <tr><td>Nimpuna ★</td><td>Rp 26.000</td></tr>
              <tr><td>Klepon Coffee ★</td><td>Rp 26.000</td></tr>
              <tr><td>Butterscotch ★</td><td>Rp 26.000</td></tr>
            </tbody>
          </table>
        </article>

        <!-- Card 3: Food & Rice Bowl -->
        <article class="kl-activity-card">
          <div class="kl-card-media">
            <img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=520&q=68" alt="Rice Bowl dan Makanan Kopi Loa" />
          </div>
          <span class="kl-mono-label">KATEGORI FOOD</span>
          <h3>Makanan Berat &amp; Rice Bowl</h3>
          <p>Pilihan saus Teriyaki, Blackpepper, atau Hot Lava untuk menemani waktu ngopi Anda.</p>
          <table class="kl-price-table">
            <thead>
              <tr>
                <th>Menu</th>
                <th>Harga</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>Rice Bowl Chicken Katsu</td><td>Rp 28.000</td></tr>
              <tr><td>Rice Bowl Belly</td><td>Rp 33.000</td></tr>
              <tr><td>Spaghetti (Carb / Bolog)</td><td>Rp 28.000</td></tr>
              <tr><td>Honey Chicken Karaage</td><td>Rp 28.000</td></tr>
              <tr><td>Nasi Telor Pontianak</td><td>Rp 25.000</td></tr>
              <tr><td>Mie Goreng / Rebus</td><td>Rp 15.000</td></tr>
            </tbody>
          </table>
        </article>
      </div>
    </div>
  </section>

  <!-- Dark Section: Paket Nongkrong & WFC (matching #edukasi) -->
  <section class="kl-section kl-section-dark" id="paket">
    <div class="kl-container">
      <div class="kl-catalog-head kl-reveal">
        <div>
          <h2>Paket Nongkrong &amp; Sharing</h2>
        </div>

        <div class="kl-filter-bar" role="group" aria-label="Filter paket">
          <button type="button" class="kl-edu-filter-btn is-active" data-edu-filter="all" aria-pressed="true">Semua</button>
          <button type="button" class="kl-edu-filter-btn" data-edu-filter="solo" aria-pressed="false">WFC / Solo</button>
          <button type="button" class="kl-edu-filter-btn" data-edu-filter="sharing" aria-pressed="false">Rame-Rame</button>
        </div>
      </div>

      <div class="kl-grid-3 kl-reveal">
        <article class="kl-dark-card" data-edu-cat="solo">
          <div class="kl-dark-card-head">
            <span class="kl-badge-sorbet">WFC FAVORIT</span>
            <span class="kl-mono-index">01</span>
          </div>
          <h3>Kombo Santuy Solo</h3>
          <p>Pas untuk kerja dari kafe atau me-time sore hari dengan kopi signature dan camilan renyah.</p>
          <div class="kl-note-box-dark">
            1x Sukoren / Kopiloa (26k) + 1x Kentang Santuy (17k)
          </div>
          <div class="kl-dark-price">Rp 43.000 <small>/paket</small></div>
          <button
            type="button"
            class="kl-btn-outline"
            data-open-reserve="Reservasi Meja / Tempat"
            data-reserve-note="Tertarik dengan Kombo Santuy Solo (Sukoren + Kentang Santuy)"
          >
            Tanya &amp; Reservasi via WA ↗
          </button>
        </article>

        <article class="kl-dark-card" data-edu-cat="solo">
          <div class="kl-dark-card-head">
            <span class="kl-badge-sorbet">KENYANG &amp; SEGAR</span>
            <span class="kl-mono-index">02</span>
          </div>
          <h3>Kombo Makan Siang</h3>
          <p>Paduan Rice Bowl hangat pilihan saus dengan minuman Refresher tropis yang menyegarkan.</p>
          <div class="kl-note-box-dark">
            1x Rice Bowl Chicken Katsu (28k) + 1x Mango Tropical (21k)
          </div>
          <div class="kl-dark-price">Rp 49.000 <small>/paket</small></div>
          <button
            type="button"
            class="kl-btn-outline"
            data-open-reserve="Reservasi Meja / Tempat"
            data-reserve-note="Tertarik dengan Kombo Makan Siang (Rice Bowl Katsu + Mango Tropical)"
          >
            Tanya &amp; Reservasi via WA ↗
          </button>
        </article>

        <article class="kl-dark-card" data-edu-cat="sharing">
          <div class="kl-dark-card-head">
            <span class="kl-badge-sorbet">SHARING GROUP</span>
            <span class="kl-mono-index">03</span>
          </div>
          <h3>Paket Rame-Rame</h3>
          <p>Porsi snack besar untuk dinikmati bersama teman tongkrongan, lengkap dengan minuman favorit.</p>
          <div class="kl-note-box-dark">
            1x Paket Rame-rame (30k) + 2x Minuman Signature/Non-Coffee
          </div>
          <div class="kl-dark-price">Mulai Rp 30.000 <small>/snack</small></div>
          <button
            type="button"
            class="kl-btn-outline"
            data-open-reserve="Gathering / Company Event"
            data-reserve-note="Tertarik dengan Paket Rame-rame untuk rombongan"
          >
            Tanya &amp; Reservasi via WA ↗
          </button>
        </article>
      </div>
    </div>
  </section>

  <!-- Reservasi Tempat & Pemesanan Event Section -->
  <section class="kl-section kl-section-cream" id="reservasi">
    <div class="kl-container">
      <div class="kl-section-center kl-reveal">
        <h2>Reservasi Tempat &amp; Berbagai Event</h2>
        <p>Pesan tempat/meja atau konsultasikan kebutuhan booth kopi &amp; catering event Anda langsung melalui WhatsApp tim Kopi Loa.</p>
      </div>

      <div class="kl-grid-3 kl-reveal">
        <article class="kl-event-card">
          <div class="kl-meta-head">
            <span class="kl-badge kl-badge-dark">DINE-IN</span>
            <span class="kl-mono-index">01</span>
          </div>
          <h3>Reservasi Tempat / Meja</h3>
          <p>Amankan meja untuk nongkrong, WFC, arisan kecil, atau kumpul bersama keluarga dan teman tanpa khawatir kehabisan tempat.</p>
          <div class="kl-facility-list">
            <span class="kl-facility-pill">Indoor / Outdoor</span>
            <span class="kl-facility-pill">Grup &amp; WFC</span>
          </div>
          <button type="button" class="kl-btn-dark kl-btn-full" data-open-reserve="Reservasi Meja / Tempat">
            Reservasi via WA ↗
          </button>
        </article>

        <article class="kl-event-card">
          <div class="kl-meta-head">
            <span class="kl-badge">SPESIAL</span>
            <span class="kl-mono-index">02</span>
          </div>
          <h3>Wedding &amp; Lamaran</h3>
          <p>Hadirkan pengalaman coffee bar elegan dan hangat di hari bahagia pernikahan, akad, resepsi, maupun acara lamaran Anda.</p>
          <div class="kl-facility-list">
            <span class="kl-facility-pill">Wedding</span>
            <span class="kl-facility-pill">Coffee Bar</span>
          </div>
          <button type="button" class="kl-btn-dark kl-btn-full" data-open-reserve="Wedding / Lamaran">
            Booking via WA ↗
          </button>
        </article>

        <article class="kl-event-card">
          <div class="kl-meta-head">
            <span class="kl-badge">PERAYAAN</span>
            <span class="kl-mono-index">03</span>
          </div>
          <h3>Birthday Party</h3>
          <p>Rayakan ulang tahun dengan suasana hangat, pilihan minuman favorit tamu, serta area yang bisa disesuaikan untuk dekorasi.</p>
          <div class="kl-facility-list">
            <span class="kl-facility-pill">Birthday Party</span>
            <span class="kl-facility-pill">Custom Dekor</span>
          </div>
          <button type="button" class="kl-btn-dark kl-btn-full" data-open-reserve="Birthday Party">
            Booking via WA ↗
          </button>
        </article>

        <article class="kl-event-card">
          <div class="kl-meta-head">
            <span class="kl-badge">KELUARGA</span>
            <span class="kl-mono-index">04</span>
          </div>
          <h3>Khitanan &amp; Tasyakuran</h3>
          <p>Layanan sajian kopi, non-coffee, dan camilan untuk menyempurnakan acara khitanan, syukuran rumah, maupun pengajian.</p>
          <div class="kl-facility-list">
            <span class="kl-facility-pill">Khitanan</span>
            <span class="kl-facility-pill">Tasyakuran</span>
          </div>
          <button type="button" class="kl-btn-dark kl-btn-full" data-open-reserve="Khitanan / Tasyakuran">
            Booking via WA ↗
          </button>
        </article>

        <article class="kl-event-card">
          <div class="kl-meta-head">
            <span class="kl-badge">CORPORATE</span>
            <span class="kl-mono-index">05</span>
          </div>
          <h3>Gathering &amp; Company Event</h3>
          <p>Cocok untuk meeting kantor, seminar, komunitas, reuni, hingga outing perusahaan dengan paket minuman skala besar.</p>
          <div class="kl-facility-list">
            <span class="kl-facility-pill">Gathering</span>
            <span class="kl-facility-pill">Company Event</span>
          </div>
          <button type="button" class="kl-btn-dark kl-btn-full" data-open-reserve="Gathering / Company Event">
            Booking via WA ↗
          </button>
        </article>

        <article class="kl-event-card">
          <div class="kl-meta-head">
            <span class="kl-badge">POP-UP</span>
            <span class="kl-mono-index">06</span>
          </div>
          <h3>Event Outdoor &amp; Bazaar</h3>
          <p>Kami siap hadir membuka booth kopi di event outdoor, festival musik, bazzar kampus, car free day, dan acara lainnya.</p>
          <div class="kl-facility-list">
            <span class="kl-facility-pill">Event Outdoor</span>
            <span class="kl-facility-pill">Bazaar &amp; Dll</span>
          </div>
          <button type="button" class="kl-btn-dark kl-btn-full" data-open-reserve="Event Outdoor / Bazaar">
            Booking via WA ↗
          </button>
        </article>
      </div>
    </div>
  </section>

  <!-- Ulasan & Rating Section -->
  <section class="kl-section kl-section-paper" id="ulasan">
    <div class="kl-container">
      <div class="kl-section-center kl-reveal">
        <h2>Apa Kata Pelanggan Kami</h2>
        <p>Bagikan pengalaman ngopi, suasana kedai, atau acara event Anda bersama Kopi Loa Indonesia.</p>
      </div>

      <div class="kl-reviews-layout kl-reveal">
        <!-- Summary Card -->
        <aside class="kl-rating-summary">
          <span class="kl-mono-label">RATING RATA-RATA</span>
          <div class="kl-rating-score-row">
            <strong id="kl-avg-rating">5.0</strong>
            <span>/ 5.0</span>
          </div>
          <div class="kl-stars-display" id="kl-avg-stars" aria-label="Rating rata-rata">★★★★★</div>
          <p class="kl-rating-count" id="kl-review-count">Dari 0 ulasan pelanggan</p>

          <div class="kl-rating-bars" id="kl-rating-bars"></div>
        </aside>

        <!-- Write Review Form -->
        <div class="kl-review-form-card">
          <span class="kl-mono-label">TULIS ULASAN ANDA</span>
          <h3>Beri Rating &amp; Ceritakan Pengalaman</h3>
          <form id="kl-review-form">
            <div class="kl-form-group">
              <span class="kl-form-label">Pilih Rating Bintang</span>
              <div class="kl-star-picker" id="kl-star-picker" role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang">
                <button type="button" class="kl-star-btn is-active" data-rating="1" aria-label="1 bintang">★</button>
                <button type="button" class="kl-star-btn is-active" data-rating="2" aria-label="2 bintang">★</button>
                <button type="button" class="kl-star-btn is-active" data-rating="3" aria-label="3 bintang">★</button>
                <button type="button" class="kl-star-btn is-active" data-rating="4" aria-label="4 bintang">★</button>
                <button type="button" class="kl-star-btn is-active" data-rating="5" aria-label="5 bintang">★</button>
                <span class="kl-star-label" id="kl-star-label">5 / 5 · Luar Biasa</span>
              </div>
              <input type="hidden" id="kl-review-rating" value="5" />
            </div>

            <div class="kl-form-row">
              <div>
                <label for="kl-review-name">Nama Anda</label>
                <input type="text" id="kl-review-name" required maxlength="120" placeholder="Cth: Raka Pratama" />
              </div>
              <div>
                <label for="kl-review-topic">Topik / Kategori</label>
                <select id="kl-review-topic">
                  <option value="Signature Coffee">Signature Coffee</option>
                  <option value="Coffee & Manual Brew">Coffee &amp; Manual Brew</option>
                  <option value="Non Coffee & Refresher">Non Coffee &amp; Refresher</option>
                  <option value="Food & Snack">Food &amp; Snack</option>
                  <option value="Suasana & WFC">Suasana &amp; WFC</option>
                  <option value="Reservasi Meja / Event">Reservasi Meja / Event</option>
                </select>
              </div>
            </div>

            <div class="kl-form-group">
              <label for="kl-review-comment">Ulasan</label>
              <textarea id="kl-review-comment" rows="3" required maxlength="1000" placeholder="Tulis pengalaman Anda tentang menu, pelayanan, atau suasana di Kopi Loa..."></textarea>
            </div>

            <div class="kl-review-form-actions">
              <button type="submit" class="kl-btn-dark" id="kl-review-submit">Kirim Ulasan</button>
              <span class="kl-review-feedback" id="kl-review-feedback" hidden></span>
            </div>
          </form>
        </div>
      </div>

      <!-- Review Cards Grid -->
      <div class="kl-grid-3 kl-reviews-grid kl-reveal" id="kl-reviews-grid"></div>
    </div>
  </section>

  <!-- Gallery Section (matching #galeri) -->
  <section class="kl-section kl-section-paper" id="galeri">
    <div class="kl-container">
      <div class="kl-section-center kl-reveal">
        <h2>Momen &amp; Seduhan di Kopi Loa</h2>
        <p>Klik foto di bawah untuk melihat tampilan lebih besar.</p>
      </div>

      <div class="kl-grid-3 kl-reveal">
        <?php for ($i = 1; $i <= 3; $i++): ?>
          <figure class="kl-gallery-card">
            <button type="button" class="kl-gallery-btn" data-lightbox-src="<?php echo esc_url($kl_s["gallery_{$i}_img"]); ?>" data-lightbox-caption="<?php echo esc_attr($kl_s["gallery_{$i}_cap"]); ?>">
              <img loading="lazy" decoding="async" src="<?php echo esc_url($kl_s["gallery_{$i}_img"]); ?>" alt="<?php echo esc_attr($kl_s["gallery_{$i}_cap"]); ?>" />
            </button>
            <figcaption><?php echo esc_html($kl_s["gallery_{$i}_cap"]); ?></figcaption>
          </figure>
        <?php endfor; ?>
      </div>
    </div>
  </section>

  <!-- Bottom CTA Banner (#kontak) -->
  <section class="kl-section kl-section-paper kl-cta-wrap" id="kontak">
    <div class="kl-container">
      <div class="kl-cta-banner kl-reveal">
        <div class="kl-cta-copy">
          <h2>Mau Reservasi Meja atau Event?</h2>
          <p>Hubungi kami langsung melalui WhatsApp untuk reservasi tempat/meja maupun booking event (wedding, birthday party, khitanan, tasyakuran, gathering, outdoor event, bazaar, dll).</p>
        </div>
        <div class="kl-cta-actions">
          <button
            type="button"
            class="kl-btn-dark"
            data-open-reserve="Reservasi Meja / Tempat"
          >
            Reservasi via WhatsApp ↗
          </button>
          <a href="https://instagram.com/kopiloaindonesia" target="_blank" rel="noopener noreferrer" class="kl-btn-outline-dark">
            Instagram @kopiloaindonesia
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 4-Column Footer -->
  <footer class="kl-footer">
    <div class="kl-container">
      <div class="kl-footer-grid">
        <div>
          <div class="kl-footer-brand">
            <strong><?php echo esc_html($kl_s['hero_top'] . ' ' . $kl_s['hero_bottom']); ?></strong>
            <span><?php echo esc_html($kl_s['instagram']); ?></span>
          </div>
          <p class="kl-footer-desc"><?php echo esc_html($kl_s['footer_desc']); ?></p>
        </div>

        <div>
          <h4>Jelajahi</h4>
          <ul>
            <li><a href="#tentang">Tentang Kami</a></li>
            <li><a href="#katalog">E-Katalog Menu</a></li>
            <li><a href="#brew">Manual Brew &amp; Food</a></li>
            <li><a href="#reservasi">Reservasi &amp; Event</a></li>
            <li><a href="#ulasan">Ulasan &amp; Rating</a></li>
            <li><a href="#galeri">Galeri</a></li>
          </ul>
        </div>

        <div>
          <h4>Jam Operasional</h4>
          <ul class="kl-hours-list">
            <li><span>Senin – Jumat</span><strong><?php echo esc_html($kl_s['hours_weekday']); ?></strong></li>
            <li><span>Sabtu – Minggu</span><strong><?php echo esc_html($kl_s['hours_weekend']); ?></strong></li>
            <li><span>Last Order</span><strong><?php echo esc_html($kl_s['hours_last_order']); ?></strong></li>
          </ul>
        </div>

        <div>
          <h4>Sosial Media</h4>
          <div class="kl-social-list">
            <a href="#reservasi" class="kl-social-item" data-open-reserve="Reservasi Meja / Tempat">
              <span class="kl-social-icon kl-icon-wa">
                <?php if (!empty($kl_s['social_wa_icon'])): ?>
                  <img src="<?php echo esc_url($kl_s['social_wa_icon']); ?>" alt="WhatsApp" />
                <?php else: ?>
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                <?php endif; ?>
              </span>
              <span><?php echo esc_html($kl_s['social_wa_label']); ?></span>
            </a>

            <a href="<?php echo esc_url($kl_s['instagram_url']); ?>" target="_blank" rel="noopener noreferrer" class="kl-social-item">
              <span class="kl-social-icon kl-icon-ig">
                <?php if (!empty($kl_s['social_ig_icon'])): ?>
                  <img src="<?php echo esc_url($kl_s['social_ig_icon']); ?>" alt="Instagram" />
                <?php else: ?>
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                <?php endif; ?>
              </span>
              <span><?php echo esc_html($kl_s['instagram']); ?></span>
            </a>

            <a href="<?php echo esc_url($kl_s['social_extra_url']); ?>" class="kl-social-item" <?php echo strpos($kl_s['social_extra_url'], 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
              <span class="kl-social-icon kl-icon-tt">
                <?php if (!empty($kl_s['social_extra_icon'])): ?>
                  <img src="<?php echo esc_url($kl_s['social_extra_icon']); ?>" alt="<?php echo esc_attr($kl_s['social_extra_label']); ?>" />
                <?php else: ?>
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                <?php endif; ?>
              </span>
              <span><?php echo esc_html($kl_s['social_extra_label']); ?></span>
            </a>
          </div>
        </div>
      </div>

      <div class="kl-footer-bottom">
        <span><?php echo esc_html($kl_s['copyright']); ?></span>
        <div style="display:flex;gap:1.25rem;align-items:center;">
          <a href="<?php echo esc_url(admin_url('admin.php?page=kopi-loa-admin')); ?>">Kelola Menu &amp; Pesanan</a>
          <a href="#top">Kembali ke Atas ↑</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Menu Detail Popup Modal (Read-only, No Ordering) -->
  <div class="kl-modal" id="kl-menu-detail-modal" hidden role="dialog" aria-modal="true" aria-labelledby="kl-detail-title">
    <div class="kl-modal-backdrop" data-close-detail></div>
    <div class="kl-modal-panel kl-detail-panel">
      <button type="button" class="kl-modal-close" data-close-detail aria-label="Tutup detail menu">×</button>
      <div class="kl-detail-grid">
        <div class="kl-detail-media">
          <img id="kl-detail-img" src="" alt="" />
          <div class="kl-detail-media-overlay">
            <span class="kl-badge kl-badge-dark" id="kl-detail-cat">Signature</span>
            <span class="kl-detail-rec-pill" id="kl-detail-rec" hidden>★ Menu Rekomendasi</span>
          </div>
        </div>
        <div class="kl-detail-body">
          <span class="kl-eyebrow">DETAIL SAJIAN KOPI LOA</span>
          <h3 id="kl-detail-title">Nama Menu</h3>
          <div class="kl-detail-price">
            <strong id="kl-detail-price">Rp 0</strong>
            <span id="kl-detail-unit">/cup</span>
          </div>
          <p class="kl-detail-desc" id="kl-detail-desc"></p>
          <div class="kl-facility-list" id="kl-detail-tags"></div>
          <div class="kl-detail-specs">
            <div class="kl-spec-item">
              <span>Penyajian</span>
              <strong>Freshly Made</strong>
            </div>
            <div class="kl-spec-item">
              <span>Ketersediaan</span>
              <strong>Dine-in Kedai</strong>
            </div>
          </div>
          <div class="kl-readonly-notice">
            <strong>Katalog Informasi:</strong> Menu ini tidak melayani pemesanan online. Silakan datang langsung ke kedai Kopi Loa Indonesia untuk menikmati sajian ini.
          </div>
          <button type="button" class="kl-btn-dark kl-btn-full" data-close-detail>Tutup Detail Menu</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Reservasi Tempat & Event WhatsApp Modal -->
  <div class="kl-modal" id="kl-reserve-modal" hidden role="dialog" aria-modal="true" aria-labelledby="kl-modal-title">
    <div class="kl-modal-backdrop" data-close-modal></div>
    <div class="kl-modal-panel kl-reserve-panel">
      <button type="button" class="kl-modal-close" data-close-modal aria-label="Tutup modal">×</button>
      <div class="kl-reserve-header">
        <span class="kl-eyebrow kl-eyebrow-sorbet">RESERVASI &amp; EVENT VIA WHATSAPP</span>
        <h3 id="kl-modal-title">Reservasi Tempat / Event</h3>
        <p class="kl-modal-unit" id="kl-modal-unit">Lengkapi detail di bawah untuk terhubung langsung ke WhatsApp tim Kopi Loa.</p>
      </div>

      <form id="kl-reserve-form" class="kl-reserve-form-body">
        <div class="kl-form-group">
          <label for="kl-input-service">Jenis Reservasi / Event</label>
          <select id="kl-input-service" required>
            <option value="Reservasi Meja / Tempat">Reservasi Meja / Tempat (Dine-in / WFC)</option>
            <option value="Wedding / Lamaran">Wedding / Akad / Lamaran</option>
            <option value="Birthday Party">Birthday Party / Surprise</option>
            <option value="Khitanan / Tasyakuran">Khitanan / Tasyakuran</option>
            <option value="Gathering / Company Event">Gathering / Company Event / Arisan</option>
            <option value="Event Outdoor / Bazaar">Event Outdoor / Bazaar / Festival</option>
            <option value="Event Lainnya">Event Lainnya (Sebutkan di Catatan)</option>
          </select>
        </div>

        <div class="kl-form-row">
          <div>
            <label for="kl-input-name">Nama Lengkap</label>
            <input type="text" id="kl-input-name" required placeholder="Nama Anda / Perusahaan" />
          </div>
          <div>
            <label for="kl-input-phone">No. WhatsApp / HP</label>
            <input type="tel" id="kl-input-phone" required placeholder="08xxxxxxxxxx" />
          </div>
        </div>

        <div class="kl-form-row">
          <div>
            <label for="kl-input-date">Tanggal Acara / Kedatangan</label>
            <input type="date" id="kl-input-date" required />
          </div>
          <div>
            <label for="kl-input-qty">Perkiraan Jumlah Tamu</label>
            <input type="number" id="kl-input-qty" min="1" value="4" required />
          </div>
        </div>

        <div class="kl-form-group">
          <label for="kl-input-time">Jam Acara / Kedatangan (Opsional)</label>
          <input type="text" id="kl-input-time" placeholder="Cth: 16:00 WIB atau Pagi – Siang" />
        </div>

        <div class="kl-form-group">
          <label for="kl-input-notes">Catatan / Kebutuhan Khusus (Opsional)</label>
          <textarea id="kl-input-notes" rows="2" placeholder="Cth: Area outdoor, konsep coffee bar, jumlah cup, atau lokasi event"></textarea>
        </div>

        <button type="submit" class="kl-btn-dark kl-btn-full">Kirim Reservasi ke WhatsApp ↗</button>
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


