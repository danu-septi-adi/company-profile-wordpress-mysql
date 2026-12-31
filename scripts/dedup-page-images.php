<?php
/**
 * Ensures NO single WordPress page uses the same WebP image twice.
 * Rotates through the 4 unique corporate WebP images cleanly and checks every page.
 */

$get_webp = function (string $title, string $file): array {
    $p = get_posts(['post_type' => 'attachment', 'title' => $title, 'post_status' => 'inherit', 'posts_per_page' => 1]);
    if (!empty($p)) return ['id' => $p[0]->ID, 'url' => wp_get_attachment_url($p[0]->ID)];
    return ['id' => '', 'url' => content_url('/uploads/compastian/' . $file)];
};

$pool = [
    $get_webp('Compastian HQ WebP', 'hero-hq.webp'),
    $get_webp('Compastian Studio WebP', 'corporate-studio.webp'),
    $get_webp('Compastian Cloud Microservices WebP', 'cloud-microservices.webp'),
    $get_webp('Compastian Marketplace Commerce WebP', 'marketplace-commerce.webp'),
];

$pages = get_posts(['post_type' => 'page', 'posts_per_page' => -1, 'post_status' => 'publish']);
foreach ($pages as $p) {
    $raw = get_post_meta($p->ID, '_elementor_data', true);
    if (!$raw) continue;
    $data = json_decode($raw, true);
    if (!is_array($data)) continue;

    $used = [];
    $changed = 0;

    $pick_unique = function () use ($pool, &$used) {
        foreach ($pool as $cand) {
            if (!in_array($cand['url'], $used, true)) {
                $used[] = $cand['url'];
                return $cand;
            }
        }
        return null;
    };

    $walk = function (&$elements) use (&$walk, &$used, &$changed, $pick_unique) {
        foreach ($elements as &$el) {
            // Section background image
            if (!empty($el['settings']['background_image']['url'])) {
                $u = $el['settings']['background_image']['url'];
                if (in_array($u, $used, true)) {
                    $alt = $pick_unique();
                    if ($alt) {
                        $el['settings']['background_image'] = $alt;
                    } else {
                        // All 4 unique images already used on this page: switch to clean obsidian gradient
                        unset($el['settings']['background_image']);
                        $el['settings']['background_color'] = '#121826';
                    }
                    $changed++;
                } else {
                    $used[] = $u;
                }
            }
            // Image widget
            if (($el['widgetType'] ?? '') === 'image' && !empty($el['settings']['image']['url'])) {
                $u = $el['settings']['image']['url'];
                if (in_array($u, $used, true)) {
                    $alt = $pick_unique();
                    if ($alt) {
                        $el['settings']['image'] = $alt;
                        $changed++;
                    }
                } else {
                    $used[] = $u;
                }
            }
            if (!empty($el['elements']) && is_array($el['elements'])) {
                $walk($el['elements']);
            }
        }
    };
    $walk($data);

    if ($changed > 0) {
        update_post_meta($p->ID, '_elementor_data', wp_slash(wp_json_encode($data)));
        delete_post_meta($p->ID, '_elementor_css');
        echo "[FIXED $changed DUP(S)] {$p->post_name} -> " . count($used) . " unique images\n";
    } else {
        echo "[OK UNIQUE] {$p->post_name} -> " . count($used) . " unique images\n";
    }
}

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
