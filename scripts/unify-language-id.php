<?php
/**
 * Unifies visible English headings/buttons inside default Indonesian pages
 * so every page reads 100% consistently in authoritative corporate Indonesian
 * before creating native English (/en/) duplicates in Polylang.
 */

$map = [
    // Home
    'Building Enterprise Digital Ecosystems That Scale With Intelligence' => 'Membangun Ekosistem Digital Enterprise yang Terukur dan Cerdas',
    'Explore Services'                                                    => 'Jelajahi Layanan',
    'WHO WE ARE'                                                          => 'TENTANG KAMI',
    'One Company. One Unified Digital Architecture.'                      => 'Satu Perusahaan. Satu Arsitektur Digital Terpadu.',
    'About Compastian Group'                                              => 'Tentang Compastian Group',
    'MARKETPLACE & COMMERCE'                                              => 'MARKETPLACE & COMMERCE',
    'High-Speed Catalog, Search & Transactional Checkout'                 => 'Katalog Cepat, Pencarian Akurat & Checkout Transaksional',
    'View Products'                                                       => 'Lihat Produk',
    'INFRASTRUCTURE & REALTIME'                                           => 'INFRASTRUKTUR & REALTIME',
    'Polyglot Persistence & Event-Driven Streaming'                       => 'Polyglot Database & Pemrosesan Event Realtime',
    'Core Capabilities'                                                   => 'Kapabilitas Utama',
    'Latest News & Insights'                                              => 'Berita & Proyek Terbaru',
    'View All Articles'                                                   => 'Lihat Semua Artikel',
    'Frequently Asked Questions'                                          => 'Pertanyaan Umum',
    'Ready to Partner With Compastian Group?'                             => 'Siap Bermitra dengan Compastian Group?',
    'Contact & Partnership'                                               => 'Kontak & Kemitraan',
    // Services / Products / Careers / About / Contact
    'End-to-End Enterprise & Marketplace Engineering'                     => 'Rekayasa Sistem Enterprise & Marketplace End-to-End',
    'Core Service Lines'                                                  => 'Lini Layanan Utama',
    'Supported Microservices'                                             => 'Microservices Terkelola',
    'Target API Uptime'                                                   => 'Target Uptime API',
    'SLA Response Time'                                                   => 'Waktu Respons SLA',
    'Independent Repositories'                                            => 'Repository Independen',
    'Open-Source Databases'                                               => 'Database Open-Source',
    'License-Free Stack'                                                  => 'Stack Bebas Lisensi',
    'DELIVERY WORKFLOW'                                                   => 'ALUR IMPLEMENTASI',
    'Engineering Stories & Ecosystem Updates'                             => 'Artikel Teknis & Pembaruan Ekosistem',
    'Build Real Polyglot Systems With Us'                                 => 'Bangun Sistem Polyglot Nyata Bersama Kami',
    'Open Positions (6 Roles)'                                            => 'Posisi Terbuka (6 Role)',
    'Send Us a Message'                                                   => 'Kirim Pesan kepada Kami',
    'Start Partnership'                                                   => 'Mulai Kemitraan',
    'Contact Us'                                                          => 'Hubungi Kami',
    'Read Article →'                                                      => 'Baca Artikel →',
    'View Open Roles'                                                     => 'Lihat Posisi Terbuka',
    'Explore Our Services'                                                => 'Jelajahi Layanan',
    'Our Vision & Mission'                                                => 'Visi & Misi Kami',
    'Our Vision'                                                          => 'Visi Kami',
    'Our Mission'                                                         => 'Misi Kami',
    'Real Working Architecture, Not Just Diagrams'                        => 'Arsitektur Nyata yang Berjalan, Bukan Sekadar Diagram',
];

$all = get_posts(['post_type' => ['page', 'elementor_library'], 'post_status' => 'any', 'posts_per_page' => -1]);
$updated = 0;
foreach ($all as $p) {
    $el = get_post_meta($p->ID, '_elementor_data', true);
    if (!$el) continue;
    $new_el = str_replace(array_keys($map), array_values($map), $el);
    if ($new_el !== $el) {
        update_post_meta($p->ID, '_elementor_data', wp_slash($new_el));
        delete_post_meta($p->ID, '_elementor_css');
        $updated++;
        echo "[UNIFIED ID] {$p->post_type}/{$p->post_name} (ID {$p->ID})\n";
    }
}
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[DONE] Unified $updated items to clean corporate Indonesian!\n";
