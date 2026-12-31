<?php
/**
 * 1. Updates /products/ with real Compastian Group products (D-Slim, TVKu, Ketuk2x,
 *    MyNotes, Automation Builder, Classic Project Web) + bespoke WebP thumbnails.
 * 2. Polishes /about/: removes overly personal thesis/GPA text and replaces the
 *    founder photo with a crisp, branded Compastian Group Founder Card.
 */

function p_id(): string { return substr(md5(uniqid((string) mt_rand(), true)), 0, 7); }
function p_w(string $t, array $s): array { return ['id' => p_id(), 'elType' => 'widget', 'widgetType' => $t, 'settings' => $s, 'elements' => []]; }
function p_col(int $sz, array $ws, array $ex = []): array { return ['id' => p_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $sz], $ex), 'elements' => $ws]; }
function p_sec(array $cols, array $s = []): array { return ['id' => p_id(), 'elType' => 'section', 'settings' => $s, 'elements' => $cols]; }
function p_bg(string $c, int $t = 72, int $b = 72): array {
    return ['background_background' => 'classic', 'background_color' => $c, 'padding' => ['unit' => 'px', 'top' => (string)$t, 'right' => '24', 'bottom' => (string)$b, 'left' => '24', 'isLinked' => false]];
}
function p_btn(string $text, string $url, string $align = 'left'): array {
    return p_w('button', [
        'text' => $text, 'link' => ['url' => $url], 'size' => 'lg', 'align' => $align,
        'background_color' => '#FF6A1A', 'button_text_color' => '#0B0F17',
        'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true],
    ]);
}

$img_url = fn(string $rel) => content_url('/uploads/compastian/' . $rel);
$get_att = function (string $title, string $rel): array {
    $q = get_posts(['post_type' => 'attachment', 'title' => $title, 'post_status' => 'inherit', 'posts_per_page' => 1]);
    return !empty($q) ? ['id' => $q[0]->ID, 'url' => wp_get_attachment_url($q[0]->ID)] : ['id' => '', 'url' => content_url('/uploads/compastian/' . $rel)];
};

$img_market = $get_att('Compastian Marketplace Commerce WebP', 'marketplace-commerce.webp');

// ==================== 1. UPDATE /products/ WITH REAL APPS ====================
$cards = [
    ['D-Slim',             'ANDROID • OFFLINE',     'posts/d-slim.webp',              'Kompres foto, video, PDF, Office & ZIP langsung di HP (2,01 GB → 450 MB, hemat 78,1%). Gratis & bebas iklan.', 'https://d-slim.is-fast.my.id/', '/d-slim-kompres-offline-android/'],
    ['TVKu',               'ANDROID TV • STB',      'posts/tvku.webp',                'Aplikasi streaming TV Indonesia super ringan (1,41 MB) untuk STB RAM 1 GB & Android TV. Langsung fullscreen, bebas iklan.', 'https://tvku.is-fast.my.id/', '/tvku-stream-tv-indonesia-ringan/'],
    ['Ketuk2x',            'ANDROID UTILITY',       'posts/ketuk2x.webp',             'Nyalakan & matikan layar tanpa tombol power (36,4 KB). Tanpa root, bebas iklan, aman bersama mobile banking.', 'https://ketuk2x.is-fast.my.id/', '/ketuk2x-layar-android-36kb/'],
    ['MyNotes',            'REACT NATIVE • SQLITE', 'posts/mynotes.webp',             'Catatan keuangan offline-first dengan multi-mata uang, kalkulator kurs, dan FX Radar XAUUSD.', 'https://github.com/danu-septi-adi/mynotes', '/mynotes-keuangan-pribadi-offline/'],
    ['Automation Builder', 'WORKFLOW • WEB',        'posts/automation-builder.webp',  'Antarmuka visual untuk merangkai pipeline tugas & otomatisasi modular langsung di browser.', 'https://github.com/danu-septi-adi/automation-builder', '/automation-builder-pipeline-visual/'],
    ['Classic Project Web','OPEN SOURCE CATALOG',   'posts/classic-project-web.webp', 'Katalog & showcase terpadu untuk berbagai inisiatif emulasi retro.', 'https://github.com/danu-septi-adi/classic-project-web', '/classic-project-web-emulasi-retro/'],
];

$grid_html = '<div class="cg-news-grid">';
foreach ($cards as [$name, $cat, $img, $desc, $live, $detail]) {
    $grid_html .= '<div class="cg-news-card" style="cursor:default;">';
    $grid_html .= '<div class="cg-news-thumb"><img src="' . esc_url($img_url($img)) . '" alt="' . esc_attr($name) . '" loading="lazy"><span class="cg-news-cat">' . esc_html($cat) . '</span></div>';
    $grid_html .= '<div class="cg-news-body">';
    $grid_html .= '<h3 class="cg-news-title">' . esc_html($name) . '</h3>';
    $grid_html .= '<p class="cg-news-excerpt">' . esc_html($desc) . '</p>';
    $grid_html .= '<div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;">';
    $grid_html .= '<a class="cg-news-more" href="' . esc_url($live) . '" target="_blank" rel="noopener">Buka Produk ↗</a>';
    $grid_html .= '<a style="color:#94A3B8;font-size:0.86rem;text-decoration:none;" href="' . esc_url($detail) . '">Detail Artikel →</a>';
    $grid_html .= '</div></div></div>';
}
$grid_html .= '</div>';

$products_sections = [
    p_sec([
        p_col(75, [
            p_w('heading', ['title' => 'PRODUK & APLIKASI', 'header_size' => 'h6', 'title_color' => '#FF6A1A', 'typography_typography' => 'custom', 'typography_letter_spacing' => ['unit' => 'px', 'size' => 2]]),
            p_w('heading', ['title' => 'Produk Nyata dari Compastian Group', 'header_size' => 'h1', 'title_color' => '#F8FAFC', 'typography_typography' => 'custom', 'typography_font_size' => ['unit' => 'px', 'size' => 46], 'typography_font_weight' => '800', 'typography_line_height' => ['unit' => 'em', 'size' => 1.15]]),
            p_w('text-editor', ['editor' => '<p style="color:#CBD5E1;font-size:18px;line-height:1.7;max-width:640px;">Kumpulan aplikasi gratis, utilitas Android, dan proyek open-source yang sudah dirilis dan dapat langsung digunakan, ditambah layanan &amp; produk digital kustom.</p>']),
        ]),
        p_col(25, []),
    ], [
        'background_background' => 'classic', 'background_image' => $img_market,
        'background_position' => 'center center', 'background_size' => 'cover',
        'background_overlay_background' => 'gradient',
        'background_overlay_color' => 'rgba(11,15,23,0.92)',
        'background_overlay_color_b' => 'rgba(11,15,23,0.40)',
        'background_overlay_gradient_angle' => ['unit' => 'deg', 'size' => 115],
        'padding' => ['unit' => 'px', 'top' => '112', 'right' => '24', 'bottom' => '112', 'left' => '24', 'isLinked' => false],
    ]),
    p_sec([p_col(100, [
        p_w('heading', ['title' => 'Aplikasi Gratis & Open Source', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        p_w('text-editor', ['editor' => $grid_html]),
    ])], p_bg('#0B0F17', 72, 72)),
    p_sec([p_col(100, [
        p_w('heading', ['title' => 'Produk Digital & Pemesanan Kustom', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        p_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;max-width:640px;margin:0 auto;">Selain aplikasi gratis di atas, kami juga menyediakan jasa pembuatan website, aplikasi web/mobile, bot Telegram, desktop app, dan produk digital sesuai kebutuhan.</p>']),
        p_btn('Diskusikan Kebutuhan Anda', '/contact/', 'center'),
    ])], p_bg('#121826', 68, 72)),
];

$prod = get_page_by_path('products');
if ($prod) {
    update_post_meta($prod->ID, '_elementor_data', wp_slash(wp_json_encode($products_sections)));
    delete_post_meta($prod->ID, '_elementor_css');
    echo "[UPDATED] /products/ (ID {$prod->ID}) with D-Slim, TVKu, Ketuk2x, MyNotes, Automation Builder, Classic Project Web\n";
}

// ==================== 2. POLISH /about/ FOUNDER SECTION ====================
$about = get_page_by_path('about');
if ($about) {
    $data = json_decode(get_post_meta($about->ID, '_elementor_data', true), true);
    if (is_array($data)) {
        // Section index 1 = counters, index 2 = founder split
        if (isset($data[1]['elements'][0]['elements'][0]['settings'])) {
            $data[1]['elements'][0]['elements'][0]['settings']['ending_number'] = 6;
            $data[1]['elements'][0]['elements'][0]['settings']['suffix'] = '+';
            $data[1]['elements'][0]['elements'][0]['settings']['title'] = 'Aplikasi & Produk Rilis';
        }
        // Replace generic studio photo with sleek branded Founder identity card (Obsidian + CG Octagon)
        $logo_url = esc_url($img_url('logo-cg-dark-bg.png'));
        $data[2]['elements'][0]['elements'] = [
            p_w('text-editor', ['editor' => '
                <div style="background:linear-gradient(145deg,#121826,#0B0F17);border:1px solid rgba(255,106,26,0.35);border-radius:22px;padding:44px 32px;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,0.45);">
                  <img src="' . $logo_url . '" alt="Compastian Group" style="width:118px;height:auto;margin:0 auto 20px;display:block;">
                  <div style="color:#F8FAFC;font-size:22px;font-weight:800;letter-spacing:0.04em;">DANU SEPTI ADI</div>
                  <div style="color:#FF6A1A;font-size:13px;font-weight:700;letter-spacing:0.08em;margin-top:6px;">FOUNDER • COMPASTIAN GROUP</div>
                  <div style="color:#94A3B8;font-size:13px;margin-top:12px;">Surabaya, Indonesia • BNSP Certified Developer</div>
                </div>']),
        ];
        // Clean, professional founder bio (no overly personal GPA/thesis wording)
        $data[2]['elements'][1]['elements'][2]['settings']['editor'] = '
            <p style="color:#FFB020;font-size:15px;font-weight:600;margin-top:-6px;">Fullstack Developer, Rust &amp; Automation Engineer • Surabaya, Indonesia • BNSP Certified</p>
            <p style="color:#94A3B8;font-size:16px;line-height:1.75;">Membangun dan mengelola berbagai layanan digital di bawah payung <strong>Compastian Group</strong>: mulai dari website, aplikasi web &amp; mobile, bot Telegram, desktop app, produk digital, hingga aplikasi gratis untuk pengguna umum seperti <strong>TVKu</strong>, <strong>D-Slim</strong>, dan <strong>Ketuk2x</strong>.</p>
            <p style="color:#94A3B8;font-size:16px;line-height:1.75;">Fokus utama berada pada performa ringan, keamanan yang rapi, otomatisasi alur kerja, dan ekosistem teknologi open-source.</p>
            <p style="margin-top:18px;display:flex;flex-wrap:wrap;gap:12px;">
              <a class="cg-btn-primary" style="display:inline-block;text-decoration:none;" href="https://danuseptiadi.my.id" target="_blank" rel="noopener">danuseptiadi.my.id ↗</a>
              <a style="display:inline-block;padding:12px 22px;border-radius:10px;border:1px solid #FF6A1A;color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi" target="_blank" rel="noopener">GitHub Profile ↗</a>
            </p>';
        update_post_meta($about->ID, '_elementor_data', wp_slash(wp_json_encode($data)));
        delete_post_meta($about->ID, '_elementor_css');
        echo "[POLISHED] /about/ (ID {$about->ID}) founder card & professional bio updated\n";
    }
}

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
