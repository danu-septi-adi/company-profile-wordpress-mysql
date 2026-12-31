<?php
/**
 * Compastian Group — Full Enterprise Elementor Site Builder
 * Builds rich, multi-section NATIVE Elementor JSON layouts for ALL corporate pages
 * stored directly in MySQL (`wp_postmeta._elementor_data`).
 */

function el_id(): string { return substr(md5(uniqid((string) mt_rand(), true)), 0, 7); }
function el_w(string $type, array $settings): array {
    return ['id' => el_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => []];
}
function el_col(int $size, array $widgets, array $extra = []): array {
    return ['id' => el_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $size], $extra), 'elements' => $widgets];
}
function el_sec(array $cols, array $settings = []): array {
    return ['id' => el_id(), 'elType' => 'section', 'settings' => $settings, 'elements' => $cols];
}

function el_icon_card(string $icon, string $title, string $desc, string $color = '#38bdf8'): array {
    return el_w('icon-box', [
        'selected_icon'     => ['value' => $icon, 'library' => 'fa-solid'],
        'view'              => 'stacked',
        'shape'             => 'rounded',
        'title_text'        => $title,
        'description_text'  => $desc,
        'primary_color'     => 'rgba(56,189,248,0.14)',
        'secondary_color'   => $color,
        'title_color'       => '#f8fafc',
        'description_color' => '#94a3b8',
    ]);
}

function el_btn(string $text, string $url, string $align = 'left', bool $outline = false): array {
    $s = [
        'text'              => $text,
        'link'              => ['url' => $url],
        'size'              => 'lg',
        'align'             => $align,
        'border_radius'     => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true],
    ];
    if ($outline) {
        $s['background_color']  = 'transparent';
        $s['button_text_color'] = '#38bdf8';
        $s['border_border']     = 'solid';
        $s['border_width']      = ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true];
        $s['border_color']      = '#38bdf8';
    } else {
        $s['background_color']  = '#0ea5e9';
        $s['button_text_color'] = '#0b1120';
    }
    return el_w('button', $s);
}

function el_bg(string $color, int $top = 72, int $bottom = 72): array {
    return [
        'background_background' => 'classic',
        'background_color'      => $color,
        'padding'               => ['unit' => 'px', 'top' => (string) $top, 'right' => '24', 'bottom' => (string) $bottom, 'left' => '24', 'isLinked' => false],
    ];
}

function el_hero(string $badge, string $title, string $subtitle, array $bg_img, string $btn_text = '', string $btn_url = ''): array {
    $widgets = [
        el_w('heading', ['title' => strtoupper($badge), 'header_size' => 'h6', 'title_color' => '#38bdf8', 'typography_typography' => 'custom', 'typography_letter_spacing' => ['unit' => 'px', 'size' => 2]]),
        el_w('heading', ['title' => $title, 'header_size' => 'h1', 'title_color' => '#f8fafc', 'typography_typography' => 'custom', 'typography_font_size' => ['unit' => 'px', 'size' => 46], 'typography_font_weight' => '800', 'typography_line_height' => ['unit' => 'em', 'size' => 1.15]]),
        el_w('text-editor', ['editor' => '<p style="color:#cbd5e1;font-size:18px;line-height:1.7;max-width:640px;">' . $subtitle . '</p>']),
    ];
    if ($btn_text && $btn_url) {
        $widgets[] = el_btn($btn_text, $btn_url, 'left');
    }
    return el_sec([el_col(75, $widgets), el_col(25, [])], [
        'layout'                          => 'boxed',
        'background_background'           => 'classic',
        'background_image'                => $bg_img,
        'background_position'             => 'center center',
        'background_size'                 => 'cover',
        'background_overlay_background'   => 'gradient',
        'background_overlay_color'        => 'rgba(11,17,32,0.90)',
        'background_overlay_color_b'      => 'rgba(11,17,32,0.42)',
        'background_overlay_gradient_angle' => ['unit' => 'deg', 'size' => 115],
        'padding'                         => ['unit' => 'px', 'top' => '115', 'right' => '24', 'bottom' => '115', 'left' => '24', 'isLinked' => false],
    ]);
}

function el_cta(string $heading, string $desc, string $btn_text, string $btn_url): array {
    return el_sec([
        el_col(100, [
            el_w('heading', ['title' => $heading, 'header_size' => 'h2', 'title_color' => '#f8fafc', 'align' => 'center']),
            el_w('text-editor', ['editor' => '<p style="text-align:center;color:#94a3b8;font-size:16px;max-width:640px;margin:0 auto;">' . $desc . '</p>']),
            el_btn($btn_text, $btn_url, 'center'),
        ]),
    ], el_bg('#111a2e', 72, 76));
}

function el_save_page(string $slug, array $sections): void {
    $page = get_page_by_path($slug);
    if (!$page) { echo "[SKIP] $slug not found\n"; return; }
    $id = $page->ID;
    update_post_meta($id, '_elementor_edit_mode', 'builder');
    update_post_meta($id, '_elementor_template_type', 'wp-page');
    update_post_meta($id, '_elementor_version', '4.4.6');
    update_post_meta($id, '_elementor_data', wp_slash(wp_json_encode($sections)));
    update_post_meta($id, '_wp_page_template', 'elementor_header_footer');
    delete_post_meta($id, '_elementor_css');
    echo "[ELEMENTOR OK] $slug (ID $id, " . count($sections) . " sections)\n";
}

// Lookup imported Media Library images
$get_img = function (string $title, string $fallback_rel): array {
    $p = get_posts(['post_type' => 'attachment', 'title' => $title, 'post_status' => 'inherit', 'posts_per_page' => 1]);
    if (!empty($p)) {
        return ['id' => $p[0]->ID, 'url' => wp_get_attachment_url($p[0]->ID)];
    }
    return ['id' => '', 'url' => 'http://localhost:8082/wp-content/uploads/' . $fallback_rel];
};

$hero_img   = $get_img('Compastian Group Headquarters', 'compastian/hero-hq.jpg');
$studio_img = $get_img('Compastian Engineering Studio', 'compastian/corporate-studio.jpg');

// ==================== 1. HOME ====================
el_save_page('home', [
    el_hero(
        'Marketplace Ecosystem & AI Analytics',
        'Building Enterprise Digital Ecosystems That Scale With Intelligence',
        'Compastian Group menyatukan multi-vendor Marketplace, ERP, CRM, Commerce Engine, Realtime Streaming, dan AI Analytics di atas <strong>19 microservices open-source</strong> dan <strong>6 database gratis</strong>.',
        $hero_img,
        'Explore Our Services',
        '/services/'
    ),
    el_sec([
        el_col(25, [el_w('counter', ['ending_number' => 11, 'title' => 'Independent Repositories', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
        el_col(25, [el_w('counter', ['ending_number' => 19, 'title' => 'Polyglot Microservices', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
        el_col(25, [el_w('counter', ['ending_number' => 6, 'title' => 'Open-Source Databases', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
        el_col(25, [el_w('counter', ['ending_number' => 100, 'suffix' => '%', 'title' => 'License-Free Stack', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
    ], el_bg('#0f172a', 46, 46)),
    el_sec([
        el_col(50, [
            el_w('image', ['image' => $studio_img, 'image_size' => 'full', 'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true]]),
        ]),
        el_col(50, [
            el_w('heading', ['title' => 'WHO WE ARE', 'header_size' => 'h6', 'title_color' => '#38bdf8']),
            el_w('heading', ['title' => 'One Company. One Unified Digital Architecture.', 'header_size' => 'h2', 'title_color' => '#f8fafc']),
            el_w('text-editor', ['editor' => '<p style="color:#94a3b8;font-size:16px;line-height:1.75;">Setiap komponen berjalan di container Docker terisolasi (<strong>1 proses = 1 container</strong>) dengan kontrak OpenAPI/AsyncAPI, jaringan zero-trust, dan observability terpusat (Prometheus, Grafana, Loki).</p><p style="color:#94a3b8;font-size:16px;line-height:1.75;">Seluruh konten website ini tersimpan di <strong>MySQL (<code>wp_cms_db</code>)</strong> dan dibangun menggunakan <strong>Elementor + PRO Elements</strong>.</p>']),
            el_btn('About Compastian Group', '/about/', 'left', true),
        ], ['padding' => ['unit' => 'px', 'top' => '8', 'right' => '16', 'bottom' => '8', 'left' => '32', 'isLinked' => false]]),
    ], el_bg('#0b1120', 80, 72)),
    el_sec([el_col(100, [
        el_w('heading', ['title' => 'Core Capabilities', 'header_size' => 'h2', 'title_color' => '#f8fafc', 'align' => 'center']),
        el_w('text-editor', ['editor' => '<p style="text-align:center;color:#94a3b8;">Empat pilar utama yang menggerakkan seluruh ekosistem Marketplace &amp; AI Analytics.</p>']),
    ])], el_bg('#0f172a', 68, 12)),
    el_sec([
        el_col(25, [el_icon_card('fas fa-store', 'Marketplace & Commerce', 'Next.js storefront, NestJS + MongoDB catalog, serta Spring Boot Order, Inventory & Billing.')]),
        el_col(25, [el_icon_card('fas fa-brain', 'AI Analytics & BI', 'FastAPI + ClickHouse untuk demand forecasting, rekomendasi produk, dan anomaly detection.', '#22d3ee')]),
        el_col(25, [el_icon_card('fas fa-layer-group', 'ERP, HR & CRM Core', 'Laravel 12 di belakang Kong API Gateway & Keycloak OIDC untuk operasional terpadu.')]),
        el_col(25, [el_icon_card('fas fa-bolt', 'Realtime & Reporting', 'Go Gin search/webhooks, Rust Tokio streaming, dan ASP.NET Core 10 PDF/CSV reporting.', '#22d3ee')]),
    ], el_bg('#0f172a', 16, 72)),
    el_sec([el_col(100, [
        el_w('heading', ['title' => 'Enterprise Technology Stack', 'header_size' => 'h2', 'title_color' => '#f8fafc', 'align' => 'center']),
        el_w('text-editor', ['editor' => '<div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;max-width:960px;margin:20px auto 0;">' .
            implode('', array_map(fn($t) => "<span style=\"padding:8px 16px;border-radius:999px;background:#17233d;border:1px solid rgba(148,163,184,0.22);color:#e2e8f0;font-size:14px;font-weight:500;\">$t</span>", [
                'WordPress 7.2', 'Elementor + PRO Elements', 'Rank Math SEO', 'React + TypeScript', 'Next.js 16',
                'Laravel 12', 'NestJS', 'Spring Boot (Java 21)', 'ASP.NET Core 10', 'FastAPI (Python 3.12)',
                'Go Gin', 'Rust Tokio', 'PostgreSQL 16', 'MySQL 8', 'MongoDB 7', 'Redis 7',
                'Elasticsearch 8', 'ClickHouse 24', 'RabbitMQ', 'Kong & Traefik', 'Keycloak OIDC', 'Prometheus & Grafana', 'Loki'
            ])) . '</div>']),
    ])], el_bg('#0b1120', 68, 68)),
    el_sec([el_col(100, [
        el_w('heading', ['title' => 'Frequently Asked Questions', 'header_size' => 'h2', 'title_color' => '#f8fafc', 'align' => 'center']),
        el_w('accordion', [
            'tabs' => [
                ['tab_title' => 'Apakah seluruh teknologi yang digunakan gratis & open-source?', 'tab_content' => '<p>Ya. Seluruh database (PostgreSQL, MySQL, MongoDB, Redis, Elasticsearch, ClickHouse), gateway (Traefik, Kong OSS), broker (RabbitMQ), dan framework menggunakan edisi gratis / open-source.</p>'],
                ['tab_title' => 'Bagaimana keamanan integrasi antar WordPress dan microservice internal?', 'tab_content' => '<p>WordPress tidak pernah mengakses database service lain secara langsung. Form dan event dikirim via HTTPS dengan signature HMAC-SHA256 &amp; replay window ke Go Gin Integration API.</p>'],
                ['tab_title' => 'Apakah semua halaman ini tersimpan di database dan bisa diedit visual?', 'tab_content' => '<p>Ya. Seluruh konten tersimpan di MySQL (<code>wp_cms_db</code>) dalam format native Elementor JSON sehingga dapat diedit drag-and-drop kapan saja.</p>'],
            ],
            'title_color' => '#f8fafc',
            'title_background' => '#111a2e',
            'content_color' => '#cbd5e1',
            'content_background_color' => '#0f172a',
            'border_color' => 'rgba(148,163,184,0.2)',
        ]),
    ])], el_bg('#0f172a', 68, 68)),
    el_cta('Ready to Partner With Compastian Group?', 'Hubungi tim kami untuk kemitraan marketplace, implementasi ERP, maupun kolaborasi engineering lintas stack.', 'Contact & Partnership', '/contact/'),
]);

// ==================== 2. ABOUT US ====================
el_save_page('about', [
    el_hero('About Compastian Group', 'One Organization. Seven Integrated Departments.', 'Kami beroperasi sebagai satu perusahaan teknologi (single-company) yang menyatukan seluruh unit bisnis dan engineering dalam ekosistem digital terpadu.', $studio_img, 'Our Vision & Mission', '/vision-mission/'),
    el_sec([el_col(100, [
        el_w('heading', ['title' => 'Struktur Organisasi Digital', 'header_size' => 'h2', 'title_color' => '#f8fafc', 'align' => 'center']),
    ])], el_bg('#0f172a', 64, 12)),
    el_sec([
        el_col(33, [el_icon_card('fas fa-crown', 'Executive Management', 'Kebijakan strategis, persetujuan, KPI, dan overview operasional real-time.')]),
        el_col(33, [el_icon_card('fas fa-code', 'Technology & Engineering', '19 microservices, CI/CD otomatis, multi-container Docker, dan observability.', '#22d3ee')]),
        el_col(33, [el_icon_card('fas fa-briefcase', 'Business & Operations', 'ERP, CRM, order lifecycle, inventory, dan rekonsiliasi billing.')]),
    ], el_bg('#0f172a', 16, 16)),
    el_sec([
        el_col(33, [el_icon_card('fas fa-bullhorn', 'Marketing & Sales', 'Corporate WordPress, SEO Rank Math, campaign, dan akuisisi partner.', '#22d3ee')]),
        el_col(33, [el_icon_card('fas fa-users', 'Human Resources', 'Rekrutmen terintegrasi, data karyawan, dan pengembangan talenta.')]),
        el_col(33, [el_icon_card('fas fa-shield-alt', 'Security & AI Data', 'Keycloak OIDC, audit log, ClickHouse analytics, dan ML forecasting.', '#22d3ee')]),
    ], el_bg('#0f172a', 12, 72)),
    el_cta('Ingin Bergabung Dengan Tim Kami?', 'Lihat posisi terbuka untuk Backend, Full-Stack, dan AI/Data Engineer.', 'Explore Careers', '/careers/'),
]);

// ==================== 3. VISION & MISSION ====================
el_save_page('vision-mission', [
    el_hero('Vision & Mission', 'Real Working Architecture, Not Just Diagrams', 'Setiap teknologi dalam Compastian Group memiliki tanggung jawab domain, kontrak API/event, dan observability yang terukur.', $hero_img),
    el_sec([
        el_col(50, [el_icon_card('fas fa-eye', 'Our Vision', 'Menjadi ekosistem marketplace dan analitik berbasis AI yang andal, cepat, transparan, dan 100% open-source tanpa ketergantungan lisensi tertutup.')]),
        el_col(50, [el_icon_card('fas fa-bullseye', 'Our Mission', 'Menghadirkan integrasi mulus antara kanal publik WordPress, transaksi marketplace, ERP inti, dan prediksi AI berbasis data real-time di ClickHouse.', '#22d3ee')]),
    ], el_bg('#0b1120', 72, 48)),
    el_sec([el_col(100, [el_w('heading', ['title' => 'Core Engineering Values', 'header_size' => 'h2', 'title_color' => '#f8fafc', 'align' => 'center'])])], el_bg('#0f172a', 60, 12)),
    el_sec([
        el_col(25, [el_icon_card('fas fa-lock', 'Security by Design', 'Zero-trust network, OIDC, HMAC-SHA256, non-root containers.')]),
        el_col(25, [el_icon_card('fas fa-database', 'Data Ownership', 'Database-per-service tanpa cross-service SQL JOIN.', '#22d3ee')]),
        el_col(25, [el_icon_card('fas fa-chart-line', 'Observability', 'Prometheus, Grafana, dan Loki sejak hari pertama.')]),
        el_col(25, [el_icon_card('fas fa-sync-alt', 'Incremental Delivery', 'Implementasi bertahap teruji per fase roadmap.', '#22d3ee')]),
    ], el_bg('#0f172a', 16, 72)),
    el_cta('Pelajari Layanan Kami', 'Lihat bagaimana arsitektur ini diterjemahkan menjadi layanan bisnis nyata.', 'View Services', '/services/'),
]);

// ==================== 4. SERVICES ====================
el_save_page('services', [
    el_hero('Our Services', 'End-to-End Enterprise & Marketplace Engineering', 'Layanan komprehensif dari corporate platform hingga AI analytics dan reporting kepatuhan.', $hero_img, 'Request Consultation', '/contact/'),
    el_sec([
        el_col(33, [el_icon_card('fas fa-id-card', 'ERP & Identity Core', 'Identity, Organization, HR, CRM, dan Administration berbasis Laravel 12 + Keycloak OIDC.')]),
        el_col(33, [el_icon_card('fas fa-shopping-cart', 'Marketplace Commerce', 'Multi-vendor Catalog (NestJS + MongoDB) dan Order/Inventory/Billing (Spring Boot).', '#22d3ee')]),
        el_col(33, [el_icon_card('fas fa-brain', 'AI Analytics & ML', 'Demand forecasting, product recommendation, anomaly detection berbasis FastAPI + ClickHouse.')]),
    ], el_bg('#0b1120', 72, 16)),
    el_sec([
        el_col(33, [el_icon_card('fas fa-search', 'Search & Integration', 'Full-text Elasticsearch search, payment webhook HMAC, dan adapter logistik (Go Gin).', '#22d3ee')]),
        el_col(33, [el_icon_card('fas fa-stream', 'Realtime Event Streaming', 'RabbitMQ consumer throughput tinggi & WebSocket tracking live (Rust Tokio).')]),
        el_col(33, [el_icon_card('fas fa-file-invoice', 'Reporting & Compliance', 'Laporan settlement, pajak, dan dokumen audit PDF/CSV (ASP.NET Core 10 + PostgreSQL).', '#22d3ee')]),
    ], el_bg('#0b1120', 16, 72)),
    el_cta('Butuh Solusi Khusus?', 'Diskusikan kebutuhan arsitektur dan integrasi bersama tim engineering kami.', 'Contact Us', '/contact/'),
]);

// ==================== 5. PRODUCTS ====================
el_save_page('products', [
    el_hero('Product Ecosystem', 'Modular Platforms Built to Connect', 'Seluruh modul produk berkomunikasi melalui Kong API Gateway dan event bus RabbitMQ.', $studio_img, 'Explore Architecture', '/about/'),
    el_sec([
        el_col(33, [el_icon_card('fas fa-shopping-bag', 'Compastian Marketfront', 'Portal pelanggan Next.js 16 dengan pencarian Elasticsearch dan checkout terintegrasi.')]),
        el_col(33, [el_icon_card('fas fa-tachometer-alt', 'Compastian Command', 'Dashboard operasional React + TypeScript dengan monitoring realtime WebSocket.', '#22d3ee')]),
        el_col(33, [el_icon_card('fas fa-robot', 'Compastian Insight AI', 'Mesin prediksi permintaan, rekomendasi produk, dan BI API berbasis ClickHouse.')]),
    ], el_bg('#0b1120', 72, 72)),
    el_cta('Tertarik Mencoba Ekosistem Ini?', 'Ajukan demo atau kemitraan integrasi seller/enterprise sekarang.', 'Request Demo', '/contact/'),
]);

// ==================== 6. CAREERS ====================
el_save_page('careers', [
    el_hero('Careers at Compastian', 'Build Real Polyglot Systems at Scale', 'Kirimkan lamaran Anda — setiap formulir terhubung aman ke Laravel HR Service melalui Go Gin Integration API.', $studio_img),
    el_sec([
        el_col(50, [el_icon_card('fas fa-server', 'Senior Backend Engineer', 'Go Gin, Rust Tokio, Spring Boot (Java 21), RabbitMQ, PostgreSQL &amp; MySQL.')]),
        el_col(50, [el_icon_card('fas fa-laptop-code', 'Full-Stack Engineer', 'Laravel 12, NestJS, React + TypeScript, Next.js 16, dan Kong API Gateway.', '#22d3ee')]),
    ], el_bg('#0f172a', 68, 16)),
    el_sec([
        el_col(50, [el_icon_card('fas fa-chart-pie', 'AI & Data Engineer', 'Python FastAPI, ClickHouse OLAP, demand forecasting, dan recommendation engine.', '#22d3ee')]),
        el_col(50, [el_icon_card('fas fa-shield-alt', 'DevSecOps Engineer', 'Docker multi-container, Traefik, Keycloak OIDC, Prometheus, Grafana &amp; Loki.')]),
    ], el_bg('#0f172a', 16, 68)),
    el_cta('Siap Bergabung?', 'Kirim CV dan tautan portofolio GitHub Anda melalui halaman kontak kami.', 'Apply via Contact', '/contact/'),
]);

// ==================== 7. CONTACT ====================
el_save_page('contact', [
    el_hero('Contact & Partnership', 'Let’s Build Something Impactful Together', 'Hubungi tim Compastian Group untuk kemitraan marketplace, implementasi ERP, maupun kolaborasi teknologi.', $hero_img),
    el_sec([
        el_col(33, [el_icon_card('fas fa-handshake', 'Marketplace Partnership', 'Onboarding seller, integrasi katalog, dan kemitraan ekosistem.')]),
        el_col(33, [el_icon_card('fas fa-building', 'Enterprise Inquiry', 'Implementasi ERP, HR, CRM, dan AI Analytics kustom.', '#22d3ee')]),
        el_col(33, [el_icon_card('fas fa-envelope', 'Direct Email', 'partnership@compastian.local • Response SLA &lt; 24 jam kerja.')]),
    ], el_bg('#0f172a', 64, 24)),
    el_sec([el_col(100, [
        el_w('heading', ['title' => 'Send Us a Message', 'header_size' => 'h2', 'title_color' => '#f8fafc', 'align' => 'center']),
        el_w('text-editor', ['editor' => '<form class="cg-form" style="margin:24px auto 0;" method="post" action="#contact-sent"><label>Nama / Perusahaan</label><input type="text" placeholder="PT Contoh Nusantara" required><label>Email Bisnis</label><input type="email" placeholder="bisnis@perusahaan.com" required><label>Topik</label><select><option>Kemitraan Marketplace</option><option>Implementasi ERP &amp; CRM</option><option>AI Analytics &amp; BI</option><option>Karier / Lainnya</option></select><label>Pesan</label><textarea rows="4" placeholder="Ceritakan kebutuhan atau pertanyaan Anda..."></textarea><p style="margin-top:20px;"><button type="submit" class="cg-btn cg-btn-primary" style="border:none;cursor:pointer;width:100%;">Kirim Pesan</button></p></form>']),
    ])], el_bg('#0b1120', 48, 80)),
]);

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[DONE] Full professional Elementor site built!\n";
