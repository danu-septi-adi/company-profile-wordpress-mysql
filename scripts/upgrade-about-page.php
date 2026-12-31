<?php
/**
 * Upgrades the About Us page (ID 6) to a rich, enterprise-grade 9-section
 * NATIVE Elementor JSON layout with WebP visuals stored in MySQL.
 */

function a_id(): string { return substr(md5(uniqid((string) mt_rand(), true)), 0, 7); }
function a_w(string $t, array $s): array { return ['id' => a_id(), 'elType' => 'widget', 'widgetType' => $t, 'settings' => $s, 'elements' => []]; }
function a_col(int $sz, array $ws, array $ex = []): array { return ['id' => a_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $sz], $ex), 'elements' => $ws]; }
function a_sec(array $cols, array $s = []): array { return ['id' => a_id(), 'elType' => 'section', 'settings' => $s, 'elements' => $cols]; }
function a_bg(string $c, int $t = 72, int $b = 72): array {
    return ['background_background' => 'classic', 'background_color' => $c, 'padding' => ['unit' => 'px', 'top' => (string)$t, 'right' => '24', 'bottom' => (string)$b, 'left' => '24', 'isLinked' => false]];
}
function a_icon(string $icon, string $title, string $desc, string $color = '#FF6A1A'): array {
    return a_w('icon-box', [
        'selected_icon' => ['value' => $icon, 'library' => 'fa-solid'],
        'view' => 'stacked', 'shape' => 'rounded',
        'title_text' => $title, 'description_text' => $desc,
        'primary_color' => 'rgba(255,106,26,0.14)', 'secondary_color' => $color,
        'title_color' => '#F8FAFC', 'description_color' => '#94A3B8',
    ]);
}
function a_btn(string $text, string $url, string $align = 'left', bool $outline = false): array {
    $s = ['text' => $text, 'link' => ['url' => $url], 'size' => 'lg', 'align' => $align, 'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true]];
    if ($outline) {
        $s['background_color'] = 'transparent'; $s['button_text_color'] = '#FF6A1A';
        $s['border_border'] = 'solid'; $s['border_width'] = ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true];
        $s['border_color'] = '#FF6A1A';
    } else {
        $s['background_color'] = '#FF6A1A'; $s['button_text_color'] = '#0B0F17';
    }
    return a_w('button', $s);
}

$get_webp = function (string $title, string $file): array {
    $p = get_posts(['post_type' => 'attachment', 'title' => $title, 'post_status' => 'inherit', 'posts_per_page' => 1]);
    if (!empty($p)) return ['id' => $p[0]->ID, 'url' => wp_get_attachment_url($p[0]->ID)];
    return ['id' => '', 'url' => content_url('/uploads/compastian/' . $file)];
};

$img_hero   = $get_webp('Compastian HQ WebP', 'hero-hq.webp');
$img_studio = $get_webp('Compastian Studio WebP', 'corporate-studio.webp');
$img_cloud  = $get_webp('Compastian Cloud Microservices WebP', 'cloud-microservices.webp');
$img_market = $get_webp('Compastian Marketplace Commerce WebP', 'marketplace-commerce.webp');

$about_sections = [
    // 1. HERO
    a_sec([
        a_col(72, [
            a_w('heading', ['title' => 'ABOUT COMPASTIAN GROUP', 'header_size' => 'h6', 'title_color' => '#FF6A1A', 'typography_typography' => 'custom', 'typography_letter_spacing' => ['unit' => 'px', 'size' => 2]]),
            a_w('heading', ['title' => 'One Organization. Engineered For Scale & Intelligence.', 'header_size' => 'h1', 'title_color' => '#F8FAFC', 'typography_typography' => 'custom', 'typography_font_size' => ['unit' => 'px', 'size' => 46], 'typography_font_weight' => '800', 'typography_line_height' => ['unit' => 'em', 'size' => 1.14]]),
            a_w('text-editor', ['editor' => '<p style="color:#CBD5E1;font-size:18px;line-height:1.7;max-width:640px;">Compastian Group adalah perusahaan teknologi <em>single-company</em> yang menyatukan ekosistem Marketplace, ERP, Commerce Engine, Realtime Event Streaming, dan AI Analytics di atas arsitektur 100% open-source.</p>']),
            a_btn('Explore Vision & Mission', '/vision-mission/', 'left'),
        ]),
        a_col(28, []),
    ], [
        'background_background' => 'classic', 'background_image' => $img_studio,
        'background_position' => 'center center', 'background_size' => 'cover',
        'background_overlay_background' => 'gradient',
        'background_overlay_color' => 'rgba(11,15,23,0.92)',
        'background_overlay_color_b' => 'rgba(11,15,23,0.44)',
        'background_overlay_gradient_angle' => ['unit' => 'deg', 'size' => 115],
        'padding' => ['unit' => 'px', 'top' => '120', 'right' => '24', 'bottom' => '120', 'left' => '24', 'isLinked' => false],
    ]),

    // 2. KPI COUNTERS
    a_sec([
        a_col(25, [a_w('counter', ['ending_number' => 7, 'title' => 'Integrated Departments', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        a_col(25, [a_w('counter', ['ending_number' => 19, 'title' => 'Microservices', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
        a_col(25, [a_w('counter', ['ending_number' => 12, 'title' => 'Implementation Phases', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        a_col(25, [a_w('counter', ['ending_number' => 100, 'suffix' => '%', 'title' => 'Open-Source Core', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
    ], a_bg('#121826', 44, 44)),

    // 3. STORY SPLIT 1 — CLOUD / INFRA
    a_sec([
        a_col(50, [a_w('image', ['image' => $img_cloud, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
        a_col(50, [
            a_w('heading', ['title' => 'OUR STORY & PHILOSOPHY', 'header_size' => 'h6', 'title_color' => '#FF6A1A']),
            a_w('heading', ['title' => 'Real Running Systems, Not Just Architecture Diagrams', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            a_w('text-editor', ['editor' => '<p style="color:#94A3B8;font-size:16px;line-height:1.75;">Banyak organisasi menumpuk layanan dalam satu server monolitik yang rapuh. Compastian Group memilih pendekatan <strong>multi-container (1 proses = 1 container)</strong> agar setiap layanan dapat dikembangkan, diuji, dan diskalakan secara independen.</p><p style="color:#94A3B8;font-size:16px;line-height:1.75;">Setiap keputusan teknis kami dicatat dalam <strong>ADR (Architecture Decision Records)</strong> lengkap dengan kontrak OpenAPI &amp; AsyncAPI.</p>']),
        ], ['padding' => ['unit' => 'px', 'top' => '12', 'right' => '16', 'bottom' => '12', 'left' => '32', 'isLinked' => false]]),
    ], a_bg('#0B0F17', 76, 64)),

    // 4. STORY SPLIT 2 — MARKETPLACE & AI
    a_sec([
        a_col(50, [
            a_w('heading', ['title' => 'SINGLE-COMPANY OPERATING MODEL', 'header_size' => 'h6', 'title_color' => '#FFB020']),
            a_w('heading', ['title' => 'Unified Identity, Isolated Data Ownership', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            a_w('text-editor', ['editor' => '<p style="color:#94A3B8;font-size:16px;line-height:1.75;">Tidak ada struktur holding yang rumit. Seluruh 7 departemen berbagi satu identitas terpusat (<strong>Keycloak OIDC</strong>), tetapi tiap service memegang kepemilikan database sendiri tanpa <em>cross-service SQL JOIN</em>.</p><p style="color:#94A3B8;font-size:16px;line-height:1.75;">Hasilnya: batas keamanan yang jelas, audit trail lengkap, dan analitik AI real-time di <strong>ClickHouse</strong>.</p>']),
            a_btn('Explore Our Services', '/services/', 'left', true),
        ], ['padding' => ['unit' => 'px', 'top' => '12', 'right' => '32', 'bottom' => '12', 'left' => '16', 'isLinked' => false]]),
        a_col(50, [a_w('image', ['image' => $img_market, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
    ], a_bg('#121826', 64, 72)),

    // 5. 7 DEPARTMENTS HEADING
    a_sec([a_col(100, [
        a_w('heading', ['title' => 'Struktur 7 Departemen Digital', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        a_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;max-width:680px;margin:0 auto;">Setiap departemen memiliki tanggung jawab bisnis dan sistem yang tegas namun terhubung lewat API &amp; event bus.</p>']),
    ])], a_bg('#0B0F17', 68, 12)),

    // 6. DEPARTMENTS ROW 1
    a_sec([
        a_col(25, [a_icon('fas fa-crown', 'Executive', 'Kebijakan strategis, persetujuan, KPI, dan overview operasional.')]),
        a_col(25, [a_icon('fas fa-code', 'Engineering', '19 microservices, CI/CD, multi-container Docker, dan R&D.', '#FFB020')]),
        a_col(25, [a_icon('fas fa-briefcase', 'Business & Ops', 'ERP, CRM, order lifecycle, inventory, dan billing.')]),
        a_col(25, [a_icon('fas fa-bullhorn', 'Marketing & Sales', 'WordPress SEO, campaign, lead gen, dan partnership.', '#FFB020')]),
    ], a_bg('#0B0F17', 16, 12)),

    // 7. DEPARTMENTS ROW 2
    a_sec([
        a_col(33, [a_icon('fas fa-users', 'Human Resources', 'Rekrutmen terintegrasi dari WordPress ke Laravel HR, data SDM & absensi.')]),
        a_col(33, [a_icon('fas fa-brain', 'AI & Data Platform', 'Machine learning, rekomendasi, forecasting, ClickHouse, dan data governance.', '#FFB020')]),
        a_col(33, [a_icon('fas fa-shield-alt', 'Security & Compliance', 'Keycloak OIDC, zero-trust network, audit trail, dan restore drills.')]),
    ], a_bg('#0B0F17', 12, 72)),

    // 8. ARCHITECTURE PRINCIPLES ACCORDION
    a_sec([a_col(100, [
        a_w('heading', ['title' => 'Prinsip Rekayasa Kami', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        a_w('accordion', [
            'tabs' => [
                ['tab_title' => '01. Database-per-Service & Derived Analytics', 'tab_content' => '<p>Transaksi inti disimpan di PostgreSQL, MySQL, dan MongoDB sesuai pemilik domain. Elasticsearch &amp; ClickHouse hanya menyimpan data turunan yang bisa di-rebuild dari event RabbitMQ.</p>'],
                ['tab_title' => '02. Security-by-Design & Zero Hardcoded Secrets', 'tab_content' => '<p>Seluruh akses eksternal melewati HTTPS/TLS (Traefik) dan API policy (Kong). Webhook diverifikasi HMAC-SHA256 dan secret dipisahkan lewat environment/secret manager.</p>'],
                ['tab_title' => '03. Observability Sejak Hari Pertama', 'tab_content' => '<p>Metrics (Prometheus), dashboards &amp; alerting (Grafana), serta log terstruktur (Loki) disiapkan agar insiden lintas layanan dapat ditelusuri cepat lewat <code>X-Correlation-ID</code>.</p>'],
            ],
            'title_color' => '#F8FAFC', 'title_background' => '#161E2E',
            'content_color' => '#CBD5E1', 'content_background_color' => '#121826',
            'border_color' => 'rgba(148,163,184,0.2)',
        ]),
    ])], a_bg('#121826', 64, 68)),

    // 9. CTA
    a_sec([a_col(100, [
        a_w('heading', ['title' => 'Want to Build With Compastian Group?', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        a_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;font-size:16px;">Jelajahi peluang karier lintas stack atau ajukan kemitraan bisnis bersama tim kami.</p>']),
        a_btn('Explore Careers', '/careers/', 'center'),
    ])], [
        'background_background' => 'classic', 'background_image' => $img_hero,
        'background_position' => 'center center', 'background_size' => 'cover',
        'background_overlay_background' => 'classic',
        'background_overlay_color' => 'rgba(11,15,23,0.84)',
        'padding' => ['unit' => 'px', 'top' => '84', 'right' => '24', 'bottom' => '84', 'left' => '24', 'isLinked' => false],
    ]),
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
echo "[OK] About Us (ID {$about->ID}) upgraded to 9 rich Elementor sections with WebP visuals!\n";
