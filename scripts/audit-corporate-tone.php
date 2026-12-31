<?php
/**
 * Audits ALL WordPress pages & posts in MySQL (`post_title`, `post_content`,
 * `post_excerpt`, and `_elementor_data`) to replace personal first-person wording
 * with authoritative corporate Compastian Group language.
 */

$replacements = [
    'Semua Usaha, Layanan & Aplikasi yang Saya Bangun' => 'Seluruh Lini Bisnis, Layanan & Inovasi Digital Perusahaan',
    'yang dikerjakan langsung oleh Danu Septi Adi'     => 'di bawah pengelolaan resmi Compastian Group',
    'Dikerjakan Sendiri (BNSP)'                        => 'Tersertifikasi BNSP',
    'Hubungi Saya'                                     => 'Hubungi Kami',
    'usaha saya'                                       => 'lini bisnis kami',
    'pekerjaan serabutan saya'                         => 'layanan teknis terintegrasi kami',
    'pekerjaan sampingan'                              => 'unit proyek fleksibel',
    'hobi dan'                                         => 'riset dan',
    'dan hobi'                                         => 'dan riset teknologi',
    'hobi di satu tempat'                              => 'riset teknologi dalam satu ekosistem',
    'hobi'                                             => 'riset & pengembangan',
    'Proyek Klien, Usaha & Hobi'                       => 'Solusi Klien, Produk & R&D',
    'proyek saya'                                      => 'proyek Compastian Group',
    'karya saya'                                       => 'produk Compastian Group',
    'saya bangun'                                      => 'kami kembangkan',
    'saya '                                            => 'kami ',
    ' Saya '                                           => ' Kami ',
    'Saya '                                            => 'Kami ',
    'aku '                                             => 'kami ',
    'Aku '                                             => 'Kami ',
];

$all = get_posts([
    'post_type'      => ['page', 'post', 'elementor_library'],
    'post_status'    => 'any',
    'posts_per_page' => -1,
]);

$fixed_count = 0;
foreach ($all as $p) {
    $title   = str_replace(array_keys($replacements), array_values($replacements), $p->post_title);
    $content = str_replace(array_keys($replacements), array_values($replacements), $p->post_content);
    $excerpt = str_replace(array_keys($replacements), array_values($replacements), $p->post_excerpt);

    if ($title !== $p->post_title || $content !== $p->post_content || $excerpt !== $p->post_excerpt) {
        wp_update_post([
            'ID'           => $p->ID,
            'post_title'   => $title,
            'post_content' => $content,
            'post_excerpt' => $excerpt,
        ]);
        $fixed_count++;
        echo "[CORP POST] {$p->post_type}/{$p->post_name} (ID {$p->ID})\n";
    }

    $el = get_post_meta($p->ID, '_elementor_data', true);
    if ($el) {
        $new_el = str_replace(array_keys($replacements), array_values($replacements), $el);
        if ($new_el !== $el) {
            update_post_meta($p->ID, '_elementor_data', wp_slash($new_el));
            delete_post_meta($p->ID, '_elementor_css');
            $fixed_count++;
            echo "[CORP ELEMENTOR] {$p->post_type}/{$p->post_name} (ID {$p->ID})\n";
        }
    }
}

// Re-audit for any remaining personal words ("saya", "aku", "hobi")
echo "=== PERSONAL WORD AUDIT ===\n";
$leaks = 0;
foreach ($all as $p) {
    $blob = get_post_field('post_title', $p->ID) . ' ' . get_post_field('post_content', $p->ID) . ' ' . get_post_meta($p->ID, '_elementor_data', true);
    if (preg_match('/\b(saya|aku|hobi|serabutan)\b/i', $blob, $m)) {
        echo "[CHECK] {$p->post_type}/{$p->post_name}: found '{$m[0]}'\n";
        $leaks++;
    }
}
echo "[AUDIT RESULT] Updated items: $fixed_count | Remaining personal words: $leaks\n";

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
