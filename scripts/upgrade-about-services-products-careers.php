<?php
/**
 * 1. Swaps About Us hero image to cloud-microservices.webp.
 * 2. Upgrades Services, Products, and Careers to rich multi-section native
 *    Elementor JSON layouts populated with realistic Compastian Group data.
 */

function s_id(): string { return substr(md5(uniqid((string) mt_rand(), true)), 0, 7); }
function s_w(string $t, array $s): array { return ['id' => s_id(), 'elType' => 'widget', 'widgetType' => $t, 'settings' => $s, 'elements' => []]; }
function s_col(int $sz, array $ws, array $ex = []): array { return ['id' => s_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $sz], $ex), 'elements' => $ws]; }
function s_sec(array $cols, array $s = []): array { return ['id' => s_id(), 'elType' => 'section', 'settings' => $s, 'elements' => $cols]; }
function s_bg(string $c, int $t = 72, int $b = 72): array {
    return ['background_background' => 'classic', 'background_color' => $c, 'padding' => ['unit' => 'px', 'top' => (string)$t, 'right' => '24', 'bottom' => (string)$b, 'left' => '24', 'isLinked' => false]];
}
function s_icon(string $icon, string $title, string $desc, string $color = '#FF6A1A'): array {
    return s_w('icon-box', [
        'selected_icon' => ['value' => $icon, 'library' => 'fa-solid'],
        'view' => 'stacked', 'shape' => 'rounded',
        'title_text' => $title, 'description_text' => $desc,
        'primary_color' => 'rgba(255,106,26,0.14)', 'secondary_color' => $color,
        'title_color' => '#F8FAFC', 'description_color' => '#94A3B8',
    ]);
}
function s_btn(string $text, string $url, string $align = 'left', bool $outline = false): array {
    $s = ['text' => $text, 'link' => ['url' => $url], 'size' => 'lg', 'align' => $align, 'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true]];
    if ($outline) {
        $s['background_color'] = 'transparent'; $s['button_text_color'] = '#FF6A1A';
        $s['border_border'] = 'solid'; $s['border_width'] = ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true];
        $s['border_color'] = '#FF6A1A';
    } else {
        $s['background_color'] = '#FF6A1A'; $s['button_text_color'] = '#0B0F17';
    }
    return s_w('button', $s);
}
function s_hero(string $badge, string $title, string $sub, array $img, string $btn = '', string $url = ''): array {
    $ws = [
        s_w('heading', ['title' => strtoupper($badge), 'header_size' => 'h6', 'title_color' => '#FF6A1A', 'typography_typography' => 'custom', 'typography_letter_spacing' => ['unit' => 'px', 'size' => 2]]),
        s_w('heading', ['title' => $title, 'header_size' => 'h1', 'title_color' => '#F8FAFC', 'typography_typography' => 'custom', 'typography_font_size' => ['unit' => 'px', 'size' => 46], 'typography_font_weight' => '800', 'typography_line_height' => ['unit' => 'em', 'size' => 1.14]]),
        s_w('text-editor', ['editor' => '<p style="color:#CBD5E1;font-size:18px;line-height:1.7;max-width:640px;">' . $sub . '</p>']),
    ];
    if ($btn) $ws[] = s_btn($btn, $url);
    return s_sec([s_col(75, $ws), s_col(25, [])], [
        'background_background' => 'classic', 'background_image' => $img,
        'background_position' => 'center center', 'background_size' => 'cover',
        'background_overlay_background' => 'gradient',
        'background_overlay_color' => 'rgba(11,15,23,0.90)',
        'background_overlay_color_b' => 'rgba(11,15,23,0.36)',
        'background_overlay_gradient_angle' => ['unit' => 'deg', 'size' => 115],
        'padding' => ['unit' => 'px', 'top' => '120', 'right' => '24', 'bottom' => '120', 'left' => '24', 'isLinked' => false],
    ]);
}
function s_save(string $slug, array $sections): void {
    $p = get_page_by_path($slug);
    if (!$p) return;
    update_post_meta($p->ID, '_elementor_edit_mode', 'builder');
    update_post_meta($p->ID, '_elementor_template_type', 'wp-page');
    update_post_meta($p->ID, '_elementor_version', '4.4.6');
    update_post_meta($p->ID, '_elementor_data', wp_slash(wp_json_encode($sections)));
    update_post_meta($p->ID, '_wp_page_template', 'elementor_header_footer');
    delete_post_meta($p->ID, '_elementor_css');
    echo "[UPGRADED] $slug (ID {$p->ID}, " . count($sections) . " sections)\n";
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

// ==================== 1. SWAP ABOUT HERO IMAGE ====================
$about = get_page_by_path('about');
if ($about) {
    $data = json_decode(get_post_meta($about->ID, '_elementor_data', true), true);
    if (is_array($data) && isset($data[0]['settings'])) {
        $data[0]['settings']['background_image'] = $img_cloud;
        $data[0]['settings']['background_overlay_color'] = 'rgba(11,15,23,0.88)';
        $data[0]['settings']['background_overlay_color_b'] = 'rgba(11,15,23,0.34)';
        update_post_meta($about->ID, '_elementor_data', wp_slash(wp_json_encode($data)));
        delete_post_meta($about->ID, '_elementor_css');
        echo "[ABOUT HERO SWAPPED] -> cloud-microservices.webp (ID {$about->ID})\n";
    }
}

// ==================== 2. SERVICES (RICH 7 SECTIONS) ====================
s_save('services', [
    s_hero('Our Services', 'End-to-End Enterprise & Marketplace Engineering', 'Dari integrasi ERP inti hingga pipeline AI Analytics real-time — dirancang modular, open-source, dan siap produksi.', $img_cloud, 'Konsultasi Sekarang', '/contact/'),
    s_sec([
        s_col(25, [s_w('counter', ['ending_number' => 6, 'title' => 'Core Service Lines', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        s_col(25, [s_w('counter', ['ending_number' => 19, 'title' => 'Supported Microservices', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
        s_col(25, [s_w('counter', ['ending_number' => 99, 'suffix' => '.9%', 'title' => 'Target API Uptime', 'number_color' => '#FF6A1A', 'title_color' => '#CBD5E1'])]),
        s_col(25, [s_w('counter', ['ending_number' => 24, 'suffix' => 'h', 'title' => 'SLA Response Time', 'number_color' => '#FFB020', 'title_color' => '#CBD5E1'])]),
    ], s_bg('#121826', 44, 44)),
    s_sec([
        s_col(33, [s_icon('fas fa-id-card', 'ERP & Identity Core', 'Implementasi Identity, Organization, HR, CRM, dan Administration berbasis Laravel 12 + Keycloak OIDC.')]),
        s_col(33, [s_icon('fas fa-shopping-cart', 'Marketplace Commerce', 'Katalog multi-vendor NestJS + MongoDB, checkout ACID Order/Inventory/Billing dengan Spring Boot.', '#FFB020')]),
        s_col(33, [s_icon('fas fa-brain', 'AI Analytics & ML', 'Demand forecasting, rekomendasi produk, anomaly/fraud detection dengan FastAPI + ClickHouse.')]),
    ], s_bg('#0B0F17', 72, 16)),
    s_sec([
        s_col(33, [s_icon('fas fa-search', 'Search & Integrations', 'Full-text Elasticsearch search, HMAC webhook verification, dan adapter logistik (Go Gin).', '#FFB020')]),
        s_col(33, [s_icon('fas fa-stream', 'Realtime Event Streaming', 'RabbitMQ consumer throughput tinggi & live WebSocket order tracking berbasis Rust Tokio.')]),
        s_col(33, [s_icon('fas fa-file-invoice', 'Reporting & Compliance', 'Ekspor laporan settlement, pajak, dan audit dokumen PDF/CSV berbasis ASP.NET Core 10.', '#FFB020')]),
    ], s_bg('#0B0F17', 16, 72)),
    s_sec([
        s_col(50, [s_w('image', ['image' => $img_market, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
        s_col(50, [
            s_w('heading', ['title' => 'DELIVERY WORKFLOW', 'header_size' => 'h6', 'title_color' => '#FF6A1A']),
            s_w('heading', ['title' => '4 Tahap Implementasi Terukur', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            s_w('text-editor', ['editor' => '<ol style="color:#CBD5E1;font-size:15px;line-height:1.95;padding-left:20px;"><li><strong>Discovery &amp; ADR:</strong> pemetaan bounded context, kontrak OpenAPI/AsyncAPI, dan kepemilikan DB.</li><li><strong>Foundation &amp; Security:</strong> Docker multi-container, Kong/Traefik, Keycloak OIDC, CI/CD.</li><li><strong>Build &amp; Integration:</strong> pengembangan per service, unit/integration testing, &amp; RabbitMQ events.</li><li><strong>Observe &amp; Scale:</strong> Prometheus, Grafana, Loki, backup drill, dan readiness production.</li></ol>']),
        ], ['padding' => ['unit' => 'px', 'top' => '8', 'right' => '16', 'bottom' => '8', 'left' => '32', 'isLinked' => false]]),
    ], s_bg('#121826', 68, 68)),
    s_sec([s_col(100, [
        s_w('heading', ['title' => 'Siap Memulai Proyek Bersama Kami?', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        s_w('text-editor', ['editor' => '<p style="text-align:center;color:#94A3B8;font-size:16px;">Ceritakan kebutuhan sistem Anda — tim kami akan merespons dalam &lt; 24 jam kerja.</p>']),
        s_btn('Hubungi Tim Kami', '/contact/', 'center'),
    ])], s_bg('#0B0F17', 72, 76)),
]);

// ==================== 3. PRODUCTS (RICH 6 SECTIONS) ====================
s_save('products', [
    s_hero('Product Ecosystem', 'Modular Platforms Built for Modern Marketplaces', 'Seluruh modul produk dapat dijalankan terpisah maupun dirangkai lewat Kong API Gateway &amp; RabbitMQ.', $img_market, 'Minta Demo', '/contact/'),
    s_sec([
        s_col(33, [s_icon('fas fa-shopping-bag', 'Compastian Marketfront', 'Storefront pembeli Next.js 16 + Tailwind, pencarian cepat Elasticsearch, keranjang &amp; checkout multi-vendor.')]),
        s_col(33, [s_icon('fas fa-tachometer-alt', 'Compastian Command', 'Dashboard operasional internal React + TypeScript dengan live status microservices &amp; kontrol RBAC.', '#FFB020')]),
        s_col(33, [s_icon('fas fa-robot', 'Compastian Insight AI', 'Platform analitik ClickHouse + FastAPI: demand forecasting, rekomendasi SKU, dan deteksi anomali.')]),
    ], s_bg('#0B0F17', 72, 48)),
    s_sec([
        s_col(50, [
            s_w('heading', ['title' => 'ENTERPRISE PLATFORM', 'header_size' => 'h6', 'title_color' => '#FF6A1A']),
            s_w('heading', ['title' => 'Compastian Commerce & Billing Core', 'header_size' => 'h2', 'title_color' => '#F8FAFC']),
            s_w('text-editor', ['editor' => '<p style="color:#94A3B8;font-size:16px;line-height:1.75;">Dirancang untuk transaksi bebas <em>overselling</em> menggunakan Java 21 Spring Boot (Order, Inventory, Billing) dengan pola Saga, transactional outbox, dan idempotency key.</p>']),
            s_btn('Lihat Layanan Terkait', '/services/', 'left', true),
        ], ['padding' => ['unit' => 'px', 'top' => '12', 'right' => '32', 'bottom' => '12', 'left' => '16', 'isLinked' => false]]),
        s_col(50, [s_w('image', ['image' => $img_hero, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]])]),
    ], s_bg('#121826', 64, 64)),
    s_sec([s_col(100, [
        s_w('heading', ['title' => 'Perbandingan Modul Produk', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        s_w('text-editor', ['editor' => '<div style="overflow-x:auto;margin-top:24px;"><table style="width:100%;border-collapse:collapse;color:#CBD5E1;font-size:15px;"><thead><tr style="background:#161E2E;color:#FF6A1A;text-align:left;"><th style="padding:14px;border-bottom:1px solid rgba(148,163,184,0.2);">Produk</th><th style="padding:14px;border-bottom:1px solid rgba(148,163,184,0.2);">Tech Stack</th><th style="padding:14px;border-bottom:1px solid rgba(148,163,184,0.2);">Database</th><th style="padding:14px;border-bottom:1px solid rgba(148,163,184,0.2);">Lisensi</th></tr></thead><tbody>
        <tr style="border-bottom:1px solid rgba(148,163,184,0.12);"><td style="padding:14px;"><strong>Marketfront</strong></td><td style="padding:14px;">Next.js 16 + Go Search</td><td style="padding:14px;">Elasticsearch + MongoDB</td><td style="padding:14px;color:#10B981;">Open Source</td></tr>
        <tr style="border-bottom:1px solid rgba(148,163,184,0.12);"><td style="padding:14px;"><strong>Command</strong></td><td style="padding:14px;">React + TypeScript + Laravel 12</td><td style="padding:14px;">PostgreSQL + MySQL</td><td style="padding:14px;color:#10B981;">Open Source</td></tr>
        <tr style="border-bottom:1px solid rgba(148,163,184,0.12);"><td style="padding:14px;"><strong>Insight AI</strong></td><td style="padding:14px;">FastAPI + Rust Tokio</td><td style="padding:14px;">ClickHouse + Redis</td><td style="padding:14px;color:#10B981;">Open Source</td></tr>
        <tr><td style="padding:14px;"><strong>Reporting Suite</strong></td><td style="padding:14px;">ASP.NET Core 10</td><td style="padding:14px;">PostgreSQL</td><td style="padding:14px;color:#10B981;">Open Source</td></tr>
        </tbody></table></div>']),
    ])], s_bg('#0B0F17', 64, 68)),
    s_sec([s_col(100, [
        s_w('heading', ['title' => 'Ingin Demo Langsung?', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        s_btn('Jadwalkan Demo', '/contact/', 'center'),
    ])], s_bg('#121826', 64, 68)),
]);

// ==================== 4. CAREERS (RICH 6 SECTIONS WITH REALISTIC OPENINGS) ====================
s_save('careers', [
    s_hero('Careers at Compastian', 'Build Real Polyglot Systems With Us', 'Kami mencari engineer yang suka membangun arsitektur nyata, rapi, dan terukur di lingkungan remote-friendly.', $img_studio, 'Lihat Posisi Terbuka', '#open-roles'),
    s_sec([
        s_col(25, [s_icon('fas fa-laptop-house', 'Remote-First', 'Kerja fleksibel lintas kota dengan komunikasi asinkron yang jelas.')]),
        s_col(25, [s_icon('fas fa-book-open', 'Learning Budget', 'Dukungan sertifikasi, buku teknis, dan kontribusi open-source.', '#FFB020')]),
        s_col(25, [s_icon('fas fa-heartbeat', 'Health & Wellness', 'Asuransi kesehatan & cuti tahunan yang layak.')]),
        s_col(25, [s_icon('fas fa-rocket', 'Modern Tech Stack', 'Pengalaman langsung dengan Go, Rust, Java 21, .NET 10, & AI.', '#FFB020')]),
    ], s_bg('#121826', 60, 60)),
    s_sec([s_col(100, [
        s_w('heading', ['title' => 'Open Positions (6 Roles)', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        s_w('text-editor', ['editor' => '<div id="open-roles" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-top:24px;">
        <div style="background:#121826;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:24px;"><span style="color:#FF6A1A;font-size:12px;font-weight:700;">ENGINEERING • REMOTE</span><h3 style="color:#F8FAFC;margin:8px 0;">Senior Backend Engineer (Go / Rust)</h3><p style="color:#94A3B8;font-size:14px;">Bangun integration gateway HMAC, search API Elasticsearch, dan event processor RabbitMQ berlatensi rendah.</p><a style="color:#FFB020;font-weight:600;text-decoration:none;" href="#apply-form">Lamar Posisi →</a></div>
        <div style="background:#121826;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:24px;"><span style="color:#FF6A1A;font-size:12px;font-weight:700;">COMMERCE • REMOTE</span><h3 style="color:#F8FAFC;margin:8px 0;">Java Spring Boot Engineer</h3><p style="color:#94A3B8;font-size:14px;">Kelola transaksi Order, Inventory locking, dan Billing dengan PostgreSQL, MySQL, serta pola Saga.</p><a style="color:#FFB020;font-weight:600;text-decoration:none;" href="#apply-form">Lamar Posisi →</a></div>
        <div style="background:#121826;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:24px;"><span style="color:#FF6A1A;font-size:12px;font-weight:700;">ERP &amp; WEB • HYBRID</span><h3 style="color:#F8FAFC;margin:8px 0;">Full-Stack Engineer (Laravel / Next.js)</h3><p style="color:#94A3B8;font-size:14px;">Kembangkan Identity, HR, CRM API di Laravel 12 serta storefront Next.js 16 dan dashboard React.</p><a style="color:#FFB020;font-weight:600;text-decoration:none;" href="#apply-form">Lamar Posisi →</a></div>
        <div style="background:#121826;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:24px;"><span style="color:#FF6A1A;font-size:12px;font-weight:700;">AI &amp; DATA • REMOTE</span><h3 style="color:#F8FAFC;margin:8px 0;">AI &amp; Data Engineer (FastAPI / ClickHouse)</h3><p style="color:#94A3B8;font-size:14px;">Rancang pipeline forecasting, rekomendasi produk, dan deteksi anomali transaksi marketplace.</p><a style="color:#FFB020;font-weight:600;text-decoration:none;" href="#apply-form">Lamar Posisi →</a></div>
        <div style="background:#121826;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:24px;"><span style="color:#FF6A1A;font-size:12px;font-weight:700;">REPORTING • REMOTE</span><h3 style="color:#F8FAFC;margin:8px 0;">.NET Core Engineer (ASP.NET Core 10)</h3><p style="color:#94A3B8;font-size:14px;">Bangun API reporting, ekspor dokumen PDF/CSV, dan audit kepatuhan di atas PostgreSQL.</p><a style="color:#FFB020;font-weight:600;text-decoration:none;" href="#apply-form">Lamar Posisi →</a></div>
        <div style="background:#121826;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:24px;"><span style="color:#FF6A1A;font-size:12px;font-weight:700;">PLATFORM • REMOTE</span><h3 style="color:#F8FAFC;margin:8px 0;">DevSecOps Engineer</h3><p style="color:#94A3B8;font-size:14px;">Kelola multi-container Docker, Kong, Traefik, Keycloak OIDC, Prometheus, Grafana &amp; Loki.</p><a style="color:#FFB020;font-weight:600;text-decoration:none;" href="#apply-form">Lamar Posisi →</a></div>
        </div>']),
    ])], s_bg('#0B0F17', 68, 68)),
    s_sec([s_col(100, [
        s_w('heading', ['title' => 'Kirim Lamaran Singkat', 'header_size' => 'h2', 'title_color' => '#F8FAFC', 'align' => 'center']),
        s_w('text-editor', ['editor' => '<form id="apply-form" class="cg-form" style="margin:24px auto 0;" method="post" action="#applied"><label>Nama Lengkap</label><input type="text" placeholder="Nama Anda" required><label>Email</label><input type="email" placeholder="nama@email.com" required><label>Posisi</label><select><option>Senior Backend Engineer (Go / Rust)</option><option>Java Spring Boot Engineer</option><option>Full-Stack Engineer (Laravel / Next.js)</option><option>AI &amp; Data Engineer (FastAPI / ClickHouse)</option><option>.NET Core Engineer</option><option>DevSecOps Engineer</option></select><label>Link GitHub / Portofolio</label><input type="url" placeholder="https://github.com/username" required><p style="margin-top:20px;"><button type="submit" class="cg-btn-primary" style="border:none;cursor:pointer;width:100%;">Kirim Lamaran</button></p></form>']),
    ])], s_bg('#121826', 64, 80)),
]);

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[ALL PAGES UPGRADED]\n";
