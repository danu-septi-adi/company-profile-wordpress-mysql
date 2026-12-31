<?php
/**
 * Builds a sleek, enterprise-grade Compastian Group Home page using
 * 100% NATIVE Elementor JSON stored in MySQL (`wp_postmeta._elementor_data`),
 * featuring full-bleed HQ Hero image overlay, Corporate Studio split section,
 * animated counters, service pillar icon boxes, and CTA.
 */

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function cg_import_media(string $rel_path, string $title): array {
    $existing = get_posts([
        'post_type'      => 'attachment',
        'title'          => $title,
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
    ]);
    if (!empty($existing)) {
        return ['id' => $existing[0]->ID, 'url' => wp_get_attachment_url($existing[0]->ID)];
    }
    $full = WP_CONTENT_DIR . '/uploads/' . ltrim($rel_path, '/');
    $filetype = wp_check_filetype(basename($full), null);
    $attachment = [
        'post_mime_type' => $filetype['type'],
        'post_title'     => $title,
        'post_content'   => '',
        'post_status'    => 'inherit',
    ];
    $attach_id = wp_insert_attachment($attachment, $full);
    $meta = wp_generate_attachment_metadata($attach_id, $full);
    wp_update_attachment_metadata($attach_id, $meta);
    return ['id' => $attach_id, 'url' => wp_get_attachment_url($attach_id)];
}

function el_id(): string {
    return substr(md5(uniqid((string) mt_rand(), true)), 0, 7);
}
function el_widget(string $widgetType, array $settings): array {
    return ['id' => el_id(), 'elType' => 'widget', 'widgetType' => $widgetType, 'settings' => $settings, 'elements' => []];
}
function el_column(int $size, array $widgets, array $extra = []): array {
    return ['id' => el_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $size], $extra), 'elements' => $widgets];
}
function el_section(array $columns, array $settings = []): array {
    return ['id' => el_id(), 'elType' => 'section', 'settings' => $settings, 'elements' => $columns];
}

$hero_img   = cg_import_media('compastian/hero-hq.jpg', 'Compastian Group Headquarters');
$studio_img = cg_import_media('compastian/corporate-studio.jpg', 'Compastian Engineering Studio');

$home_elementor = [
    // 1. CINEMATIC FULL-WIDTH HERO WITH HQ IMAGE + DARK OVERLAY
    el_section([
        el_column(70, [
            el_widget('heading', [
                'title' => 'MARKETPLACE ECOSYSTEM & AI ANALYTICS',
                'header_size' => 'h6',
                'title_color' => '#38bdf8',
                'typography_typography' => 'custom',
                'typography_letter_spacing' => ['unit' => 'px', 'size' => 2],
            ]),
            el_widget('heading', [
                'title' => 'Building Enterprise Digital Ecosystems That Scale With Intelligence',
                'header_size' => 'h1',
                'title_color' => '#f8fafc',
                'typography_typography' => 'custom',
                'typography_font_size' => ['unit' => 'px', 'size' => 48],
                'typography_font_weight' => '800',
                'typography_line_height' => ['unit' => 'em', 'size' => 1.15],
            ]),
            el_widget('text-editor', [
                'editor' => '<p style="color:#cbd5e1;font-size:18px;line-height:1.7;max-width:600px;">Compastian Group unites multi-vendor Marketplace, ERP, CRM, Commerce Engine, Realtime Streaming, and AI Analytics across <strong>19 open-source microservices</strong> and <strong>6 polyglot databases</strong>.</p>',
            ]),
            el_widget('button', [
                'text' => 'Explore Our Services',
                'link' => ['url' => '/services/'],
                'size' => 'lg',
                'background_color' => '#0ea5e9',
                'button_text_color' => '#0b1120',
                'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true],
            ]),
        ]),
        el_column(30, []),
    ], [
        'layout' => 'boxed',
        'background_background' => 'classic',
        'background_image' => $hero_img,
        'background_position' => 'center center',
        'background_size' => 'cover',
        'background_overlay_background' => 'gradient',
        'background_overlay_color' => 'rgba(11,17,32,0.88)',
        'background_overlay_color_b' => 'rgba(11,17,32,0.38)',
        'background_overlay_gradient_angle' => ['unit' => 'deg', 'size' => 110],
        'padding' => ['unit' => 'px', 'top' => '130', 'right' => '24', 'bottom' => '130', 'left' => '24', 'isLinked' => false],
    ]),

    // 2. KPI / STATS STRIP
    el_section([
        el_column(25, [el_widget('counter', ['ending_number' => 11, 'title' => 'Independent Repositories', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
        el_column(25, [el_widget('counter', ['ending_number' => 19, 'title' => 'Polyglot Microservices', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
        el_column(25, [el_widget('counter', ['ending_number' => 6, 'title' => 'Open-Source Databases', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
        el_column(25, [el_widget('counter', ['ending_number' => 100, 'suffix' => '%', 'title' => 'License-Free Stack', 'number_color' => '#38bdf8', 'title_color' => '#cbd5e1'])]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#0f172a',
        'border_border' => 'solid',
        'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '0', 'bottom' => '1', 'left' => '0', 'isLinked' => false],
        'border_color' => 'rgba(148,163,184,0.18)',
        'padding' => ['unit' => 'px', 'top' => '48', 'right' => '24', 'bottom' => '48', 'left' => '24', 'isLinked' => false],
    ]),

    // 3. SPLIT CORPORATE OVERVIEW WITH STUDIO PHOTO
    el_section([
        el_column(50, [
            el_widget('image', [
                'image' => $studio_img,
                'image_size' => 'full',
                'image_border_radius' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true],
            ]),
        ]),
        el_column(50, [
            el_widget('heading', [
                'title' => 'WHO WE ARE',
                'header_size' => 'h6',
                'title_color' => '#38bdf8',
            ]),
            el_widget('heading', [
                'title' => 'One Company. One Unified Digital Architecture.',
                'header_size' => 'h2',
                'title_color' => '#f8fafc',
            ]),
            el_widget('text-editor', [
                'editor' => '<p style="color:#94a3b8;font-size:16px;line-height:1.75;">Setiap komponen dalam Compastian Group berjalan di container Docker terisolasi dengan batas domain, kontrak OpenAPI/AsyncAPI, segmentasi jaringan zero-trust, dan observability terpusat (Prometheus, Grafana, Loki).</p><p style="color:#94a3b8;font-size:16px;line-height:1.75;">Semua konten halaman ini tersimpan di <strong>MySQL (<code>wp_cms_db</code>)</strong> di dalam Docker dan 100% bisa diedit secara visual melalui <strong>Elementor</strong>.</p>',
            ]),
            el_widget('button', [
                'text' => 'About Compastian Group',
                'link' => ['url' => '/about/'],
                'background_color' => 'transparent',
                'button_text_color' => '#38bdf8',
                'border_border' => 'solid',
                'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
                'border_color' => '#38bdf8',
                'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true],
            ]),
        ], ['padding' => ['unit' => 'px', 'top' => '10', 'right' => '24', 'bottom' => '10', 'left' => '36', 'isLinked' => false]]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#0b1120',
        'padding' => ['unit' => 'px', 'top' => '80', 'right' => '24', 'bottom' => '64', 'left' => '24', 'isLinked' => false],
    ]),

    // 4. CORE CAPABILITIES (4 COLUMNS)
    el_section([
        el_column(100, [
            el_widget('heading', [
                'title' => 'Core Capabilities',
                'header_size' => 'h2',
                'title_color' => '#f8fafc',
                'align' => 'center',
            ]),
        ]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#0f172a',
        'padding' => ['unit' => 'px', 'top' => '64', 'right' => '24', 'bottom' => '16', 'left' => '24', 'isLinked' => false],
    ]),
    el_section([
        el_column(25, [el_widget('icon-box', [
            'title_text' => 'Marketplace & Commerce',
            'description_text' => 'Next.js storefront, NestJS + MongoDB catalog, dan Spring Boot Order/Inventory/Billing.',
            'primary_color' => '#38bdf8', 'title_color' => '#f8fafc', 'description_color' => '#94a3b8',
        ])]),
        el_column(25, [el_widget('icon-box', [
            'title_text' => 'AI Analytics & BI',
            'description_text' => 'FastAPI + ClickHouse untuk demand forecasting, rekomendasi produk, dan anomaly detection.',
            'primary_color' => '#22d3ee', 'title_color' => '#f8fafc', 'description_color' => '#94a3b8',
        ])]),
        el_column(25, [el_widget('icon-box', [
            'title_text' => 'ERP, HR & CRM Core',
            'description_text' => 'Laravel 12 di belakang Kong API Gateway & Keycloak OIDC untuk operasional terpadu.',
            'primary_color' => '#38bdf8', 'title_color' => '#f8fafc', 'description_color' => '#94a3b8',
        ])]),
        el_column(25, [el_widget('icon-box', [
            'title_text' => 'Realtime & Reporting',
            'description_text' => 'Go Gin search/webhooks, Rust Tokio streaming, dan ASP.NET Core 10 PDF/CSV reporting.',
            'primary_color' => '#22d3ee', 'title_color' => '#f8fafc', 'description_color' => '#94a3b8',
        ])]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#0f172a',
        'padding' => ['unit' => 'px', 'top' => '16', 'right' => '24', 'bottom' => '72', 'left' => '24', 'isLinked' => false],
    ]),

    // 5. FINAL CTA
    el_section([
        el_column(100, [
            el_widget('heading', [
                'title' => 'Ready to Partner With Compastian Group?',
                'header_size' => 'h2',
                'title_color' => '#f8fafc',
                'align' => 'center',
            ]),
            el_widget('text-editor', [
                'editor' => '<p style="text-align:center;color:#94a3b8;font-size:16px;">Hubungi tim kami untuk kemitraan marketplace, implementasi ERP, maupun kolaborasi engineering.</p>',
            ]),
            el_widget('button', [
                'text' => 'Contact & Partnership',
                'link' => ['url' => '/contact/'],
                'size' => 'lg',
                'align' => 'center',
                'background_color' => '#0ea5e9',
                'button_text_color' => '#0b1120',
                'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true],
            ]),
        ]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#0b1120',
        'padding' => ['unit' => 'px', 'top' => '72', 'right' => '24', 'bottom' => '80', 'left' => '24', 'isLinked' => false],
    ]),
];

$home_page = get_page_by_path('home');
if (!$home_page) { fwrite(STDERR, "Home page not found\n"); exit(1); }

$home_id = $home_page->ID;
update_post_meta($home_id, '_elementor_edit_mode', 'builder');
update_post_meta($home_id, '_elementor_template_type', 'wp-page');
update_post_meta($home_id, '_elementor_version', '4.4.6');
update_post_meta($home_id, '_elementor_data', wp_slash(wp_json_encode($home_elementor)));
update_post_meta($home_id, '_wp_page_template', 'elementor_header_footer');
delete_post_meta($home_id, '_elementor_css');

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "[OK] Hero image ID {$hero_img['id']} -> {$hero_img['url']}\n";
echo "[OK] Studio image ID {$studio_img['id']} -> {$studio_img['url']}\n";
echo "[OK] Home (ID $home_id) updated with full Elementor layout & images!\n";
