<?php
/**
 * Applies the official Obsidian & Solar Copper (#FF6A1A) brand system and real
 * recolored CG Octagon logo + favicon across the live WordPress site.
 */

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function cg_import_brand(string $rel_path, string $title): array {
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
    $ft = wp_check_filetype(basename($full), null);
    $id = wp_insert_attachment([
        'post_mime_type' => $ft['type'],
        'post_title'     => $title,
        'post_status'    => 'inherit',
    ], $full);
    $meta = wp_generate_attachment_metadata($id, $full);
    wp_update_attachment_metadata($id, $meta);
    return ['id' => $id, 'url' => wp_get_attachment_url($id)];
}

$logo    = cg_import_brand('compastian/logo-cg-dark-bg.png', 'Compastian Group Logo Dark');
$favicon = cg_import_brand('compastian/favicon-512.png', 'Compastian Group Favicon');
$og      = cg_import_brand('compastian/og-default-1200x630.jpg', 'Compastian Group OG Card');

update_option('site_icon', $favicon['id']);

// Swap brand accents (#38bdf8, #0ea5e9, #22d3ee -> Solar Copper #FF6A1A / #FFB020) across ALL Elementor pages & templates
$posts = get_posts([
    'post_type'      => ['page', 'elementor_library'],
    'posts_per_page' => -1,
    'post_status'    => 'any',
]);

$logo_html = '<a href="/" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none;">'
           . '<img src="' . esc_url($logo['url']) . '" alt="Compastian Group" style="height:36px;width:auto;display:block;">'
           . '<span style="font-size:17px;font-weight:800;letter-spacing:0.06em;color:#F8FAFC;">COMPASTIAN <span style="font-weight:400;color:#94A3B8;">GROUP</span></span>'
           . '</a>';

foreach ($posts as $p) {
    $raw = get_post_meta($p->ID, '_elementor_data', true);
    if (!$raw) continue;
    $updated = str_replace(
        ['#38bdf8', '#0ea5e9', '#22d3ee', 'rgba(56,189,248,0.14)', 'rgba(56,189,248,0.16)', '#0b1120', '#0f172a', '#111a2e'],
        ['#FF6A1A', '#FF6A1A', '#FFB020', 'rgba(255,106,26,0.14)', 'rgba(255,106,26,0.16)', '#0B0F17', '#121826', '#161E2E'],
        $raw
    );
    // Replace text diamond logo inside Header & Footer templates with the real CG Octagon logo image
    if ($p->post_type === 'elementor_library' && in_array($p->post_name, ['cg-global-header', 'cg-global-footer'], true)) {
        $data = json_decode($updated, true);
        if (is_array($data)) {
            $data[0]['elements'][0]['elements'][0] = [
                'id'         => substr(md5($p->post_name . 'logo'), 0, 7),
                'elType'     => 'widget',
                'widgetType' => 'text-editor',
                'settings'   => ['editor' => $logo_html],
                'elements'   => [],
            ];
            $updated = wp_json_encode($data);
        }
    }
    update_post_meta($p->ID, '_elementor_data', wp_slash($updated));
    delete_post_meta($p->ID, '_elementor_css');
    echo "[BRANDED] {$p->post_type}/{$p->post_name} (ID {$p->ID})\n";
}

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[OK] Site Icon ID = {$favicon['id']} | Logo URL = {$logo['url']}\n";
