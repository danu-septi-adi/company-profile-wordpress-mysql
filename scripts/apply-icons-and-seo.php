<?php
/**
 * Upgrades Home Elementor icon-box widgets with real Font Awesome 5 icons
 * and configures complete Rank Math SEO meta on all 8 corporate pages.
 */

$home_page = get_page_by_path('home');
if (!$home_page) { fwrite(STDERR, "Home page not found\n"); exit(1); }
$home_id = $home_page->ID;

$raw = get_post_meta($home_id, '_elementor_data', true);
$data = json_decode($raw, true);

$icon_map = [
    'Marketplace & Commerce' => ['value' => 'fas fa-store',       'library' => 'fa-solid'],
    'AI Analytics & BI'      => ['value' => 'fas fa-brain',       'library' => 'fa-solid'],
    'ERP, HR & CRM Core'     => ['value' => 'fas fa-layer-group', 'library' => 'fa-solid'],
    'Realtime & Reporting'   => ['value' => 'fas fa-bolt',        'library' => 'fa-solid'],
];

$updated_icons = 0;
$walk = function (&$elements) use (&$walk, $icon_map, &$updated_icons) {
    foreach ($elements as &$el) {
        if (($el['widgetType'] ?? '') === 'icon-box') {
            $title = $el['settings']['title_text'] ?? '';
            if (isset($icon_map[$title])) {
                $el['settings']['selected_icon'] = $icon_map[$title];
                $el['settings']['view'] = 'stacked';
                $el['settings']['shape'] = 'rounded';
                $el['settings']['primary_color'] = 'rgba(56,189,248,0.16)';
                $el['settings']['secondary_color'] = '#38bdf8';
                $updated_icons++;
            }
        }
        if (!empty($el['elements']) && is_array($el['elements'])) {
            $walk($el['elements']);
        }
    }
};
$walk($data);

update_post_meta($home_id, '_elementor_data', wp_slash(wp_json_encode($data)));
update_option('elementor_load_fa4_shim', 'yes');

// Complete Rank Math SEO metadata per page
$seo_pages = [
    'home' => [
        'title'   => 'Compastian Group | Marketplace Ecosystem & AI Analytics',
        'desc'    => 'Compastian Group adalah ekosistem Marketplace multi-modul & AI Analytics berbasis 19 microservices open-source dan 6 database gratis.',
        'keyword' => 'compastian group, marketplace ecosystem, ai analytics',
    ],
    'about' => [
        'title'   => 'About Us | Compastian Group',
        'desc'    => 'Profil perusahaan Compastian Group — satu organisasi teknologi dengan arsitektur microservices polyglot dan keamanan zero-trust.',
        'keyword' => 'about compastian group',
    ],
    'vision-mission' => [
        'title'   => 'Vision & Mission | Compastian Group',
        'desc'    => 'Visi, misi, dan nilai inti Compastian Group dalam membangun ekosistem digital enterprise yang andal dan open-source.',
        'keyword' => 'compastian group vision mission',
    ],
    'services' => [
        'title'   => 'Services | ERP, Commerce, AI Analytics & Reporting',
        'desc'    => 'Layanan end-to-end Compastian Group: Enterprise ERP, Marketplace Commerce, AI Analytics ClickHouse, dan Reporting API.',
        'keyword' => 'enterprise erp services, ai analytics services',
    ],
    'products' => [
        'title'   => 'Products | Marketfront, Command & Insight AI',
        'desc'    => 'Katalog produk Compastian Group: Marketfront (Next.js), Command Dashboard (React), dan Insight AI (FastAPI + ClickHouse).',
        'keyword' => 'compastian products, marketplace platform',
    ],
    'news' => [
        'title'   => 'News & Insights | Compastian Group',
        'desc'    => 'Berita terbaru, rilis arsitektur, dan artikel engineering dari tim Compastian Group.',
        'keyword' => 'compastian news, tech insights',
    ],
    'careers' => [
        'title'   => 'Careers | Join Compastian Group',
        'desc'    => 'Lowongan karier Backend, Full-Stack, dan AI/Data Engineer di Compastian Group.',
        'keyword' => 'compastian careers, software engineer jobs',
    ],
    'contact' => [
        'title'   => 'Contact & Partnership | Compastian Group',
        'desc'    => 'Hubungi Compastian Group untuk kemitraan marketplace, implementasi ERP, atau solusi AI Analytics.',
        'keyword' => 'contact compastian group, partnership',
    ],
];

$seo_count = 0;
foreach ($seo_pages as $slug => $meta) {
    $pg = get_page_by_path($slug);
    if (!$pg) continue;
    update_post_meta($pg->ID, 'rank_math_title', $meta['title']);
    update_post_meta($pg->ID, 'rank_math_description', $meta['desc']);
    update_post_meta($pg->ID, 'rank_math_focus_keyword', $meta['keyword']);
    $seo_count++;
}

echo "[OK] Updated $updated_icons Elementor Icon Boxes with Font Awesome 5 icons\n";
echo "[OK] Applied Rank Math SEO metadata to $seo_count corporate pages\n";
