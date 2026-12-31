<?php
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

$res = activate_plugin('polylang/polylang.php');
if (is_wp_error($res)) {
    echo 'ERR activate: ' . $res->get_error_message() . "\n";
    exit(1);
}
echo "[OK] Polylang activated!\n";

// Add Indonesian (id) & English (en) languages if Polylang API is loaded
if (function_exists('PLL') && PLL()->model) {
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
        echo "[OK] Added language: Indonesia (id_ID)\n";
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
        echo "[OK] Added language: English (en_US)\n";
    }
    echo '[LANGUAGES] ' . implode(', ', pll_languages_list()) . "\n";
} else {
    echo "[INFO] Polylang activated; languages can be initialized in WP Admin -> Languages.\n";
}
