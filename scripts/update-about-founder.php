<?php
/**
 * Updates About Us (ID 6) with the authentic Compastian Group umbrella story
 * and the real Founder Profile of Danu Septi Adi (sourced from danuseptiadi.my.id),
 * using strictly unique WebP images per page and natural humanized Indonesian prose.
 */

function f_id(): string { return substr(md5(uniqid((string) mt_rand(), true)), 0, 7); }
function f_w(string $t, array $s): array { return ['id' => f_id(), 'elType' => 'widget', 'widgetType' => $t, 'settings' => $s, 'elements' => []]; }
function f_col(int $sz, array $ws, array $ex = []): array { return ['id' => f_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $sz], $ex), 'elements' => $ws]; }
function f_sec(array $cols, array $s = []): array { return ['id' => f_id(), 'elType' => 'section', 'settings' => $s, 'elements' => $cols]; }
function f_bg(string $c, int $t = 72, int $b = 72): array {
    return ['background_background' => 'classic', 'background_color' => $c, 'padding' => ['unit' => 'px', 'top' => (string)$t, 'right' => '24', 'bottom' => (string)$b, 'left' => '24', 'isLinked' => false]];
}
function f_icon(string $icon, string $title, string $desc, string $color = '#FF6A1A'): array {
    return f_w('icon-box', [
        'selected_icon' => ['value' => $icon, 'library' => 'fa-solid'],
        'view' => 'stacked', 'shape' => 'rounded',
        'title_text' => $title, 'description_text' => $desc,
        'primary_color' => 'rgba(255,106,26,0.14)', 'secondary_color' => $color,
        'title_color' => '#F8FAFC', 'description_color' => '#94A3B8',
    ]);
}
function f_btn(string $text, string $url, string $align = 'left', bool $outline = false, bool $external = false): array {
    $link = ['url' => $url];
    if ($external) { $link['is_external'] = true; $link['nofollow'] = ''; }
    $s = ['text' => $text, 'link' => $link, 'size' => 'lg', 'align' => $align, 'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true]];
    if ($outline) {
        $s['background_color'] = 'transparent'; $s['button_text_color'] = '#FF6A1A';
        $s['border_border'] = 'solid'; $s['border_width'] = ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true];
        $s['border_color'] = '#FF6A1A';
    } else {
        $s['background_color'] = '#FF6A1A'; $s['button_text_color'] = '#0B0F17';
    }
    return f_w('button', $s);
}

$get_webp = function (string $title, string $file): array {
    $p = get_posts(['post_type' => 'attachment', 'title' => $title, 'post_status' => 'inherit', 'posts_per_page' => 1]);
    if (!empty($p)) return ['id' => $p[0]->ID, 'url' => wp_get_attachment_url($p[0]->ID)];
    return ['id' => '', 'url' => content_url('/uploads/compastian/' . $file)];
};

// 3 strictly unique WebP visuals on this page + clean gradient CTA
$img_cloud  = $get_webp('Compastian Cloud Microservices WebP', 'cloud-microservices.webp');
$img_studio = $get_webp('Compastian Studio WebP', 'corporate-studio.webp');
$img_market = $get_webp('Compastian Marketplace Commerce WebP', 'marketplace-commerce.webp');

$about_sections = [
    // 1. HERO (cloud-microservices.webp)
    f_sec([
        f_col(75, [
            f_w('heading', ['title' => 'TENTANG COMPASTIAN GROUP', 'header_size' => 'h6', 'title_color' => '#FF6A1A', 'typography_typography' => 'custom', 'typography_letter_spacing' => ['unit' => 'px', 'size' => 2]]),
            f_w('heading', ['title' => 'Satu Payung untuk Semua Usaha, Layanan & Aplikasi yang Saya Bangun', 'header_size' => 'h1', 'title_color' => '#F8FAFC', 'typography_typography' => 'custom', 'typography_font_size' => ['unit' => 'px', 'size' => 44], 'typography_font_weight' => '800', 'typography_line_height' => ['unit' => 'em', 'size' => 1.15]]),
            f_w('text-editor', ['editor' => '<p style="color:#CBD5E1;font-size:18px;line-height:1.7;max-width:650px;">Compastian Group adalah wadah yang menaungi seluruh pekerjaan, layanan pembuatan aplikasi, produk digital, hingga aplikasi gratis untuk publik yang dikerjakan langsung oleh Danu Septi Adi.</p>']),
            f_btn('Lihat Portofolio Founder', 'https://danuseptiadi.my.id', 'left', false, true),
        ]),
        f_col(25, []),
    ], [
        'background_background' => 'classic', 'background_image' => $img_cloud,
        'background_position' => 'center center', 'background_size' => 'cover',
        'background_overlay_background' => 'gradient',
        'background_overlay_color' => 'rgba(11,15,23,0.90)',
        'background_overlay_color_b' => 'rgba(11,15,23,0.38)',
        'background_overlay_gradient_angle' => ['unit' => 'deg', 'size' => 115],
        'padding' => ['unit' => 'px', 'top' => '118', 'right' => '24', 'bottom' => '118', 'left' => '24', 'isLinked' => false],
    ]),

    // 2. FOUNDER HIGHLIGHTS
    f_sec([
        f_col(25, [f_w('counter', ['ending_number' => 3, 'suffix' => '.75', 'title' => 'IPK S1 Informatika ITATS', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        f_col(25, [f_w('counter', ['ending_number' => 6, 'title' => 'Lini Usaha & Layanan', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
        f_col(25, [f_w('counter', ['ending_number' => 9, 'suffix' => '+', 'title' => 'Proyek Publik Open Source', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        f_col(25, [f_w('counter', ['ending_number' => 100, 'suffix' => '%', 'title' => 'Dikerjakan Sendiri (BNSP)', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
    ], f_bg('#121826', 44, 44)),

    // 3. FOUNDER PROFILE SPLIT (corporate-studio.webp)
    f_sec([
        f_col(46, [
            f_w('image', ['image' => $img_studio, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]]),
        ]),
        f_col(54, [
            f_w('heading', ['title' => 'FOUNDER & ENGINEER', 'header_size' => 'h6', 'title_color' => '#FF6A1A']),
            f_w('heading', ['title' => 'Danu Septi Adi', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            f_w('text-editor', ['editor' => '<p style="color:#FFB020;font-size:15px;font-weight:600;margin-top:-6px;">Fullstack Developer, Rust &amp; Automation Engineer • Surabaya, Indonesia (GMT+7) • BNSP Certified</p>
            <p style="color:#94A3B8;font-size:16px;line-height:1.75;">Lulusan S1 Teknik Informatika <strong>ITATS</strong> (IPK <strong>3,75/4,00</strong>) dengan skripsi membangun aplikasi penilaian pemrograman daring memakai model Prototype. Sehari-hari fokus mengerjakan sistem web, aplikasi, otomatisasi, dan berbagai eksperimen teknis.</p>
            <p style="color:#94A3B8;font-size:16px;line-height:1.75;">Teknologi yang biasa dipakai meliputi Laravel, React, Next.js, Nuxt.js, ASP.NET Core, Rust, Go, Selenium, Puppeteer, webhook pipelines, serta database MySQL, PostgreSQL, SQL Server, MongoDB, Redis, dan ClickHouse.</p>
            <p style="margin-top:18px;display:flex;flex-wrap:wrap;gap:12px;">
              <a class="cg-btn-primary" style="display:inline-block;text-decoration:none;" href="https://danuseptiadi.my.id" target="_blank" rel="noopener">danuseptiadi.my.id ↗</a>
              <a style="display:inline-block;padding:12px 22px;border-radius:10px;border:1px solid #FF6A1A;color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi" target="_blank" rel="noopener">GitHub Profile ↗</a>
            </p>']),
        ], ['padding' => ['unit' => 'px', 'top' => '8', 'right' => '16', 'bottom' => '8', 'left' => '32', 'isLinked' => false]]),
    ], f_bg('#0B0F17', 76, 68)),

    // 4. LINI USAHA & HOBI YANG DINAUNGI COMPASTIAN GROUP
    f_sec([f_col(100, [
        f_w('heading', ['title' => 'Apa Saja yang Dinaungi Compastian Group?', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        f_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;max-width:680px;margin:0 auto;">Mulai dari jasa pembuatan aplikasi untuk klien, penjualan produk digital, pekerjaan sampingan, sampai aplikasi gratis yang bisa dipakai siapa saja.</p>']),
    ])], f_bg('#121826', 68, 12)),
    f_sec([
        f_col(33, [f_icon('fas fa-globe', 'Pembuatan Website', 'Company profile, landing page, sistem informasi, toko online, dan optimasi SEO.')]),
        f_col(33, [f_icon('fas fa-mobile-alt', 'Aplikasi Web & Mobile', 'Aplikasi Android (Kotlin / React Native Expo), dashboard admin, dan portal pelanggan.', '#FFB020')]),
        f_col(33, [f_icon('fas fa-robot', 'Bot Telegram & Otomatisasi', 'Bot layanan otomatis, webhook pipelines, scraping, Selenium, dan Puppeteer.')]),
    ], f_bg('#121826', 16, 12)),
    f_sec([
        f_col(33, [f_icon('fas fa-desktop', 'Aplikasi Desktop', 'Tool produktivitas dan utilitas desktop ringan untuk kebutuhan kerja harian.', '#FFB020')]),
        f_col(33, [f_icon('fas fa-shopping-bag', 'Produk Digital', 'Penjualan produk digital seperti utilitas game, template web, dan tool kustom.')]),
        f_col(33, [f_icon('fas fa-gift', 'Aplikasi Gratis untuk Publik', 'Berbagi aplikasi ringan bebas iklan seperti TVKu, D-Slim, Ketuk2x, dan Classic Project Web.', '#FFB020')]),
    ], f_bg('#121826', 12, 72)),

    // 5. CERITA PENGEMBANGAN (marketplace-commerce.webp)
    f_sec([
        f_col(52, [
            f_w('heading', ['title' => 'KENAPA HARUS SATU PAYUNG?', 'header_size' => 'h6', 'title_color' => '#FFB020']),
            f_w('heading', ['title' => 'Merapikan Proyek Klien, Usaha & Hobi di Satu Tempat', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            f_w('text-editor', ['editor' => '<p style="color:#94A3B8;font-size:16px;line-height:1.75;">Sebelumnya proyek jasa, eksperimen pribadi, dan aplikasi gratis tersebar di banyak akun dan folder tanpa rumah yang jelas. Compastian Group hadir untuk menyatukan identitas, dokumentasi, dan standar teknisnya supaya lebih rapi dan mudah dikenal.</p><p style="color:#94A3B8;font-size:16px;line-height:1.75;">Prinsipnya tetap sederhana: aplikasi harus cepat, hemat sumber daya, dan benar-benar terpakai oleh penggunanya.</p>']),
        ], ['padding' => ['unit' => 'px', 'top' => '12', 'right' => '32', 'bottom' => '12', 'left' => '16', 'isLinked' => false]]),
        f_col(48, [f_w('image', ['image' => $img_market, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
    ], f_bg('#0B0F17', 72, 68)),

    // 6. KARYA GRATIS & OPEN-SOURCE
    f_sec([f_col(100, [
        f_w('heading', ['title' => 'Beberapa Aplikasi Gratis yang Sudah Rilis', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        f_w('text-editor', ['editor' => '[compastian_news_grid count="3"]']),
        f_btn('Lihat Semua Proyek', '/news/', 'center', true),
    ])], f_bg('#121826', 68, 68)),

    // 7. CTA (clean Obsidian gradient — ZERO duplicate image)
    f_sec([f_col(100, [
        f_w('heading', ['title' => 'Punya Ide Website, Aplikasi, atau Bot Telegram?', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        f_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;font-size:16px;max-width:600px;margin:0 auto;">Langsung ngobrol lewat halaman kontak atau kunjungi portofolio pribadi di danuseptiadi.my.id.</p>']),
        f_btn('Hubungi Saya', '/contact/', 'center'),
    ])], f_bg('#0B0F17', 76, 80)),
];

$about = get_page_by_path('about');
if (!$about) { fwrite(STDERR, "About page not found\n"); exit(1); }
update_post_meta($about->ID, '_elementor_edit_mode', 'builder');
update_post_meta($about->ID, '_elementor_template_type', 'wp-page');
update_post_meta($about->ID, '_elementor_version', '4.4.6');
update_post_meta($about->ID, '_elementor_data', wp_slash(wp_json_encode($about_sections)));
update_post_meta($about->ID, '_wp_page_template', 'elementor_header_footer');
delete_post_meta($about->ID, '_elementor_css');

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[OK] About Us (ID {$about->ID}) updated with authentic Danu Septi Adi founder profile & 9 sections!\n";
