<?php
/**
 * Compastian Group — Reusable Elementor Theme Builder Templates
 * Creates editable Header, Footer, and Sidebar templates in `elementor_library` (MySQL)
 * with PRO Elements Theme Builder display conditions (`include/general`).
 */

function tpl_id(): string { return substr(md5(uniqid((string) mt_rand(), true)), 0, 7); }
function tpl_w(string $type, array $settings): array {
    return ['id' => tpl_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => []];
}
function tpl_col(int $size, array $widgets, array $extra = []): array {
    return ['id' => tpl_id(), 'elType' => 'column', 'settings' => array_merge(['_column_size' => $size], $extra), 'elements' => $widgets];
}
function tpl_sec(array $cols, array $settings = []): array {
    return ['id' => tpl_id(), 'elType' => 'section', 'settings' => $settings, 'elements' => $cols];
}

function tpl_upsert(string $slug, string $title, string $type, array $sections, array $conditions = []): int {
    $existing = get_posts([
        'post_type'      => 'elementor_library',
        'name'           => $slug,
        'post_status'    => 'any',
        'posts_per_page' => 1,
    ]);
    $data = [
        'post_type'   => 'elementor_library',
        'post_name'   => $slug,
        'post_title'  => $title,
        'post_status' => 'publish',
    ];
    if (!empty($existing)) {
        $data['ID'] = $existing[0]->ID;
        $id = (int) wp_update_post($data);
    } else {
        $id = (int) wp_insert_post($data);
    }

    wp_set_object_terms($id, $type, 'elementor_library_type');
    update_post_meta($id, '_elementor_edit_mode', 'builder');
    update_post_meta($id, '_elementor_template_type', $type);
    update_post_meta($id, '_elementor_version', '4.4.6');
    update_post_meta($id, '_elementor_data', wp_slash(wp_json_encode($sections)));
    if (!empty($conditions)) {
        update_post_meta($id, '_elementor_conditions', $conditions);
    }
    delete_post_meta($id, '_elementor_css');
    echo "[TEMPLATE OK] $title ($type) -> ID $id\n";
    return $id;
}

// ==================== 1. GLOBAL HEADER TEMPLATE ====================
$header_sections = [
    tpl_sec([
        tpl_col(25, [
            tpl_w('heading', [
                'title' => '<span style="color:#38bdf8;">◆</span> COMPASTIAN <span style="font-weight:400;color:#94a3b8;">GROUP</span>',
                'header_size' => 'span',
                'link' => ['url' => '/'],
                'title_color' => '#f8fafc',
                'typography_typography' => 'custom',
                'typography_font_size' => ['unit' => 'px', 'size' => 18],
                'typography_font_weight' => '800',
                'typography_letter_spacing' => ['unit' => 'px', 'size' => 1.2],
            ]),
        ], ['vertical_align' => 'middle']),
        tpl_col(55, [
            tpl_w('text-editor', [
                'editor' => '<nav class="cg-nav-inline">
                  <a href="/">Home</a>
                  <a href="/about/">About</a>
                  <a href="/vision-mission/">Vision</a>
                  <a href="/services/">Services</a>
                  <a href="/products/">Products</a>
                  <a href="/news/">News</a>
                  <a href="/careers/">Careers</a>
                </nav>',
            ]),
        ], ['vertical_align' => 'middle']),
        tpl_col(20, [
            tpl_w('button', [
                'text' => 'Contact Us',
                'link' => ['url' => '/contact/'],
                'align' => 'right',
                'size' => 'sm',
                'background_color' => '#0ea5e9',
                'button_text_color' => '#0b1120',
                'border_radius' => ['unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true],
            ]),
        ], ['vertical_align' => 'middle']),
    ], [
        'background_background' => 'classic',
        'background_color' => 'rgba(11,17,32,0.92)',
        'border_border' => 'solid',
        'border_width' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '1', 'left' => '0', 'isLinked' => false],
        'border_color' => 'rgba(148,163,184,0.16)',
        'padding' => ['unit' => 'px', 'top' => '16', 'right' => '28', 'bottom' => '16', 'left' => '28', 'isLinked' => false],
        'css_classes' => 'cg-sticky-header',
    ]),
];
$header_id = tpl_upsert('cg-global-header', 'CG Global Header', 'header', $header_sections, ['include/general']);

// ==================== 2. GLOBAL FOOTER TEMPLATE ====================
$footer_sections = [
    tpl_sec([
        tpl_col(35, [
            tpl_w('heading', [
                'title' => '<span style="color:#38bdf8;">◆</span> COMPASTIAN <span style="font-weight:400;color:#94a3b8;">GROUP</span>',
                'header_size' => 'h4',
                'title_color' => '#f8fafc',
            ]),
            tpl_w('text-editor', [
                'editor' => '<p style="color:#94a3b8;font-size:14px;line-height:1.7;max-width:300px;">Unified Digital Enterprise Ecosystem — Marketplace, ERP, CRM, Realtime Streaming, dan AI Analytics berbasis 19 microservices open-source &amp; 6 database gratis.</p>
                <div class="cg-social-row">
                  <a href="#" aria-label="GitHub">GH</a>
                  <a href="#" aria-label="LinkedIn">in</a>
                  <a href="#" aria-label="X">X</a>
                  <a href="/contact/" aria-label="Email">@</a>
                </div>',
            ]),
        ]),
        tpl_col(20, [
            tpl_w('heading', ['title' => 'Company', 'header_size' => 'h5', 'title_color' => '#f8fafc']),
            tpl_w('text-editor', ['editor' => '<ul class="cg-footer-links">
              <li><a href="/">Home</a></li>
              <li><a href="/about/">About Us</a></li>
              <li><a href="/vision-mission/">Vision &amp; Mission</a></li>
              <li><a href="/careers/">Careers</a></li>
              <li><a href="/news/">News &amp; Insights</a></li>
            </ul>']),
        ]),
        tpl_col(22, [
            tpl_w('heading', ['title' => 'Ecosystem', 'header_size' => 'h5', 'title_color' => '#f8fafc']),
            tpl_w('text-editor', ['editor' => '<ul class="cg-footer-links">
              <li><a href="/services/">Services</a></li>
              <li><a href="/products/">Products</a></li>
              <li><a href="/products/">Marketfront (Next.js)</a></li>
              <li><a href="/products/">Command (React)</a></li>
              <li><a href="/products/">Insight AI (FastAPI)</a></li>
            </ul>']),
        ]),
        tpl_col(23, [
            tpl_w('heading', ['title' => 'Contact', 'header_size' => 'h5', 'title_color' => '#f8fafc']),
            tpl_w('text-editor', ['editor' => '<p style="color:#94a3b8;font-size:14px;line-height:1.8;">partnership@compastian.local<br>Jakarta, Indonesia<br><span style="color:#38bdf8;">SLA Response &lt; 24 Jam</span></p>']),
            tpl_w('button', [
                'text' => 'Start Partnership',
                'link' => ['url' => '/contact/'],
                'size' => 'sm',
                'background_color' => 'transparent',
                'button_text_color' => '#38bdf8',
                'border_border' => 'solid',
                'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
                'border_color' => '#38bdf8',
                'border_radius' => ['unit' => 'px', 'top' => '8', 'right' => '8', 'bottom' => '8', 'left' => '8', 'isLinked' => true],
            ]),
        ]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#070c17',
        'border_border' => 'solid',
        'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
        'border_color' => 'rgba(148,163,184,0.16)',
        'padding' => ['unit' => 'px', 'top' => '64', 'right' => '28', 'bottom' => '40', 'left' => '28', 'isLinked' => false],
    ]),
    tpl_sec([
        tpl_col(60, [
            tpl_w('text-editor', ['editor' => '<p style="color:#64748b;font-size:13px;margin:0;">© ' . date('Y') . ' Compastian Group. All rights reserved. Built with WordPress + Elementor + PRO Elements.</p>']),
        ]),
        tpl_col(40, [
            tpl_w('text-editor', ['editor' => '<p style="color:#64748b;font-size:13px;margin:0;text-align:right;"><a style="color:#64748b;" href="/about/">Privacy</a> &nbsp;•&nbsp; <a style="color:#64748b;" href="/about/">Security</a> &nbsp;•&nbsp; <a style="color:#64748b;" href="/wp-json/compastian/v1/health">API Status</a></p>']),
        ]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#050811',
        'border_border' => 'solid',
        'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
        'border_color' => 'rgba(148,163,184,0.10)',
        'padding' => ['unit' => 'px', 'top' => '18', 'right' => '28', 'bottom' => '18', 'left' => '28', 'isLinked' => false],
    ]),
];
$footer_id = tpl_upsert('cg-global-footer', 'CG Global Footer', 'footer', $footer_sections, ['include/general']);

// ==================== 3. REUSABLE SIDEBAR TEMPLATE ====================
$sidebar_sections = [
    tpl_sec([
        tpl_col(100, [
            tpl_w('heading', ['title' => 'Quick Navigation', 'header_size' => 'h5', 'title_color' => '#f8fafc']),
            tpl_w('text-editor', ['editor' => '<ul class="cg-footer-links">
              <li><a href="/services/">Services</a></li>
              <li><a href="/products/">Products</a></li>
              <li><a href="/careers/">Open Careers</a></li>
              <li><a href="/contact/">Contact &amp; Partnership</a></li>
            </ul>']),
            tpl_w('divider', ['color' => 'rgba(148,163,184,0.18)']),
            tpl_w('heading', ['title' => 'Need a Demo?', 'header_size' => 'h5', 'title_color' => '#38bdf8']),
            tpl_w('text-editor', ['editor' => '<p style="color:#94a3b8;font-size:13px;">Diskusikan arsitektur Marketplace &amp; AI Analytics bersama tim kami.</p>']),
            tpl_w('button', [
                'text' => 'Book Call',
                'link' => ['url' => '/contact/'],
                'size' => 'sm',
                'background_color' => '#0ea5e9',
                'button_text_color' => '#0b1120',
                'border_radius' => ['unit' => 'px', 'top' => '8', 'right' => '8', 'bottom' => '8', 'left' => '8', 'isLinked' => true],
            ]),
        ]),
    ], [
        'background_background' => 'classic',
        'background_color' => '#111a2e',
        'border_border' => 'solid',
        'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
        'border_color' => 'rgba(148,163,184,0.18)',
        'border_radius' => ['unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true],
        'padding' => ['unit' => 'px', 'top' => '24', 'right' => '22', 'bottom' => '24', 'left' => '22', 'isLinked' => false],
    ]),
];
$sidebar_id = tpl_upsert('cg-reusable-sidebar', 'CG Reusable Sidebar', 'section', $sidebar_sections);

// Persist template IDs so theme/MU-plugin always renders the latest MySQL templates
update_option('cg_header_template_id', $header_id);
update_option('cg_footer_template_id', $footer_id);
update_option('cg_sidebar_template_id', $sidebar_id);

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "[SAVED OPTIONS] header=$header_id footer=$footer_id sidebar=$sidebar_id\n";
