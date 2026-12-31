<?php
/**
 * Imports WebP corporate assets into WordPress Media Library (MySQL),
 * builds 4 rich blog posts with real Featured Images & categories,
 * and upgrades Home, Services, Products, and News with complex Elementor sections.
 */

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function cg_import_webp(string $filename, string $title): array {
    $existing = get_posts([
        'post_type'      => 'attachment',
        'title'          => $title,
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
    ]);
    if (!empty($existing)) {
        return ['id' => $existing[0]->ID, 'url' => wp_get_attachment_url($existing[0]->ID)];
    }
    $full = WP_CONTENT_DIR . '/uploads/compastian/' . $filename;
    $ft = wp_check_filetype(basename($full), null);
    $id = wp_insert_attachment([
        'post_mime_type' => $ft['type'] ?: 'image/webp',
        'post_title'     => $title,
        'post_status'    => 'inherit',
    ], $full);
    $meta = wp_generate_attachment_metadata($id, $full);
    wp_update_attachment_metadata($id, $meta);
    return ['id' => $id, 'url' => wp_get_attachment_url($id)];
}

$img_hero    = cg_import_webp('hero-hq.webp', 'Compastian HQ WebP');
$img_studio  = cg_import_webp('corporate-studio.webp', 'Compastian Studio WebP');
$img_cloud   = cg_import_webp('cloud-microservices.webp', 'Compastian Cloud Microservices WebP');
$img_market  = cg_import_webp('marketplace-commerce.webp', 'Compastian Marketplace Commerce WebP');
$img_og      = cg_import_webp('og-default-1200x630.webp', 'Compastian OG WebP');

// ==================== 1. RICH BLOG POSTS WITH THUMBNAILS ====================
function cg_upsert_article(string $slug, string $title, string $excerpt, string $content, string $cat_name, int $thumb_id): void {
    $cat = get_term_by('name', $cat_name, 'category');
    $cat_id = $cat ? (int) $cat->term_id : (int) wp_insert_term($cat_name, 'category')['term_id'];
    $existing = get_posts(['post_type' => 'post', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1]);
    $data = [
        'post_type'     => 'post',
        'post_name'     => $slug,
        'post_title'    => $title,
        'post_excerpt'  => $excerpt,
        'post_content'  => $content,
        'post_status'   => 'publish',
        'post_category' => [$cat_id],
    ];
    if (!empty($existing)) {
        $data['ID'] = $existing[0]->ID;
        $post_id = (int) wp_update_post($data);
    } else {
        $post_id = (int) wp_insert_post($data);
    }
    set_post_thumbnail($post_id, $thumb_id);
    update_post_meta($post_id, 'rank_math_title', "$title | Compastian Group");
    update_post_meta($post_id, 'rank_math_description', $excerpt);
    echo "[POST OK] $slug (ID $post_id, thumb=$thumb_id, cat=$cat_name)\n";
}

cg_upsert_article(
    'launching-compastian-ecosystem',
    'Compastian Group Meluncurkan Ekosistem Marketplace & AI Analytics',
    '11 repository independen dengan 19 microservices open-source dan 6 database gratis kini aktif berjalan dalam arsitektur multi-container.',
    '<p>Compastian Group resmi mengoperasikan arsitektur <strong>Marketplace &amp; AI Analytics</strong> berbasis 11 repository independen (<code>&lt;namafitur&gt;-&lt;framework&gt;-&lt;db&gt;</code>) dengan prinsip <strong>1 proses = 1 container</strong>.</p><p>Seluruh layanan diintegrasikan melalui Kong API Gateway, Traefik edge proxy, RabbitMQ event bus, serta observabilitas Prometheus, Grafana, dan Loki.</p>',
    'Architecture',
    $img_hero['id']
);

cg_upsert_article(
    'why-polyglot-databases',
    'Mengapa Kami Memilih 6 Database Open-Source Sekaligus',
    'PostgreSQL & MySQL untuk transaksi ACID, MongoDB untuk katalog dinamis, Redis untuk cache, Elasticsearch untuk pencarian, dan ClickHouse untuk OLAP AI.',
    '<p>Satu database tidak selalu optimal untuk semua pola beban kerja. Compastian Group menerapkan <strong>database-per-service</strong> dengan 6 engine 100% gratis: PostgreSQL 16, MySQL 8, MongoDB 7, Redis 7, Elasticsearch 8.15, dan ClickHouse 24.8.</p>',
    'Engineering',
    $img_cloud['id']
);

cg_upsert_article(
    'realtime-marketplace-search-commerce',
    'Merancang Pencarian & Transaksi Marketplace Skala Enterprise',
    'Bagaimana NestJS, MongoDB, Elasticsearch, dan Spring Boot berkolaborasi menjaga kecepatan katalog dan konsistensi reservasi stok.',
    '<p>Pengalaman belanja modern menuntut pencarian instan dan transaksi bebas <em>overselling</em>. Katalog dikelola NestJS + MongoDB, diindeks ke Elasticsearch untuk Go Gin Search API, sedangkan checkout diproses Spring Boot dengan pola Saga.</p>',
    'Marketplace',
    $img_market['id']
);

cg_upsert_article(
    'ai-analytics-clickhouse-fastapi',
    'AI Analytics Real-Time dengan ClickHouse, Rust & FastAPI',
    'Pipeline event throughput tinggi dari RabbitMQ ke ClickHouse membuka prediksi permintaan, rekomendasi produk, dan deteksi anomali.',
    '<p>Setiap perubahan order dan aktivitas pengguna mengalir sebagai event ke RabbitMQ, dikonsumsi oleh Rust Tokio Event Processor, dan disimpan secara batch di ClickHouse. FastAPI kemudian menyajikan endpoint AI inference &amp; KPI real-time.</p>',
    'AI & Data',
    $img_studio['id']
);

// ==================== 2. ELEMENTOR HELPERS ====================
function u_id(): string { return substr(md5(uniqid((string) mt_rand(), true)), 0, 7); }
function u_w(string $type, array $settings): array {
    return ['id' => u_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => []];
}
function u_col(int $size, array $widgets, array $extra = []): array {
    return ['id' => u_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $size], $extra), 'elements' => $widgets];
}
function u_sec(array $cols, array $settings = []): array {
    return ['id' => u_id(), 'elType' => 'section', 'settings' => $settings, 'elements' => $cols];
}
function u_bg(string $color, int $top = 72, int $bottom = 72): array {
    return ['background_background' => 'classic', 'background_color' => $color, 'padding' => ['unit' => 'px', 'top' => (string)$top, 'right' => '24', 'bottom' => (string)$bottom, 'left' => '24', 'isLinked' => false]];
}
function u_icon(string $icon, string $title, string $desc, string $color = '#FF6A1A'): array {
    return u_w('icon-box', [
        'selected_icon' => ['value' => $icon, 'library' => 'fa-solid'],
        'view' => 'stacked', 'shape' => 'rounded',
        'title_text' => $title, 'description_text' => $desc,
        'primary_color' => 'rgba(255,106,26,0.14)', 'secondary_color' => $color,
        'title_color' => '#F8FAFC', 'description_color' => '#94A3B8',
    ]);
}
function u_btn(string $text, string $url, string $align = 'left', bool $outline = false): array {
    $s = ['text' => $text, 'link' => ['url' => $url], 'size' => 'lg', 'align' => $align, 'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true]];
    if ($outline) {
        $s['background_color'] = 'transparent'; $s['button_text_color'] = '#FF6A1A';
        $s['border_border'] = 'solid'; $s['border_width'] = ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true];
        $s['border_color'] = '#FF6A1A';
    } else {
        $s['background_color'] = '#FF6A1A'; $s['button_text_color'] = '#0B0F17';
    }
    return u_w('button', $s);
}
function u_hero(string $badge, string $title, string $sub, array $bg_img, string $btn = '', string $url = ''): array {
    $ws = [
        u_w('heading', ['title' => strtoupper($badge), 'header_size' => 'h6', 'title_color' => '#FF6A1A', 'typography_typography' => 'custom', 'typography_letter_spacing' => ['unit' => 'px', 'size' => 2]]),
        u_w('heading', ['title' => $title, 'header_size' => 'h1', 'title_color' => '#F8FAFC', 'typography_typography' => 'custom', 'typography_font_size' => ['unit' => 'px', 'size' => 46], 'typography_font_weight' => '800', 'typography_line_height' => ['unit' => 'em', 'size' => 1.15]]),
        u_w('text-editor', ['editor' => '<p style="color:#CBD5E1;font-size:18px;line-height:1.7;max-width:640px;">' . $sub . '</p>']),
    ];
    if ($btn) $ws[] = u_btn($btn, $url);
    return u_sec([u_col(75, $ws), u_col(25, [])], [
        'background_background' => 'classic', 'background_image' => $bg_img,
        'background_position' => 'center center', 'background_size' => 'cover',
        'background_overlay_background' => 'gradient',
        'background_overlay_color' => 'rgba(11,15,23,0.92)',
        'background_overlay_color_b' => 'rgba(11,15,23,0.40)',
        'background_overlay_gradient_angle' => ['unit' => 'deg', 'size' => 115],
        'padding' => ['unit' => 'px', 'top' => '120', 'right' => '24', 'bottom' => '120', 'left' => '24', 'isLinked' => false],
    ]);
}
function u_save(string $slug, array $sections): void {
    $p = get_page_by_path($slug);
    if (!$p) return;
    update_post_meta($p->ID, '_elementor_edit_mode', 'builder');
    update_post_meta($p->ID, '_elementor_template_type', 'wp-page');
    update_post_meta($p->ID, '_elementor_version', '4.4.6');
    update_post_meta($p->ID, '_elementor_data', wp_slash(wp_json_encode($sections)));
    update_post_meta($p->ID, '_wp_page_template', 'elementor_header_footer');
    delete_post_meta($p->ID, '_elementor_css');
    echo "[ELEMENTOR WEBP OK] $slug (ID {$p->ID}, " . count($sections) . " sections)\n";
}

// Switch Posts Page off so /news/ renders our sleek Elementor page with [compastian_news_grid]
update_option('page_for_posts', 0);

// ==================== 3. HOME (COMPLEX 10 SECTIONS WITH WEBP + NEWS GRID) ====================
u_save('home', [
    u_hero(
        'Marketplace Ecosystem & AI Analytics',
        'Building Enterprise Digital Ecosystems That Scale With Intelligence',
        'Compastian Group menyatukan Marketplace multi-modul, ERP, CRM, Commerce Engine, Realtime Streaming, dan AI Analytics di atas <strong>19 microservices open-source</strong> dan <strong>6 database gratis</strong>.',
        $img_hero, 'Explore Services', '/services/'
    ),
    u_sec([
        u_col(25, [u_w('counter', ['ending_number' => 11, 'title' => 'Independent Repositories', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        u_col(25, [u_w('counter', ['ending_number' => 19, 'title' => 'Polyglot Microservices', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
        u_col(25, [u_w('counter', ['ending_number' => 6, 'title' => 'Open-Source Databases', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        u_col(25, [u_w('counter', ['ending_number' => 100, 'suffix' => '%', 'title' => 'License-Free Stack', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
    ], u_bg('#121826', 44, 44)),
    u_sec([
        u_col(50, [u_w('image', ['image' => $img_studio, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
        u_col(50, [
            u_w('heading', ['title' => 'WHO WE ARE', 'header_size' => 'h6', 'title_color' => '#FF6A1A']),
            u_w('heading', ['title' => 'One Company. One Unified Digital Architecture.', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            u_w('text-editor', ['editor' => '<p style="color:#94A3B8;font-size:16px;line-height:1.75;">Setiap microservice berjalan terisolasi (<strong>1 proses = 1 container</strong>) di belakang Kong API Gateway &amp; Traefik, lengkap dengan segmentasi jaringan zero-trust dan observability terpusat.</p>']),
            u_btn('About Compastian Group', '/about/', 'left', true),
        ], ['padding' => ['unit' => 'px', 'top' => '12', 'right' => '16', 'bottom' => '12', 'left' => '32', 'isLinked' => false]]),
    ], u_bg('#0B0F17', 76, 60)),
    u_sec([
        u_col(50, [
            u_w('heading', ['title' => 'MARKETPLACE & COMMERCE', 'header_size' => 'h6', 'title_color' => '#FFB020']),
            u_w('heading', ['title' => 'High-Speed Catalog, Search & Transactional Checkout', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            u_w('text-editor', ['editor' => '<p style="color:#94A3B8;font-size:16px;line-height:1.75;">Storefront <strong>Next.js 16</strong> terhubung ke pencarian <strong>Elasticsearch</strong> (Go Gin), katalog dinamis <strong>NestJS + MongoDB</strong>, serta transaksi ACID Order, Inventory &amp; Billing berbasis <strong>Spring Boot</strong>.</p>']),
            u_btn('View Products', '/products/', 'left', true),
        ], ['padding' => ['unit' => 'px', 'top' => '12', 'right' => '32', 'bottom' => '12', 'left' => '16', 'isLinked' => false]]),
        u_col(50, [u_w('image', ['image' => $img_market, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
    ], u_bg('#121826', 64, 64)),
    u_sec([
        u_col(50, [u_w('image', ['image' => $img_cloud, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
        u_col(50, [
            u_w('heading', ['title' => 'INFRASTRUCTURE & REALTIME', 'header_size' => 'h6', 'title_color' => '#FF6A1A']),
            u_w('heading', ['title' => 'Polyglot Persistence & Event-Driven Streaming', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            u_w('text-editor', ['editor' => '<p style="color:#94A3B8;font-size:16px;line-height:1.75;"><strong>RabbitMQ</strong> mendistribusikan event bisnis ke <strong>Rust Tokio</strong> untuk diproses ke <strong>ClickHouse</strong> (OLAP AI Analytics) dan didorong live ke dashboard via WebSocket.</p>']),
            u_btn('Explore Services', '/services/', 'left', true),
        ], ['padding' => ['unit' => 'px', 'top' => '12', 'right' => '16', 'bottom' => '12', 'left' => '32', 'isLinked' => false]]),
    ], u_bg('#0B0F17', 64, 72)),
    u_sec([
        u_col(25, [u_icon('fas fa-store', 'Marketplace & Commerce', 'Next.js, NestJS + MongoDB, Spring Boot.')]),
        u_col(25, [u_icon('fas fa-brain', 'AI Analytics & BI', 'FastAPI + ClickHouse untuk prediksi & rekomendasi.', '#FFB020')]),
        u_col(25, [u_icon('fas fa-layer-group', 'ERP, HR & CRM Core', 'Laravel 12 + Keycloak OIDC terpusat.')]),
        u_col(25, [u_icon('fas fa-bolt', 'Realtime & Reporting', 'Go Gin, Rust Tokio, & ASP.NET Core 10.', '#FFB020')]),
    ], u_bg('#121826', 64, 64)),
    u_sec([u_col(100, [
        u_w('heading', ['title' => 'Latest News & Insights', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        u_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;">Artikel teknis, pembaruan arsitektur, dan studi kasus dari tim Compastian Group.</p>[compastian_news_grid count="3"]']),
        u_btn('View All Articles', '/news/', 'center', true),
    ])], u_bg('#0B0F17', 72, 72)),
    u_sec([u_col(100, [
        u_w('heading', ['title' => 'Frequently Asked Questions', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        u_w('accordion', [
            'tabs' => [
                ['tab_title' => 'Apakah seluruh teknologi yang digunakan gratis & open-source?', 'tab_content' => '<p>Ya. PostgreSQL, MySQL, MongoDB, Redis, Elasticsearch, ClickHouse, RabbitMQ, Traefik, Kong OSS, Keycloak, dan semua framework memakai edisi open-source / gratis.</p>'],
                ['tab_title' => 'Mengapa gambar dikonversi ke WebP?', 'tab_content' => '<p>Format WebP memangkas ukuran file 72%–91% dibanding JPG/PNG sehingga loading halaman jauh lebih ringan dan ramah Core Web Vitals / SEO.</p>'],
                ['tab_title' => 'Apakah semua halaman & artikel tersimpan di database?', 'tab_content' => '<p>Ya. Seluruh halaman Elementor, template Header/Footer/Sidebar, media WebP, dan artikel berita tersimpan penuh di MySQL (<code>wp_cms_db</code>).</p>'],
            ],
            'title_color' => '#F8FAFC', 'title_background' => '#161E2E',
            'content_color' => '#CBD5E1', 'content_background_color' => '#121826',
            'border_color' => 'rgba(148,163,184,0.2)',
        ]),
    ])], u_bg('#121826', 64, 64)),
    u_sec([u_col(100, [
        u_w('heading', ['title' => 'Ready to Partner With Compastian Group?', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        u_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;font-size:16px;">Hubungi kami untuk kemitraan marketplace, implementasi ERP, atau kolaborasi AI Analytics.</p>']),
        u_btn('Contact & Partnership', '/contact/', 'center'),
    ])], u_bg('#0B0F17', 72, 76)),
]);

// ==================== 4. NEWS & INSIGHTS (MODERN CARD GRID PAGE) ====================
u_save('news', [
    u_hero('News & Insights', 'Engineering Stories & Ecosystem Updates', 'Kumpulan artikel arsitektur microservices, polyglot database, marketplace commerce, dan AI analytics.', $img_cloud),
    u_sec([u_col(100, [
        u_w('text-editor', ['editor' => '[compastian_news_grid count="6"]']),
    ])], u_bg('#0B0F17', 64, 80)),
]);

// ==================== 5. UPGRADE OTHER PAGES TO WEBP ====================
foreach (['about', 'vision-mission', 'services', 'products', 'careers', 'contact'] as $slug) {
    $p = get_page_by_path($slug);
    if (!$p) continue;
    $raw = get_post_meta($p->ID, '_elementor_data', true);
    if (!$raw) continue;
    $raw = str_replace(
        ['hero-hq.jpg', 'corporate-studio.jpg'],
        ['hero-hq.webp', 'corporate-studio.webp'],
        $raw
    );
    update_post_meta($p->ID, '_elementor_data', wp_slash($raw));
    delete_post_meta($p->ID, '_elementor_css');
    echo "[WEBP SWAP] $slug (ID {$p->ID})\n";
}

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[ALL DONE]\n";
