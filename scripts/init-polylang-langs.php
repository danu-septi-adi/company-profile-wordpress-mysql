<?php
require '/var/www/html/wp-load.php';

if (!function_exists('PLL') || !PLL()->model) {
    echo "[WARN] Polylang model not yet loaded\n";
    exit(0);
}

$existing = pll_languages_list();
if (!in_array('id', $existing, true)) {
    PLL()->model->add_language([
        'name'       => 'Indonesia',
        'slug'       => 'id',
        'locale'     => 'id_ID',
        'rtl'        => 0,
        'term_group' => 0,
        'flag'       => 'id',
    ]);
    echo "[OK] Added Indonesia (id_ID)\n";
}
if (!in_array('en', $existing, true)) {
    PLL()->model->add_language([
        'name'       => 'English',
        'slug'       => 'en',
        'locale'     => 'en_US',
        'rtl'        => 0,
        'term_group' => 1,
        'flag'       => 'us',
    ]);
    echo "[OK] Added English (en_US)\n";
}

// Set default language to Indonesian (id)
$opts = get_option('polylang', []);
$opts['default_lang'] = 'id';
$opts['hide_default'] = 1;
$opts['rewrite'] = 1;
update_option('polylang', $opts);

// Assign all existing pages & posts to 'id' so Polylang links them cleanly
$items = get_posts(['post_type' => ['page', 'post'], 'posts_per_page' => -1, 'post_status' => 'any']);
$count = 0;
foreach ($items as $it) {
    if (!pll_get_post_language($it->ID)) {
        pll_set_post_language($it->ID, 'id');
        $count++;
    }
}
flush_rewrite_rules();
echo '[LANGUAGES] ' . implode(', ', pll_languages_list()) . "\n";
echo "[ASSIGNED] $count pages/posts tagged with default language 'id'\n";
