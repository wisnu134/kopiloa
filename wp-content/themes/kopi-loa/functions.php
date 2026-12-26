<?php
/**
 * Kopi Loa Indonesia WordPress Theme Functions
 *
 * - Enqueues Google Fonts, theme style.css, and deferred assets/app.js
 * - Creates & auto-seeds custom WordPress DB tables ({prefix}kl_categories, {prefix}kl_menus, {prefix}kl_orders)
 * - Registers REST API endpoints:
 *     GET  /wp-json/kopi-loa/v1/menus
 *     POST /wp-json/kopi-loa/v1/orders
 * - Provides a tabbed WP Admin panel ("Kopi Loa") with native WordPress Media Library
 *   uploaders to easily edit Logo, Header, Hero, Footer, Gallery, Category Photos, Menus & Orders.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('KL_THEME_VERSION', '1.2.8');

function kl_default_settings(): array
{
    $theme_uri = get_template_directory_uri();
    return [
        // Branding & Topbar
        'logo_url'       => '',
        'brand_left'     => 'kopi',
        'brand_right'    => 'loa',
        'topbar_left'    => 'KOPI LOA INDONESIA · @KOPILOAINDONESIA',
        'topbar_right'   => 'Dine-in · Takeaway · Order via WhatsApp',
        'instagram'      => '@kopiloaindonesia',
        'instagram_url'  => 'https://instagram.com/kopiloaindonesia',
        'wa_number'      => '6281234567890',

        // Hero
        'hero_top'       => 'Kopi Loa',
        'hero_bottom'    => 'Indonesia',
        'hero_image'     => $theme_uri . '/assets/hero-coffee.png',
        'hero_title'     => 'Single-Origin & Signature',
        'hero_desc'      => 'Paduan espresso pilihan, susu creamy, dan racikan lokal khas Kopi Loa — diseduh segar setiap hari untuk menemani momen santaimu.',
        'hero_cta_text'  => 'Lihat Katalog Menu ↘',
        'hero_burst'     => "Order\nnow",
        'hero_meta'      => '@kopiloaindonesia · Buka 09:00 – 23:00 WIB',
        'story_image'    => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=800&q=72',

        // Footer
        'footer_desc'        => 'Kedai kopi dengan 60+ pilihan menu Signature, Coffee, Refresher, Non Coffee, Manual Brew, Snack, dan Food.',
        'hours_weekday'      => '09:00 – 23:00',
        'hours_weekend'      => '09:00 – 23:30',
        'hours_last_order'   => '22:30 WIB',
        'copyright'          => '© 2026 Kopi Loa Indonesia. Seluruh hak cipta dilindungi.',
        'social_wa_label'    => 'WhatsApp Reservasi',
        'social_wa_icon'     => '',
        'social_ig_icon'     => '',
        'social_extra_label' => 'E-Katalog Digital',
        'social_extra_url'   => '#katalog',
        'social_extra_icon'  => '',

        // Gallery (3 items)
        'gallery_1_img' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=960&q=75',
        'gallery_1_cap' => 'Signature Coffee · Sukoren & Kopiloa',
        'gallery_2_img' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=960&q=75',
        'gallery_2_cap' => 'Manual Brew · V60 Special Arabica',
        'gallery_3_img' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=960&q=75',
        'gallery_3_cap' => 'Suasana Kedai · Nyaman untuk WFC & Kumpul',

        // Default category images (used when a menu item doesn't have its own photo)
        'cat_img_signature'   => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=420&q=65',
        'cat_img_coffee'      => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=420&q=65',
        'cat_img_refresher'   => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=420&q=65',
        'cat_img_non-coffee'  => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=420&q=65',
        'cat_img_manual-brew' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=420&q=65',
        'cat_img_snack'       => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=420&q=65',
        'cat_img_food'        => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=420&q=65',
    ];
}

function kl_get_settings(): array
{
    $defaults = kl_default_settings();
    $saved = get_option('kl_site_settings', []);
    if (!is_array($saved)) {
        $saved = [];
    }
    $merged = array_merge($defaults, $saved);

    // Respect legacy wa_number option if saved previously
    $legacy_wa = get_option('kl_wa_number', '');
    if ($legacy_wa && empty($saved['wa_number'])) {
        $merged['wa_number'] = $legacy_wa;
    }

    return $merged;
}

function kl_get_category_images(): array
{
    $s = kl_get_settings();
    return [
        'signature'   => $s['cat_img_signature'],
        'coffee'      => $s['cat_img_coffee'],
        'refresher'   => $s['cat_img_refresher'],
        'non-coffee'  => $s['cat_img_non-coffee'],
        'manual-brew' => $s['cat_img_manual-brew'],
        'snack'       => $s['cat_img_snack'],
        'food'        => $s['cat_img_food'],
    ];
}

function kl_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
}
add_action('after_setup_theme', 'kl_theme_setup');

function kl_get_menus_from_db(): array
{
    global $wpdb;
    $t_menu = $wpdb->prefix . 'kl_menus';
    $rows = $wpdb->get_results("SELECT * FROM {$t_menu} WHERE is_available = 1 ORDER BY id ASC", ARRAY_A);
    if (!$rows) {
        return [];
    }
    return array_map(function (array $row): array {
        $tags = json_decode((string) ($row['tags_json'] ?? '[]'), true);
        return [
            'id'           => (int) $row['id'],
            'cat'          => (string) $row['category_slug'],
            'name'         => (string) $row['name'],
            'price'        => (int) $row['price_k'],
            'rec'          => ((int) $row['is_recommended']) === 1,
            'is_available' => ((int) $row['is_available']) === 1,
            'note'         => (string) $row['note'],
            'tags'         => is_array($tags) ? array_values($tags) : [],
            'image_url'    => $row['image_url'] ?: null,
        ];
    }, $rows);
}

function kl_enqueue_assets(): void
{
    $settings = kl_get_settings();

    wp_enqueue_style(
        'kopi-loa-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Fredoka:wght@600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'kopi-loa-style',
        get_stylesheet_uri(),
        ['kopi-loa-fonts'],
        (string) filemtime(get_stylesheet_directory() . '/style.css')
    );

    wp_enqueue_script(
        'kopi-loa-app',
        get_template_directory_uri() . '/assets/app.js',
        [],
        (string) filemtime(get_template_directory() . '/assets/app.js'),
        ['in_footer' => true, 'strategy' => 'defer']
    );

    wp_localize_script('kopi-loa-app', 'KOPI_LOA_CONFIG', [
        'menusUrl'       => esc_url_raw(set_url_scheme(rest_url('kopi-loa/v1/menus'))),
        'ordersUrl'      => esc_url_raw(set_url_scheme(rest_url('kopi-loa/v1/orders'))),
        'reviewsUrl'     => esc_url_raw(set_url_scheme(rest_url('kopi-loa/v1/reviews'))),
        'waNumber'       => $settings['wa_number'],
        'adminUrl'       => esc_url_raw(admin_url('admin.php?page=kopi-loa-admin')),
        'categoryImages' => kl_get_category_images(),
        'initialMenus'   => kl_get_menus_from_db(),
    ]);
}
add_action('wp_enqueue_scripts', 'kl_enqueue_assets');

/**
 * Add preconnect hints for faster Google Fonts & image CDN loading,
 * and trim unnecessary default WordPress emoji assets.
 */
add_action('wp_head', function (): void {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" />' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
    echo '<link rel="preconnect" href="https://images.unsplash.com" crossorigin />' . "\n";
}, 1);

add_action('init', function (): void {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
});

/**
 * Enqueue WP Media Library only on the Kopi Loa admin page.
 */
add_action('admin_enqueue_scripts', function (string $hook): void {
    if (strpos($hook, 'kopi-loa-admin') === false) {
        return;
    }
    wp_enqueue_media();
});

/**
 * AJAX handler for instant per-menu photo & data updates in WP Admin.
 */
add_action('wp_ajax_kl_update_menu_photo', function (): void {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'Akses ditolak.'], 403);
    }
    check_ajax_referer('kl_admin_nonce', '_wpnonce');

    global $wpdb;
    $t_menu = $wpdb->prefix . 'kl_menus';
    $id     = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        wp_send_json_error(['message' => 'ID menu tidak valid.'], 400);
    }

    $raw_url = trim((string) wp_unslash($_POST['image_url'] ?? ''));
    $img     = $raw_url !== '' ? esc_url_raw($raw_url) : null;
    $price_k = max(1, (int) ($_POST['price_k'] ?? 1));
    $rec     = !empty($_POST['is_recommended']) ? 1 : 0;
    $avail   = !empty($_POST['is_available']) ? 1 : 0;

    $updated = $wpdb->update($t_menu, [
        'image_url'      => $img,
        'price_k'        => $price_k,
        'is_recommended' => $rec,
        'is_available'   => $avail,
    ], ['id' => $id]);

    if ($updated === false) {
        wp_send_json_error(['message' => $wpdb->last_error ?: 'Gagal menyimpan ke database.'], 500);
    }

    wp_send_json_success([
        'id'        => $id,
        'image_url' => $img ?: '',
    ]);
});

/**
 * Automatically compress & convert uploaded raster images (JPG/PNG/BMP) to WebP.
 * Also downscales oversized photos (>1920px) so uploads stay lightweight.
 */
function kl_compress_upload_to_webp(array $upload, string $context = 'upload'): array
{
    if (!empty($upload['error']) || empty($upload['file']) || empty($upload['type'])) {
        return $upload;
    }

    $convertible_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/bmp'];
    if (!in_array(strtolower($upload['type']), $convertible_types, true)) {
        return $upload;
    }

    if (!file_exists($upload['file']) || !wp_image_editor_supports(['mime_type' => 'image/webp'])) {
        return $upload;
    }

    $editor = wp_get_image_editor($upload['file']);
    if (is_wp_error($editor)) {
        return $upload;
    }

    $size = $editor->get_size();
    if (!is_wp_error($size) && (!empty($size['width']) && !empty($size['height']))) {
        $max_dim = 1920;
        if ($size['width'] > $max_dim || $size['height'] > $max_dim) {
            $editor->resize($max_dim, $max_dim, false);
        }
    }

    $editor->set_quality(82);

    $path_info = pathinfo($upload['file']);
    $dir = $path_info['dirname'] ?? '';
    $base_name = $path_info['filename'] ?? 'image';
    $webp_filename = wp_unique_filename($dir, $base_name . '.webp');
    $webp_path = trailingslashit($dir) . $webp_filename;

    $saved = $editor->save($webp_path, 'image/webp');
    if (is_wp_error($saved) || empty($saved['path']) || !file_exists($saved['path'])) {
        return $upload;
    }

    // Remove original uncompressed file after WebP is safely written
    if ($saved['path'] !== $upload['file'] && file_exists($upload['file'])) {
        @unlink($upload['file']);
    }

    $url_dir = dirname($upload['url']);
    $upload['file'] = $saved['path'];
    $upload['url'] = trailingslashit($url_dir) . basename($saved['path']);
    $upload['type'] = 'image/webp';

    return $upload;
}
add_filter('wp_handle_upload', 'kl_compress_upload_to_webp', 10, 2);

/**
 * Create & auto-seed Kopi Loa tables in the active WordPress database.
 */
function kl_install_db(): void
{
    global $wpdb;
    $charset = $wpdb->get_charset_collate();

    $t_cat    = $wpdb->prefix . 'kl_categories';
    $t_menu   = $wpdb->prefix . 'kl_menus';
    $t_order  = $wpdb->prefix . 'kl_orders';
    $t_review = $wpdb->prefix . 'kl_reviews';

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta("CREATE TABLE {$t_cat} (
        slug VARCHAR(40) NOT NULL,
        name VARCHAR(80) NOT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        PRIMARY KEY  (slug)
    ) {$charset};");

    dbDelta("CREATE TABLE {$t_menu} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        category_slug VARCHAR(40) NOT NULL,
        name VARCHAR(120) NOT NULL,
        price_k INT UNSIGNED NOT NULL,
        is_recommended TINYINT(1) NOT NULL DEFAULT 0,
        is_available TINYINT(1) NOT NULL DEFAULT 1,
        note VARCHAR(255) NOT NULL DEFAULT '',
        tags_json VARCHAR(255) NOT NULL DEFAULT '[]',
        image_url VARCHAR(500) DEFAULT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY category_slug (category_slug)
    ) {$charset};");

    dbDelta("CREATE TABLE {$t_order} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        menu_name VARCHAR(180) NOT NULL,
        price_label VARCHAR(60) NOT NULL DEFAULT '',
        customer_name VARCHAR(120) NOT NULL,
        qty INT UNSIGNED NOT NULL DEFAULT 1,
        service_type VARCHAR(80) NOT NULL DEFAULT 'Dine-in',
        notes VARCHAR(255) NOT NULL DEFAULT '',
        status VARCHAR(20) NOT NULL DEFAULT 'pending',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) {$charset};");

    dbDelta("CREATE TABLE {$t_review} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        reviewer_name VARCHAR(120) NOT NULL,
        rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
        topic VARCHAR(120) NOT NULL DEFAULT 'Umum',
        comment TEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) {$charset};");

    // Ensure image_url column exists on legacy tables where dbDelta may have skipped ALTER
    $col_exists = $wpdb->get_results($wpdb->prepare("SHOW COLUMNS FROM {$t_menu} LIKE %s", 'image_url'));
    if (empty($col_exists)) {
        $wpdb->query("ALTER TABLE {$t_menu} ADD COLUMN image_url VARCHAR(500) DEFAULT NULL");
    }

    if ((int) $wpdb->get_var("SELECT COUNT(*) FROM {$t_cat}") === 0) {
        $cats = [
            ['signature', 'Signature', 1],
            ['coffee', 'Coffee', 2],
            ['refresher', 'Refresher', 3],
            ['non-coffee', 'Non Coffee', 4],
            ['manual-brew', 'Manual Brew', 5],
            ['snack', 'Snack', 6],
            ['food', 'Food', 7],
        ];
        foreach ($cats as $c) {
            $wpdb->insert($t_cat, ['slug' => $c[0], 'name' => $c[1], 'sort_order' => $c[2]]);
        }
    }

    if ((int) $wpdb->get_var("SELECT COUNT(*) FROM {$t_menu}") === 0) {
        $items = [
            ['signature', 'Sukoren', 26, 1, 'Racikan signature kopi susu khas Kopi Loa.', '["Signature","Iced / Hot"]'],
            ['signature', 'Kopiloa', 26, 1, 'House blend andalan dengan karakter creamy seimbang.', '["Signature","Best Seller"]'],
            ['signature', 'Kopi Krim', 25, 1, 'Perpaduan espresso lembut dan krim manis gurih.', '["Signature","Creamy"]'],
            ['signature', 'Nimpuna', 26, 1, 'Racikan spesial dengan sentuhan manis aromatik.', '["Signature","Favorit"]'],
            ['signature', 'Klepon Coffee', 26, 1, 'Sensasi pandan, gula aren & kelapa dalam segelas kopi.', '["Signature","Lokal Twist"]'],
            ['signature', 'Butterscotch', 26, 1, 'Kopi susu gurih dengan karamel butterscotch.', '["Signature","Sweet & Savory"]'],
            ['coffee', 'Americano', 22, 0, 'Espresso klasik dengan air mineral dingin atau panas.', '["Iced / Hot","Classic"]'],
            ['coffee', 'Americano Lychee', 23, 0, 'Segarnya Americano berpadu manis buah leci.', '["Fruity Coffee","Iced"]'],
            ['coffee', 'Americano Berry', 24, 0, 'Americano segar dengan sentuhan rasa berry.', '["Fruity Coffee","Iced"]'],
            ['coffee', 'Cafe Latte', 23, 0, 'Espresso lembut dengan susu segar steamed.', '["Iced / Hot","Milky"]'],
            ['coffee', 'Cappucino', 23, 1, 'Keseimbangan espresso, susu, dan foam tebal.', '["Iced / Hot","Classic"]'],
            ['coffee', 'Vanilla Coffee', 26, 0, 'Kopi susu dengan aroma sirup vanila klasik.', '["Flavored","Iced / Hot"]'],
            ['coffee', 'Pandan Coffee', 26, 0, 'Aroma daun pandan wangi berpadu dengan espresso susu.', '["Flavored","Aromatik"]'],
            ['coffee', 'Sukomel (Caramel Machiato)', 26, 0, 'Susu karamel lembut dengan siraman espresso.', '["Caramel","Iced / Hot"]'],
            ['coffee', 'Salted Caramel Coffee', 25, 0, 'Manis gurih karamel laut dan kopi susu.', '["Salted Caramel","Iced"]'],
            ['coffee', 'Matcha Coffee', 27, 0, 'Dirty matcha dengan shot espresso pilihan.', '["Fusion","Matcha + Espresso"]'],
            ['coffee', 'Sukoco (Kopi Coklat)', 27, 0, 'Perpaduan kopi susu dan cokelat pekat.', '["Mocha","Iced / Hot"]'],
            ['coffee', 'Avocado Coffee', 25, 0, 'Kopi susu creamy dengan rasa alpukat lembut.', '["Flavored","Creamy"]'],
            ['coffee', 'Taro Coffee', 25, 0, 'Uniknya taro manis berpadu dengan espresso.', '["Flavored","Iced"]'],
            ['coffee', 'Strawberry Coffee', 25, 0, 'Kesegaran stroberi dan susu dalam racikan kopi.', '["Fruity","Iced"]'],
            ['coffee', 'Sukory (Kopi Blueberry)', 26, 0, 'Kopi susu dengan sentuhan manis asam blueberry.', '["Fruity","Iced"]'],
            ['coffee', 'Cocoloa Delight (Coconut Coffee)', 26, 0, 'Kopi tropis dengan gurihnya kelapa segar.', '["Tropical","Iced"]'],
            ['refresher', 'Squash Strawberry', 21, 0, 'Minuman soda segar rasa stroberi.', '["Sparkling","Iced"]'],
            ['refresher', 'Squash Orange', 21, 0, 'Soda jeruk segar pelepas dahaga.', '["Sparkling","Citrus"]'],
            ['refresher', 'Sunrise White', 22, 0, 'Mocktail segar bernuansa cerah dan ringan.', '["Mocktail","Iced"]'],
            ['refresher', 'Sunrise Tropical', 22, 0, 'Paduan buah tropis yang menyegarkan.', '["Tropical","Iced"]'],
            ['refresher', 'Mango Tropical', 21, 0, 'Kesegaran mangga tropis manis dan ringan.', '["Mango","Iced"]'],
            ['non-coffee', 'Naraya', 27, 0, 'Minuman non-kopi spesial racikan Kopi Loa.', '["Special","Non Coffee"]'],
            ['non-coffee', 'Matcha', 25, 1, 'Matcha Jepang autentik dengan susu segar.', '["Creamy","Iced / Hot"]'],
            ['non-coffee', 'Choco Matcha', 27, 0, 'Layer cokelat rich dan matcha lembut.', '["Fusion","Iced"]'],
            ['non-coffee', 'Choco Banana', 26, 1, 'Cokelat klasik dengan aroma pisang manis.', '["Sweet","Iced"]'],
            ['non-coffee', 'Red Velvet', 24, 1, 'Minuman red velvet creamy favorit banyak tamu.', '["Creamy","Iced / Hot"]'],
            ['non-coffee', 'Cokelat', 26, 0, 'Cokelat pekat yang hangat atau dingin menyegarkan.', '["Classic","Iced / Hot"]'],
            ['non-coffee', 'Taro', 23, 0, 'Susu taro lembut berwarna ungu pastel.', '["Milky","Iced"]'],
            ['non-coffee', 'Regales', 22, 1, 'Susu segar dengan remahan biskuit Marie Regal.', '["Biscuit","Iced"]'],
            ['non-coffee', 'Milky Lychee', 22, 0, 'Susu manis lembut dengan buah leci.', '["Milky","Iced"]'],
            ['non-coffee', 'Blueberry Milk', 23, 0, 'Susu segar berpadu selai blueberry.', '["Fruity Milk","Iced"]'],
            ['non-coffee', 'Blueberry Yakult', 22, 0, 'Segarnya Yakult dan blueberry yang ringan.', '["Probiotic","Iced"]'],
            ['non-coffee', 'Thai Tea', 20, 1, 'Teh Thailand autentik dengan susu kental manis.', '["Tea","Iced"]'],
            ['non-coffee', 'Lemon Tea', 19, 0, 'Teh segar dengan perasan lemon.', '["Tea","Iced / Hot"]'],
            ['non-coffee', 'Lychee Tea', 19, 0, 'Es teh manis dengan buah leci utuh.', '["Tea","Iced"]'],
            ['non-coffee', 'Honey Lemon Tea', 22, 0, 'Teh madu alami dan lemon yang menenangkan.', '["Honey","Iced / Hot"]'],
            ['non-coffee', 'Air Mineral', 6, 0, 'Air mineral kemasan dingin atau suhu ruang.', '["Mineral","600ml"]'],
            ['manual-brew', 'Vietnam Drip', 21, 0, 'Seduhan klasik drip dengan susu kental manis.', '["Drip","Iced / Hot"]'],
            ['manual-brew', 'V60 Special Arabica', 25, 0, 'Pour-over V60 menggunakan biji Arabica pilihan.', '["Pour Over","Single Origin"]'],
            ['manual-brew', 'Japanese', 25, 0, 'Seduhan V60 langsung di atas es untuk rasa crisp.', '["Iced Filter","Aromatik"]'],
            ['snack', 'Kentang Santuy', 17, 0, 'Kentang goreng renyah cocok untuk teman ngobrol.', '["Crispy","Snack"]'],
            ['snack', 'Paket Rame-rame', 30, 0, 'Platter camilan porsi besar untuk sharing.', '["Sharing","Best Value"]'],
            ['snack', 'Paket Campur Seru', 26, 0, 'Aneka camilan gurih dalam satu piring.', '["Mix Platter","Snack"]'],
            ['snack', 'Tahu Rembuk', 20, 0, 'Tahu goreng gurih bumbu spesial hangat.', '["Gurih","Hangat"]'],
            ['snack', 'Singkong Renyah', 20, 0, 'Singkong goreng empuk di dalam, renyah di luar.', '["Lokal","Renyah"]'],
            ['snack', 'Cireng Salju', 15, 0, 'Cireng renyah lengkap dengan sambal rujak.', '["Sambal Rujak","Snack"]'],
            ['snack', 'Pisang Manis Kress', 15, 0, 'Pisang goreng manis renyah teman minum kopi.', '["Manis","Hangat"]'],
            ['food', 'Rice Bowl Chicken Katsu', 28, 0, 'Pilihan saus: Teriyaki, Blackpepper, atau Hot Lava.', '["Teriyaki","Blackpepper","Hot Lava"]'],
            ['food', 'Rice Bowl Belly', 33, 0, 'Pilihan saus: Teriyaki, Blackpepper, atau Hot Lava.', '["Teriyaki","Blackpepper","Hot Lava"]'],
            ['food', 'Spaghetti', 28, 0, 'Pilihan saus: Carbonara creamy atau Bolognese.', '["Carbonara","Bolognese"]'],
            ['food', 'Honey Chicken Karaage', 28, 0, 'Ayam karaage renyah berbalut saus madu gurih.', '["Rice / Main","Honey Glaze"]'],
            ['food', 'Nasi Telor Pontianak', 25, 0, 'Nasi hangat dengan telur ceplok bumbu kecap khas.', '["Comfort Food","Hangat"]'],
            ['food', 'Mie Goreng / Rebus', 15, 0, 'Mie instan olahan kedai, bisa goreng atau kuah.', '["Goreng","Rebus"]'],
            ['food', 'Telur', 5, 0, 'Tambahan telur ceplok atau dadar untuk makanan.', '["Add-on","Ekstra"]'],
        ];
        foreach ($items as $row) {
            $wpdb->insert($t_menu, [
                'category_slug'  => $row[0],
                'name'           => $row[1],
                'price_k'        => $row[2],
                'is_recommended' => $row[3],
                'note'           => $row[4],
                'tags_json'      => $row[5],
            ]);
        }
    }

    if ((int) $wpdb->get_var("SELECT COUNT(*) FROM {$t_review}") === 0) {
        $reviews = [
            ['Raka Pratama', 5, 'Signature Coffee', 'Sukoren dan Klepon Coffee-nya juara banget! Tempatnya adem dan nyaman buat WFC lama-lama.'],
            ['Nadia Putri', 5, 'Reservasi Meja / Event', 'Kemarin booking untuk birthday party kecil-kecilan lewat WA, respon cepat dan tempatnya ditata rapi sekali.'],
            ['Dimas Saputra', 4, 'Coffee & Manual Brew', 'V60 Special Arabica-nya clean dan aromatik. Harga masih ramah di kantong, cocok buat nongkrong sore.'],
            ['Siti Aisyah', 5, 'Food & Snack', 'Rice Bowl Chicken Katsu saus Hot Lava bikin nagih, apalagi ditemani Matcha dingin dan Kentang Santuy.'],
            ['Budi Santoso', 5, 'Reservasi Meja / Event', 'Pernah kerja sama untuk acara gathering kantor di outdoor area. Barista ramah dan pelayanan sangat memuaskan.'],
            ['Alya Rahma', 5, 'Non Coffee & Refresher', 'Red Velvet dan Regales favoritku! Suasana kedainya hangat, musiknya pas, jadi langganan tiap akhir pekan.'],
        ];
        foreach ($reviews as $rev) {
            $wpdb->insert($t_review, [
                'reviewer_name' => $rev[0],
                'rating'        => $rev[1],
                'topic'         => $rev[2],
                'comment'       => $rev[3],
            ]);
        }
    }

    update_option('kl_db_version', KL_THEME_VERSION);
}
add_action('after_switch_theme', 'kl_install_db');
add_action('init', function (): void {
    if (get_option('kl_db_version') !== KL_THEME_VERSION) {
        kl_install_db();
    }
});

/**
 * REST API Routes
 */
add_action('rest_api_init', function (): void {
    register_rest_route('kopi-loa/v1', '/menus', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function (): WP_REST_Response {
            global $wpdb;
            $t_cat = $wpdb->prefix . 'kl_categories';

            $items = kl_get_menus_from_db();
            $cats = $wpdb->get_results("SELECT slug, name, sort_order FROM {$t_cat} ORDER BY sort_order ASC", ARRAY_A);

            $res = new WP_REST_Response([
                'ok'         => true,
                'driver'     => 'wordpress-wpdb',
                'categories' => $cats ?: [],
                'count'      => count($items),
                'items'      => $items,
            ], 200);
            $res->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            return $res;
        },
    ]);

    register_rest_route('kopi-loa/v1', '/orders', [
        'methods'             => 'POST',
        'permission_callback' => '__return_true',
        'callback'            => function (WP_REST_Request $request): WP_REST_Response {
            global $wpdb;
            $t_order = $wpdb->prefix . 'kl_orders';

            $menu_name     = sanitize_text_field((string) $request->get_param('menu_name'));
            $price_label   = sanitize_text_field((string) $request->get_param('price_label'));
            $customer_name = sanitize_text_field((string) $request->get_param('customer_name'));
            $qty           = max(1, (int) $request->get_param('qty'));
            $service_type  = sanitize_text_field((string) $request->get_param('service_type')) ?: 'Dine-in';
            $notes         = sanitize_text_field((string) $request->get_param('notes'));

            if ($menu_name === '' || $customer_name === '') {
                return new WP_REST_Response(['ok' => false, 'error' => 'Menu dan nama wajib diisi.'], 422);
            }

            $wpdb->insert($t_order, [
                'menu_name'     => $menu_name,
                'price_label'   => $price_label,
                'customer_name' => $customer_name,
                'qty'           => $qty,
                'service_type'  => $service_type,
                'notes'         => $notes,
                'status'        => 'pending',
            ]);

            return new WP_REST_Response([
                'ok' => true,
                'id' => (int) $wpdb->insert_id,
            ], 201);
        },
    ]);

    register_rest_route('kopi-loa/v1', '/reviews', [
        [
            'methods'             => 'GET',
            'permission_callback' => '__return_true',
            'callback'            => function (): WP_REST_Response {
                global $wpdb;
                $t_review = $wpdb->prefix . 'kl_reviews';
                $rows = $wpdb->get_results("SELECT * FROM {$t_review} ORDER BY id DESC LIMIT 200", ARRAY_A) ?: [];
                $reviews = array_map(function (array $row): array {
                    return [
                        'id'            => (int) $row['id'],
                        'reviewer_name' => (string) $row['reviewer_name'],
                        'rating'        => max(1, min(5, (int) $row['rating'])),
                        'topic'         => (string) ($row['topic'] ?? 'Umum'),
                        'comment'       => (string) $row['comment'],
                        'created_at'    => (string) ($row['created_at'] ?? ''),
                    ];
                }, $rows);

                return new WP_REST_Response([
                    'ok'      => true,
                    'count'   => count($reviews),
                    'reviews' => $reviews,
                ], 200);
            },
        ],
        [
            'methods'             => 'POST',
            'permission_callback' => '__return_true',
            'callback'            => function (WP_REST_Request $request): WP_REST_Response {
                global $wpdb;
                $t_review = $wpdb->prefix . 'kl_reviews';

                $name    = sanitize_text_field((string) $request->get_param('reviewer_name'));
                $rating  = (int) $request->get_param('rating');
                $topic   = sanitize_text_field((string) $request->get_param('topic')) ?: 'Pengalaman Kedai';
                $comment = sanitize_textarea_field((string) $request->get_param('comment'));

                if ($name === '' || $comment === '') {
                    return new WP_REST_Response(['ok' => false, 'error' => 'Nama dan ulasan wajib diisi.'], 422);
                }
                if ($rating < 1 || $rating > 5) {
                    return new WP_REST_Response(['ok' => false, 'error' => 'Rating harus antara 1 sampai 5 bintang.'], 422);
                }

                $wpdb->insert($t_review, [
                    'reviewer_name' => mb_substr($name, 0, 120),
                    'rating'        => $rating,
                    'topic'         => mb_substr($topic, 0, 120),
                    'comment'       => mb_substr($comment, 0, 1000),
                ]);

                $id = (int) $wpdb->insert_id;
                $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$t_review} WHERE id = %d", $id), ARRAY_A);

                return new WP_REST_Response([
                    'ok'     => true,
                    'review' => [
                        'id'            => (int) $row['id'],
                        'reviewer_name' => (string) $row['reviewer_name'],
                        'rating'        => (int) $row['rating'],
                        'topic'         => (string) $row['topic'],
                        'comment'       => (string) $row['comment'],
                        'created_at'    => (string) $row['created_at'],
                    ],
                ], 201);
            },
        ],
    ]);
});

/**
 * Helper to render an image field with WP Media Library picker button.
 */
function kl_render_media_field(string $name, string $label, string $value, string $desc = ''): void
{
    $id = 'kl_media_' . preg_replace('/[^a-z0-9_]/i', '_', $name);
    ?>
    <div class="kl-adm-field">
        <label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label>
        <div class="kl-adm-media-row">
            <img src="<?php echo esc_url($value); ?>" class="kl-adm-thumb" id="<?php echo esc_attr($id); ?>_prev" alt="" style="<?php echo $value ? '' : 'display:none;'; ?>" />
            <input type="text" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>" class="regular-text" placeholder="URL gambar atau klik Pilih Foto" />
            <button type="button" class="button kl-media-btn" data-target="<?php echo esc_attr($id); ?>">Pilih Foto</button>
            <button type="button" class="button kl-media-clear" data-target="<?php echo esc_attr($id); ?>">Hapus</button>
        </div>
        <?php if ($desc): ?><p class="description"><?php echo esc_html($desc); ?></p><?php endif; ?>
    </div>
    <?php
}

/**
 * WP Admin Page: Kopi Loa (Logo, Header, Footer, Gallery, Catalog Photos, Menus & Orders)
 */
add_action('admin_menu', function (): void {
    add_menu_page(
        'Kopi Loa E-Katalog',
        'Kopi Loa',
        'manage_options',
        'kopi-loa-admin',
        'kl_render_admin_page',
        'dashicons-coffee',
        26
    );
});

function kl_render_admin_page(): void
{
    global $wpdb;
    $t_menu   = $wpdb->prefix . 'kl_menus';
    $t_order  = $wpdb->prefix . 'kl_orders';
    $t_review = $wpdb->prefix . 'kl_reviews';

    $active_tab = isset($_GET['tab']) ? sanitize_key((string) $_GET['tab']) : 'branding';

    if (isset($_POST['kl_action']) && current_user_can('manage_options') && check_admin_referer('kl_admin_nonce')) {
        $action = sanitize_text_field((string) $_POST['kl_action']);

        if ($action === 'save_settings') {
            $current = kl_get_settings();
            $url_fields = [
                'logo_url', 'instagram_url', 'hero_image', 'story_image',
                'gallery_1_img', 'gallery_2_img', 'gallery_3_img',
                'social_wa_icon', 'social_ig_icon', 'social_extra_icon', 'social_extra_url',
                'cat_img_signature', 'cat_img_coffee', 'cat_img_refresher',
                'cat_img_non-coffee', 'cat_img_manual-brew', 'cat_img_snack', 'cat_img_food',
            ];
            $text_fields = [
                'brand_left', 'brand_right', 'topbar_left', 'topbar_right', 'instagram',
                'hero_top', 'hero_bottom', 'hero_title', 'hero_cta_text', 'hero_meta',
                'hours_weekday', 'hours_weekend', 'hours_last_order', 'copyright',
                'social_wa_label', 'social_extra_label',
                'gallery_1_cap', 'gallery_2_cap', 'gallery_3_cap',
            ];
            $textarea_fields = ['hero_desc', 'hero_burst', 'footer_desc'];

            foreach ($url_fields as $k) {
                if (array_key_exists($k, $_POST)) {
                    $current[$k] = esc_url_raw(trim((string) wp_unslash($_POST[$k])));
                }
            }
            foreach ($text_fields as $k) {
                if (array_key_exists($k, $_POST)) {
                    $current[$k] = sanitize_text_field(wp_unslash((string) $_POST[$k]));
                }
            }
            foreach ($textarea_fields as $k) {
                if (array_key_exists($k, $_POST)) {
                    $current[$k] = sanitize_textarea_field(wp_unslash((string) $_POST[$k]));
                }
            }
            if (array_key_exists('wa_number', $_POST)) {
                $wa = preg_replace('/\D+/', '', (string) $_POST['wa_number']);
                $current['wa_number'] = $wa;
                update_option('kl_wa_number', $wa);
            }

            update_option('kl_site_settings', $current);
            echo '<div class="notice notice-success is-dismissible"><p><strong>Pengaturan berhasil disimpan!</strong> Silakan refresh halaman website.</p></div>';
        } elseif ($action === 'add_menu') {
            $tags = array_values(array_filter(array_map('trim', explode(',', (string) wp_unslash($_POST['tags'] ?? '')))));
            $wpdb->insert($t_menu, [
                'category_slug'  => sanitize_text_field((string) ($_POST['category_slug'] ?? 'coffee')),
                'name'           => sanitize_text_field(wp_unslash((string) ($_POST['name'] ?? ''))),
                'price_k'        => max(1, (int) ($_POST['price_k'] ?? 0)),
                'is_recommended' => !empty($_POST['is_recommended']) ? 1 : 0,
                'note'           => sanitize_text_field(wp_unslash((string) ($_POST['note'] ?? ''))),
                'tags_json'      => wp_json_encode($tags),
                'image_url'      => esc_url_raw(trim((string) wp_unslash($_POST['image_url'] ?? ''))) ?: null,
            ]);
            echo '<div class="notice notice-success is-dismissible"><p>Menu baru berhasil ditambahkan.</p></div>';
        } elseif ($action === 'update_menu_photo') {
            $id = (int) ($_POST['id'] ?? 0);
            $img = esc_url_raw(trim((string) wp_unslash($_POST['image_url'] ?? ''))) ?: null;
            $price_k = max(1, (int) ($_POST['price_k'] ?? 1));
            $rec = !empty($_POST['is_recommended']) ? 1 : 0;
            $avail = !empty($_POST['is_available']) ? 1 : 0;
            $updated = $wpdb->update($t_menu, [
                'image_url'      => $img,
                'price_k'        => $price_k,
                'is_recommended' => $rec,
                'is_available'   => $avail,
            ], ['id' => $id]);
            if ($updated === false) {
                echo '<div class="notice notice-error is-dismissible"><p>Gagal memperbarui menu: ' . esc_html($wpdb->last_error) . '</p></div>';
            } else {
                echo '<div class="notice notice-success is-dismissible"><p>Data &amp; foto menu diperbarui.</p></div>';
            }
        } elseif ($action === 'delete_menu') {
            $wpdb->delete($t_menu, ['id' => (int) ($_POST['id'] ?? 0)]);
            echo '<div class="notice notice-success is-dismissible"><p>Menu dihapus.</p></div>';
        } elseif ($action === 'update_order_status') {
            $status = sanitize_text_field((string) ($_POST['status'] ?? 'pending'));
            if (in_array($status, ['pending', 'diproses', 'selesai'], true)) {
                $wpdb->update($t_order, ['status' => $status], ['id' => (int) ($_POST['id'] ?? 0)]);
                echo '<div class="notice notice-success is-dismissible"><p>Status reservasi diperbarui.</p></div>';
            }
        } elseif ($action === 'delete_review') {
            $wpdb->delete($t_review, ['id' => (int) ($_POST['id'] ?? 0)]);
            echo '<div class="notice notice-success is-dismissible"><p>Ulasan dihapus.</p></div>';
        }
    }

    $s       = kl_get_settings();
    $menus   = $wpdb->get_results("SELECT * FROM {$t_menu} ORDER BY id ASC", ARRAY_A) ?: [];
    $orders  = $wpdb->get_results("SELECT * FROM {$t_order} ORDER BY id DESC LIMIT 100", ARRAY_A) ?: [];
    $reviews = $wpdb->get_results("SELECT * FROM {$t_review} ORDER BY id DESC LIMIT 100", ARRAY_A) ?: [];
    $base_url = admin_url('admin.php?page=kopi-loa-admin');
    ?>
    <style>
        .kl-adm-card { background:#fff; border:1px solid #dcdcde; border-radius:10px; padding:18px 20px; margin-top:16px; max-width:1050px; }
        .kl-adm-card h2 { margin-top:0; font-size:17px; }
        .kl-adm-field { margin-bottom:14px; }
        .kl-adm-field label { display:block; font-weight:600; margin-bottom:4px; }
        .kl-adm-media-row { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
        .kl-adm-thumb { width:52px; height:52px; object-fit:cover; border-radius:8px; border:1px solid #c3c4c7; background:#f6f7f7; }
        .kl-adm-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        @media (max-width:782px) { .kl-adm-grid-2 { grid-template-columns:1fr; } }
    </style>

    <div class="wrap">
        <h1>Kopi Loa Indonesia — Pengaturan Website &amp; Katalog</h1>
        <p>Ubah logo, teks header/hero, footer, galeri, dan foto katalog langsung dari sini menggunakan Media Library WordPress.</p>

        <h2 class="nav-tab-wrapper">
            <a href="<?php echo esc_url($base_url . '&tab=branding'); ?>" class="nav-tab <?php echo $active_tab === 'branding' ? 'nav-tab-active' : ''; ?>">Logo, Header &amp; Hero</a>
            <a href="<?php echo esc_url($base_url . '&tab=footer'); ?>" class="nav-tab <?php echo $active_tab === 'footer' ? 'nav-tab-active' : ''; ?>">Footer</a>
            <a href="<?php echo esc_url($base_url . '&tab=menus'); ?>" class="nav-tab <?php echo $active_tab === 'menus' ? 'nav-tab-active' : ''; ?>">Foto &amp; Daftar Katalog (<?php echo count($menus); ?>)</a>
            <a href="<?php echo esc_url($base_url . '&tab=orders'); ?>" class="nav-tab <?php echo $active_tab === 'orders' ? 'nav-tab-active' : ''; ?>">Reservasi &amp; Event (<?php echo count($orders); ?>)</a>
            <a href="<?php echo esc_url($base_url . '&tab=reviews'); ?>" class="nav-tab <?php echo $active_tab === 'reviews' ? 'nav-tab-active' : ''; ?>">Ulasan (<?php echo count($reviews); ?>)</a>
        </h2>

        <?php if ($active_tab === 'branding'): ?>
            <form method="post" class="kl-adm-card">
                <?php wp_nonce_field('kl_admin_nonce'); ?>
                <input type="hidden" name="kl_action" value="save_settings" />

                <h2>Logo &amp; Header</h2>
                <?php kl_render_media_field('logo_url', 'Logo Website (Opsional)', $s['logo_url'], 'Jika dikosongkan, website menampilkan logo teks di bawah ini.'); ?>

                <div class="kl-adm-grid-2">
                    <div class="kl-adm-field">
                        <label>Teks Brand Kiri</label>
                        <input type="text" name="brand_left" value="<?php echo esc_attr($s['brand_left']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Teks Brand Kanan</label>
                        <input type="text" name="brand_right" value="<?php echo esc_attr($s['brand_right']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Teks Topbar Kiri</label>
                        <input type="text" name="topbar_left" value="<?php echo esc_attr($s['topbar_left']); ?>" class="large-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Teks Topbar Kanan</label>
                        <input type="text" name="topbar_right" value="<?php echo esc_attr($s['topbar_right']); ?>" class="large-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Nomor WhatsApp Kasir (format 62...)</label>
                        <input type="text" name="wa_number" value="<?php echo esc_attr($s['wa_number']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Username Instagram</label>
                        <input type="text" name="instagram" value="<?php echo esc_attr($s['instagram']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Link Instagram</label>
                        <input type="url" name="instagram_url" value="<?php echo esc_attr($s['instagram_url']); ?>" class="large-text" />
                    </div>
                </div>

                <hr />
                <h2>Tampilan Atas (Hero) &amp; Foto Tentang</h2>
                <?php kl_render_media_field('hero_image', 'Foto Utama Hero (PNG Transparan disarankan)', $s['hero_image']); ?>
                <?php kl_render_media_field('story_image', 'Foto Bagian Tentang Kedai', $s['story_image']); ?>

                <div class="kl-adm-grid-2">
                    <div class="kl-adm-field">
                        <label>Tulisan Hero Baris Atas</label>
                        <input type="text" name="hero_top" value="<?php echo esc_attr($s['hero_top']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Tulisan Hero Baris Bawah (Besar)</label>
                        <input type="text" name="hero_bottom" value="<?php echo esc_attr($s['hero_bottom']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Judul Blok Kiri</label>
                        <input type="text" name="hero_title" value="<?php echo esc_attr($s['hero_title']); ?>" class="large-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Teks Tombol CTA</label>
                        <input type="text" name="hero_cta_text" value="<?php echo esc_attr($s['hero_cta_text']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Info Kecil Bawah Tombol</label>
                        <input type="text" name="hero_meta" value="<?php echo esc_attr($s['hero_meta']); ?>" class="large-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Teks Stiker Starburst (2 baris)</label>
                        <textarea name="hero_burst" rows="2" class="regular-text"><?php echo esc_textarea($s['hero_burst']); ?></textarea>
                    </div>
                </div>

                <div class="kl-adm-field">
                    <label>Deskripsi Singkat Hero</label>
                    <textarea name="hero_desc" rows="3" class="large-text"><?php echo esc_textarea($s['hero_desc']); ?></textarea>
                </div>

                <p><button type="submit" class="button button-primary button-hero">Simpan Logo, Header &amp; Hero</button></p>
            </form>

        <?php elseif ($active_tab === 'footer'): ?>
            <form method="post" class="kl-adm-card">
                <?php wp_nonce_field('kl_admin_nonce'); ?>
                <input type="hidden" name="kl_action" value="save_settings" />

                <h2>Footer</h2>
                <div class="kl-adm-field">
                    <label>Deskripsi Singkat di Footer</label>
                    <textarea name="footer_desc" rows="2" class="large-text"><?php echo esc_textarea($s['footer_desc']); ?></textarea>
                </div>

                <div class="kl-adm-grid-2">
                    <div class="kl-adm-field">
                        <label>Jam Senin – Jumat</label>
                        <input type="text" name="hours_weekday" value="<?php echo esc_attr($s['hours_weekday']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Jam Sabtu – Minggu</label>
                        <input type="text" name="hours_weekend" value="<?php echo esc_attr($s['hours_weekend']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Last Order</label>
                        <input type="text" name="hours_last_order" value="<?php echo esc_attr($s['hours_last_order']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Teks Copyright</label>
                        <input type="text" name="copyright" value="<?php echo esc_attr($s['copyright']); ?>" class="large-text" />
                    </div>
                </div>

                <hr />
                <h2>Icon &amp; Tautan Sosial Media di Footer</h2>
                <p class="description" style="margin-bottom:12px;">Kosongkan icon jika ingin menggunakan icon SVG bawaan. Klik <strong>Pilih Foto</strong> untuk mengganti dengan icon PNG/SVG custom Anda.</p>

                <div class="kl-adm-grid-2">
                    <div class="kl-adm-field">
                        <label>Label WhatsApp</label>
                        <input type="text" name="social_wa_label" value="<?php echo esc_attr($s['social_wa_label']); ?>" class="regular-text" />
                    </div>
                    <?php kl_render_media_field('social_wa_icon', 'Icon WhatsApp Custom (Opsional)', $s['social_wa_icon']); ?>

                    <?php kl_render_media_field('social_ig_icon', 'Icon Instagram Custom (Opsional)', $s['social_ig_icon']); ?>
                    <div class="kl-adm-field">
                        <label>Label Slot 3 (mis. TikTok / E-Katalog)</label>
                        <input type="text" name="social_extra_label" value="<?php echo esc_attr($s['social_extra_label']); ?>" class="regular-text" />
                    </div>
                    <div class="kl-adm-field">
                        <label>Link Slot 3 (URL atau #katalog)</label>
                        <input type="text" name="social_extra_url" value="<?php echo esc_attr($s['social_extra_url']); ?>" class="regular-text" />
                    </div>
                    <?php kl_render_media_field('social_extra_icon', 'Icon Slot 3 Custom (Opsional)', $s['social_extra_icon']); ?>
                </div>

                <p><button type="submit" class="button button-primary button-hero">Simpan Footer</button></p>
            </form>

        <?php elseif ($active_tab === 'menus'): ?>
            <form method="post" class="kl-adm-card">
                <?php wp_nonce_field('kl_admin_nonce'); ?>
                <input type="hidden" name="kl_action" value="save_settings" />
                <h2>Foto Default per Kategori</h2>
                <p class="description" style="margin-bottom:12px;">Foto ini otomatis dipakai semua menu dalam kategori tersebut jika menu tidak memiliki foto khusus.</p>
                <div class="kl-adm-grid-2">
                    <?php
                    $cat_labels = [
                        'signature' => 'Signature', 'coffee' => 'Coffee', 'refresher' => 'Refresher',
                        'non-coffee' => 'Non Coffee', 'manual-brew' => 'Manual Brew', 'snack' => 'Snack', 'food' => 'Food',
                    ];
                    foreach ($cat_labels as $slug => $label) {
                        kl_render_media_field("cat_img_{$slug}", "Foto {$label}", $s["cat_img_{$slug}"]);
                    }
                    ?>
                </div>
                <p><button type="submit" class="button button-primary">Simpan Foto Kategori</button></p>
            </form>

            <div class="kl-adm-card">
                <h2>Tambah Menu Baru</h2>
                <form method="post">
                    <?php wp_nonce_field('kl_admin_nonce'); ?>
                    <input type="hidden" name="kl_action" value="add_menu" />
                    <div class="kl-adm-grid-2">
                        <input type="text" name="name" placeholder="Nama menu" required />
                        <select name="category_slug">
                            <?php foreach ($cat_labels as $slug => $label): ?>
                                <option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="price_k" min="1" placeholder="Harga (ribu, cth: 25)" required />
                        <input type="text" name="note" placeholder="Deskripsi singkat" />
                        <input type="text" name="tags" placeholder="Tag (pisah koma)" />
                        <label style="display:flex;align-items:center;gap:6px;"><input type="checkbox" name="is_recommended" value="1" /> ★ Recommended</label>
                    </div>
                    <div style="margin-top:10px;">
                        <?php kl_render_media_field('image_url', 'Foto Menu Baru (Opsional)', ''); ?>
                    </div>
                    <button type="submit" class="button button-primary">Tambah Menu</button>
                </form>
            </div>

            <div class="kl-adm-card" style="max-width:1200px;">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
                    <h2 style="margin:0;">Edit Foto &amp; Harga per Menu (<?php echo count($menus); ?>)</h2>
                    <input type="search" id="kl-admin-menu-search" placeholder="Cari nama menu atau kategori..." class="regular-text" />
                </div>
                <div style="overflow-x:auto;">
                    <table class="widefat striped" id="kl-admin-menu-table">
                        <thead>
                            <tr><th>Menu</th><th>Kategori</th><th>Harga (rb)</th><th>Foto Khusus</th><th>Opsi</th><th>Simpan</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menus as $m): $mid = (int) $m['id']; $field_id = "menu_img_{$mid}"; ?>
                                <tr data-search="<?php echo esc_attr(strtolower($m['name'] . ' ' . $m['category_slug'])); ?>">
                                    <td><strong><?php echo esc_html($m['name']); ?></strong></td>
                                    <td><?php echo esc_html($m['category_slug']); ?></td>
                                    <td colspan="4">
                                        <form method="post" class="kl-menu-row-form" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                            <?php wp_nonce_field('kl_admin_nonce'); ?>
                                            <input type="hidden" name="kl_action" value="update_menu_photo" />
                                            <input type="hidden" name="id" value="<?php echo $mid; ?>" />
                                            <input type="number" name="price_k" min="1" value="<?php echo (int) $m['price_k']; ?>" style="width:70px;" />
                                            <img src="<?php echo esc_url($m['image_url'] ?: ''); ?>" class="kl-adm-thumb" id="<?php echo esc_attr($field_id); ?>_prev" alt="" style="width:36px;height:36px;<?php echo $m['image_url'] ? '' : 'display:none;'; ?>" />
                                            <input type="text" id="<?php echo esc_attr($field_id); ?>" name="image_url" value="<?php echo esc_attr($m['image_url'] ?: ''); ?>" placeholder="Default kategori" style="width:200px;" />
                                            <button type="button" class="button button-small kl-media-btn" data-target="<?php echo esc_attr($field_id); ?>">Pilih Foto</button>
                                            <button type="button" class="button button-small kl-media-clear" data-target="<?php echo esc_attr($field_id); ?>">Hapus</button>
                                            <label><input type="checkbox" name="is_recommended" value="1" <?php checked((int) $m['is_recommended'], 1); ?> /> ★</label>
                                            <label><input type="checkbox" name="is_available" value="1" <?php checked((int) $m['is_available'], 1); ?> /> Aktif</label>
                                            <button type="submit" class="button button-primary button-small">Simpan</button>
                                            <span class="kl-save-status" style="font-size:12px;font-weight:600;"></span>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($active_tab === 'reviews'): ?>
            <div class="kl-adm-card">
                <h2>Ulasan &amp; Rating Pelanggan (<?php echo count($reviews); ?>)</h2>
                <table class="widefat striped">
                    <thead>
                        <tr><th>#</th><th>Waktu</th><th>Nama</th><th>Rating</th><th>Topik</th><th>Ulasan</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reviews)): ?>
                            <tr><td colspan="7">Belum ada ulasan masuk.</td></tr>
                        <?php else: foreach ($reviews as $rev): ?>
                            <tr>
                                <td>#<?php echo (int) $rev['id']; ?></td>
                                <td><?php echo esc_html($rev['created_at']); ?></td>
                                <td><strong><?php echo esc_html($rev['reviewer_name']); ?></strong></td>
                                <td style="color:#D48A28;white-space:nowrap;"><?php echo str_repeat('★', (int) $rev['rating']) . str_repeat('☆', max(0, 5 - (int) $rev['rating'])); ?></td>
                                <td><?php echo esc_html($rev['topic']); ?></td>
                                <td><?php echo esc_html($rev['comment']); ?></td>
                                <td>
                                    <form method="post" onsubmit="return confirm('Hapus ulasan ini?');">
                                        <?php wp_nonce_field('kl_admin_nonce'); ?>
                                        <input type="hidden" name="kl_action" value="delete_review" />
                                        <input type="hidden" name="id" value="<?php echo (int) $rev['id']; ?>" />
                                        <button type="submit" class="button button-small">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>
            <div class="kl-adm-card">
                <h2>Reservasi &amp; Event Masuk (<?php echo count($orders); ?>)</h2>
                <table class="widefat striped">
                    <thead>
                        <tr><th>#</th><th>Waktu</th><th>Pemesan</th><th>Menu &amp; Qty</th><th>Layanan</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr><td colspan="7">Belum ada pesanan masuk.</td></tr>
                        <?php else: foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?php echo (int) $o['id']; ?></td>
                                <td><?php echo esc_html($o['created_at']); ?></td>
                                <td><strong><?php echo esc_html($o['customer_name']); ?></strong></td>
                                <td><?php echo esc_html($o['menu_name']); ?> × <?php echo (int) $o['qty']; ?> (<?php echo esc_html($o['price_label']); ?>)</td>
                                <td><?php echo esc_html($o['service_type']); ?><br /><small><?php echo esc_html($o['notes']); ?></small></td>
                                <td><?php echo esc_html($o['status']); ?></td>
                                <td>
                                    <form method="post" style="display:flex;gap:4px;">
                                        <?php wp_nonce_field('kl_admin_nonce'); ?>
                                        <input type="hidden" name="kl_action" value="update_order_status" />
                                        <input type="hidden" name="id" value="<?php echo (int) $o['id']; ?>" />
                                        <select name="status">
                                            <option value="pending" <?php selected($o['status'], 'pending'); ?>>pending</option>
                                            <option value="diproses" <?php selected($o['status'], 'diproses'); ?>>diproses</option>
                                            <option value="selesai" <?php selected($o['status'], 'selesai'); ?>>selesai</option>
                                        </select>
                                        <button type="submit" class="button button-small">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script>
    jQuery(function($){
        function saveMenuRow($form) {
            const $status = $form.find('.kl-save-status');
            const $btn = $form.find('button[type="submit"]');
            $btn.prop('disabled', true);
            $status.css('color', '#666').text('Menyimpan...');

            $.post(ajaxurl, $form.serialize() + '&action=kl_update_menu_photo')
                .done(function(res){
                    if (res && res.success) {
                        $status.css('color', '#1e7e34').text('Tersimpan ✓');
                        setTimeout(function(){ $status.text(''); }, 3000);
                    } else {
                        const msg = (res && res.data && res.data.message) ? res.data.message : 'Gagal menyimpan';
                        $status.css('color', '#b32d2e').text(msg);
                    }
                })
                .fail(function(){
                    $status.css('color', '#b32d2e').text('Gagal koneksi');
                })
                .always(function(){
                    $btn.prop('disabled', false);
                });
        }

        $(document).on('submit', '.kl-menu-row-form', function(e){
            e.preventDefault();
            saveMenuRow($(this));
        });

        $(document).on('click', '.kl-media-btn', function(e){
            e.preventDefault();
            if (typeof wp === 'undefined' || !wp.media) {
                alert('WordPress Media Library belum siap. Silakan refresh halaman.');
                return;
            }
            const targetId = $(this).data('target');
            const $input = $('#' + targetId);
            const $form = $input.closest('.kl-menu-row-form');
            const frame = wp.media({
                title: 'Pilih atau Upload Foto',
                button: { text: 'Gunakan Foto Ini' },
                multiple: false
            });
            frame.on('select', function(){
                const selection = frame.state().get('selection').first();
                if (!selection) return;
                const att = selection.toJSON();
                const url = att.url || (att.sizes && att.sizes.full && att.sizes.full.url) || '';
                if (!url) return;
                $input.val(url).trigger('change');
                $('#' + targetId + '_prev').attr('src', url).show();
                if ($form.length) {
                    saveMenuRow($form);
                }
            });
            frame.open();
        });

        $(document).on('click', '.kl-media-clear', function(e){
            e.preventDefault();
            const targetId = $(this).data('target');
            const $input = $('#' + targetId);
            const $form = $input.closest('.kl-menu-row-form');
            $input.val('').trigger('change');
            $('#' + targetId + '_prev').hide().attr('src', '');
            if ($form.length) {
                saveMenuRow($form);
            }
        });

        $('#kl-admin-menu-search').on('input', function(){
            const q = $(this).val().trim().toLowerCase();
            $('#kl-admin-menu-table tbody tr').each(function(){
                const hay = $(this).data('search') || '';
                $(this).toggle(!q || hay.indexOf(q) !== -1);
            });
        });
    });
    </script>
    <?php
}
