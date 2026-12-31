<?php
/**
 * Plugin Name: Compastian Catalog & Go Gin Bridge
 * Description: Connects WordPress to Go Gin Search API (:8503), NestJS Catalog (:8201), and Go Gin Integration (:8501) with [compastian_catalog_search] shortcode and WP Admin settings/sync panel.
 * Version: 1.0.0
 * Author: Compastian Group
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CG_CAT_OPT_SEARCH', 'cg_go_search_api_url');
define('CG_CAT_OPT_CATALOG', 'cg_nestjs_catalog_api_url');
define('CG_CAT_OPT_INTEGRATION', 'cg_go_integration_api_url');

function cg_get_search_api_url(): string {
    return rtrim(get_option(CG_CAT_OPT_SEARCH, getenv('CG_SEARCH_API_URL') ?: 'http://host.docker.internal:8503'), '/');
}

function cg_get_catalog_api_url(): string {
    return rtrim(get_option(CG_CAT_OPT_CATALOG, getenv('CG_CATALOG_API_URL') ?: 'http://host.docker.internal:8201'), '/');
}

function cg_get_integration_api_url(): string {
    return rtrim(get_option(CG_CAT_OPT_INTEGRATION, getenv('CG_INTEGRATION_API_URL') ?: 'http://host.docker.internal:8501'), '/');
}

/**
 * Fetch live catalog results from Go Gin Search API (:8503) with 60s transient cache
 * and graceful fallback to NestJS Catalog (:8201).
 */
function cg_fetch_catalog_items(string $query = '', string $category = '', int $size = 12): array {
    $cache_key = 'cg_cat_' . md5($query . '|' . $category . '|' . $size);
    $cached = get_transient($cache_key);
    if (is_array($cached)) {
        return $cached;
    }

    $params = ['size' => $size];
    if ($query !== '')    $params['q'] = $query;
    if ($category !== '') $params['category'] = $category;

    $search_url = add_query_arg($params, cg_get_search_api_url() . '/api/v1/search');
    $res = wp_remote_get($search_url, ['timeout' => 3]);
    if (!is_wp_error($res) && wp_remote_retrieve_response_code($res) === 200) {
        $json = json_decode(wp_remote_retrieve_body($res), true);
        if (!empty($json['hits']) && is_array($json['hits'])) {
            $items = array_map(fn($h) => $h['_source'] ?? [], $json['hits']);
            $out = [
                'source' => 'go-gin-search',
                'engine' => $json['engine'] ?? 'go-gin',
                'total'  => (int) ($json['total'] ?? count($items)),
                'items'  => array_values(array_filter($items)),
            ];
            set_transient($cache_key, $out, 60);
            return $out;
        }
    }

    // Fallback directly to NestJS Catalog (:8201)
    $nest_url = cg_get_catalog_api_url() . '/api/v1/products';
    $res2 = wp_remote_get($nest_url, ['timeout' => 3]);
    if (!is_wp_error($res2) && wp_remote_retrieve_response_code($res2) === 200) {
        $json2 = json_decode(wp_remote_retrieve_body($res2), true);
        if (!empty($json2['data']) && is_array($json2['data'])) {
            $out = [
                'source' => 'nestjs-catalog',
                'engine' => $json2['storage'] ?? 'live',
                'total'  => count($json2['data']),
                'items'  => array_slice($json2['data'], 0, $size),
            ];
            set_transient($cache_key, $out, 60);
            return $out;
        }
    }

    return ['source' => 'offline', 'engine' => 'none', 'total' => 0, 'items' => []];
}

/**
 * Shortcode: [compastian_catalog_search count="12"]
 * Renders live searchable catalog cards powered by Go Gin Search API (:8503).
 */
add_shortcode('compastian_catalog_search', function ($atts) {
    $atts = shortcode_atts(['count' => 12, 'category' => ''], $atts);
    $q    = isset($_GET['cg_q']) ? sanitize_text_field(wp_unslash($_GET['cg_q'])) : '';
    $cat  = isset($_GET['cg_cat']) ? sanitize_text_field(wp_unslash($_GET['cg_cat'])) : sanitize_text_field($atts['category']);

    $data = cg_fetch_catalog_items($q, $cat, max(1, min(30, (int) $atts['count'])));
    $market_url = 'http://localhost:3000/';

    ob_start();
    ?>
    <div class="cg-live-catalog">
        <form method="get" class="cg-live-catalog-bar" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
            <input
                type="search"
                name="cg_q"
                value="<?php echo esc_attr($q); ?>"
                placeholder="Cari produk atau jasa (mis. website, android, bot)..."
                style="flex:1;min-width:220px;padding:11px 16px;border-radius:12px;border:1px solid rgba(255,255,255,0.16);background:rgba(255,255,255,0.05);color:#f3f4f6;"
            />
            <button type="submit" style="padding:11px 20px;border-radius:12px;border:1px solid rgba(255,196,130,0.44);background:linear-gradient(180deg,#ff7a2f,#e8590c);color:#fff;font-weight:600;cursor:pointer;">
                Cari
            </button>
            <span style="align-self:center;font-family:'JetBrains Mono',monospace;font-size:11px;color:#ffb020;">
                Source: <?php echo esc_html($data['source']); ?> (<?php echo (int) $data['total']; ?>)
            </span>
        </form>

        <?php if (empty($data['items'])): ?>
            <p style="color:#9ca3af;">Tidak ada item ditemukan atau API Go Gin / NestJS sedang offline.</p>
        <?php else: ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px;">
                <?php foreach ($data['items'] as $item):
                    $is_free = !empty($item['isFree']) || empty($item['price']);
                    $price_label = $is_free ? 'GRATIS' : 'Mulai Rp ' . number_format((float) $item['price'], 0, ',', '.');
                    $ext = !empty($item['externalUrl']) ? $item['externalUrl'] : $market_url;
                ?>
                    <article style="padding:20px;border-radius:18px;background:rgba(255,255,255,0.045);border:1px solid rgba(255,255,255,0.12);display:flex;flex-direction:column;gap:8px;">
                        <div style="display:flex;justify-content:space-between;font-size:11px;color:#9ca3af;font-family:'JetBrains Mono',monospace;">
                            <span><?php echo esc_html($item['category'] ?? ''); ?></span>
                            <span style="color:#ffb020;">★ <?php echo number_format((float) ($item['rating'] ?? 5), 1); ?></span>
                        </div>
                        <h3 style="margin:0;font-size:16px;color:#f8fafc;"><?php echo esc_html($item['name'] ?? ''); ?></h3>
                        <p style="margin:0;font-size:13px;line-height:1.5;color:#9ca3af;flex:1;"><?php echo esc_html($item['summary'] ?? ''); ?></p>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;padding-top:10px;border-top:1px solid rgba(255,255,255,0.08);">
                            <strong style="color:#ffb020;font-size:14px;"><?php echo esc_html($price_label); ?></strong>
                            <a href="<?php echo esc_url($ext); ?>" target="_blank" rel="noopener" style="font-size:12px;color:#fff;padding:6px 12px;border-radius:999px;background:#ff6a1a;text-decoration:none;">
                                <?php echo $is_free ? 'Lihat' : 'Cek Harga'; ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
});

/**
 * WP Admin Settings Page: Settings -> Compastian Catalog
 */
add_action('admin_menu', function () {
    add_options_page(
        'Compastian Catalog (Go Gin Bridge)',
        'Compastian Catalog',
        'manage_options',
        'compastian-catalog-bridge',
        'cg_render_catalog_admin_page'
    );
});

add_action('admin_init', function () {
    register_setting('cg_catalog_group', CG_CAT_OPT_SEARCH, ['sanitize_callback' => 'esc_url_raw']);
    register_setting('cg_catalog_group', CG_CAT_OPT_CATALOG, ['sanitize_callback' => 'esc_url_raw']);
    register_setting('cg_catalog_group', CG_CAT_OPT_INTEGRATION, ['sanitize_callback' => 'esc_url_raw']);
});

function cg_render_catalog_admin_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }

    $notice = '';
    if (isset($_POST['cg_reindex_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cg_reindex_nonce'])), 'cg_reindex_action')) {
        $resp = wp_remote_post(cg_get_search_api_url() . '/api/v1/search/reindex', ['timeout' => 5]);
        if (is_wp_error($resp)) {
            $notice = '<div class="notice notice-error"><p>Reindex gagal: ' . esc_html($resp->get_error_message()) . '</p></div>';
        } else {
            $body = wp_remote_retrieve_body($resp);
            $notice = '<div class="notice notice-success"><p>Reindex Go Gin selesai: <code>' . esc_html($body) . '</code></p></div>';
        }
        // Clear transient cache
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_cg_cat_%' OR option_name LIKE '_transient_timeout_cg_cat_%'");
    }
    ?>
    <div class="wrap">
        <h1>Compastian Catalog &amp; Go Gin Bridge</h1>
        <?php echo $notice; ?>
        <p>Gunakan shortcode <code>[compastian_catalog_search]</code> di halaman mana pun (mis. Products) untuk menampilkan katalog &amp; pencarian live dari <strong>Go Gin Search API (:8503)</strong>.</p>
        <form method="post" action="options.php">
            <?php settings_fields('cg_catalog_group'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cg_search">Go Gin Search API URL</label></th>
                    <td><input id="cg_search" name="<?php echo esc_attr(CG_CAT_OPT_SEARCH); ?>" type="url" class="regular-text" value="<?php echo esc_attr(cg_get_search_api_url()); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cg_cat">NestJS Catalog API URL</label></th>
                    <td><input id="cg_cat" name="<?php echo esc_attr(CG_CAT_OPT_CATALOG); ?>" type="url" class="regular-text" value="<?php echo esc_attr(cg_get_catalog_api_url()); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cg_int">Go Gin Integration API URL</label></th>
                    <td><input id="cg_int" name="<?php echo esc_attr(CG_CAT_OPT_INTEGRATION); ?>" type="url" class="regular-text" value="<?php echo esc_attr(cg_get_integration_api_url()); ?>" /></td>
                </tr>
            </table>
            <?php submit_button('Simpan Pengaturan'); ?>
        </form>

        <hr />
        <h2>Sinkronisasi &amp; Uji Koneksi</h2>
        <form method="post">
            <?php wp_nonce_field('cg_reindex_action', 'cg_reindex_nonce'); ?>
            <?php submit_button('Reindex Go Gin Search & Bersihkan Cache', 'secondary'); ?>
        </form>
    </div>
    <?php
}
