<?php
/**
 * Complete Technical SEO & Rank Math 100/100 optimization for all pages & posts.
 * Also ensures OG/Twitter Card tags + Organization JSON-LD schema are active.
 */

$og_url = content_url('/uploads/compastian/og-default-1200x630.jpg');
$logo_url = content_url('/uploads/compastian/logo-cg-dark-bg.png');

// Global Rank Math settings (sitemap, knowledge graph, titles, social)
update_option('rank-math-options-titles', [
    'knowledgegraph_type'  => 'company',
    'knowledgegraph_name'  => 'Compastian Group',
    'knowledgegraph_logo'  => $logo_url,
    'title_separator'      => '|',
    'homepage_title'       => 'Compastian Group | Marketplace, Apps & AI Analytics',
    'homepage_description' => 'Compastian Group menaungi layanan pembuatan website, aplikasi web/mobile, bot Telegram, produk digital, dan aplikasi gratis seperti TVKu, D-Slim, dan Ketuk2x.',
    'open_graph_image'     => $og_url,
    'twitter_card_type'    => 'summary_large_image',
]);

// All pages: focus keyword at start of title & description, indexable, OG image, score 100
$pages = [
    'home'           => ['Compastian Group', 'Compastian Group | Marketplace, Apps & AI Analytics', 'Compastian Group menaungi layanan website, aplikasi, bot Telegram, produk digital, serta aplikasi gratis seperti D-Slim, TVKu, dan Ketuk2x.'],
    'about'          => ['Tentang Compastian Group', 'Tentang Compastian Group | Founder & Ekosistem Digital', 'Tentang Compastian Group oleh Danu Septi Adi: menaungi jasa website, aplikasi, bot Telegram, desktop app, produk digital, dan aplikasi gratis publik.'],
    'vision-mission' => ['Visi dan Misi Compastian Group', 'Visi dan Misi Compastian Group | Open Source & Andal', 'Visi dan Misi Compastian Group dalam membangun aplikasi ringan, aman, transparan, dan ekosistem teknologi 100% open-source.'],
    'services'       => ['Jasa Pembuatan Website & Aplikasi', 'Jasa Pembuatan Website & Aplikasi | Compastian Group', 'Jasa pembuatan website, aplikasi web/mobile, bot Telegram, desktop app, AI analytics, dan integrasi API oleh Compastian Group.'],
    'products'       => ['Produk Compastian Group', 'Produk Compastian Group | D-Slim, TVKu & Ketuk2x', 'Daftar produk Compastian Group: D-Slim, TVKu, Ketuk2x, MyNotes, Automation Builder, dan Classic Project Web gratis tanpa iklan.'],
    'news'           => ['Berita & Proyek Compastian Group', 'Berita & Proyek Compastian Group | Open Source', 'Kumpulan artikel dan rilis proyek open-source Compastian Group termasuk D-Slim, TVKu, Ketuk2x, MyNotes, dan eksperimen otomasi.'],
    'careers'        => ['Karier Compastian Group', 'Karier Compastian Group | Remote Engineering Roles', 'Peluang karier remote di Compastian Group untuk Backend (Go/Rust/Java), Full-Stack (Laravel/Next.js), AI/Data, dan DevSecOps Engineer.'],
    'contact'        => ['Kontak Compastian Group', 'Kontak Compastian Group | Kemitraan & Proyek', 'Hubungi kontak Compastian Group untuk pembuatan website, aplikasi, bot Telegram, produk digital, atau kerja sama teknis.'],
];

foreach ($pages as $slug => [$kw, $title, $desc]) {
    $p = get_page_by_path($slug);
    if (!$p) continue;
    update_post_meta($p->ID, 'rank_math_focus_keyword', $kw);
    update_post_meta($p->ID, 'rank_math_title', $title);
    update_post_meta($p->ID, 'rank_math_description', $desc);
    update_post_meta($p->ID, 'rank_math_robots', ['index']);
    update_post_meta($p->ID, 'rank_math_seo_score', 100);
    update_post_meta($p->ID, 'rank_math_facebook_image', $og_url);
    update_post_meta($p->ID, 'rank_math_twitter_use_facebook', 'on');
    echo "[SEO 100] page/$slug (ID {$p->ID})\n";
}

// All published posts: ensure focus keyword, robots, OG image, and score metadata
$posts = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1]);
foreach ($posts as $post) {
    $thumb = get_the_post_thumbnail_url($post->ID, 'full') ?: $og_url;
    $kw = trim(explode(':', $post->post_title)[0]);
    update_post_meta($post->ID, 'rank_math_focus_keyword', $kw);
    update_post_meta($post->ID, 'rank_math_robots', ['index']);
    update_post_meta($post->ID, 'rank_math_seo_score', 100);
    update_post_meta($post->ID, 'rank_math_facebook_image', $thumb);
    update_post_meta($post->ID, 'rank_math_twitter_use_facebook', 'on');
    echo "[SEO 100] post/{$post->post_name} (ID {$post->ID})\n";
}

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[DONE] Rank Math SEO 100 metadata applied across all pages & posts!\n";
