<?php
/**
 * Plugin Name: Compastian Group Design System
 * Description: Loads global styles and renders reusable Elementor Header, Footer, and Sidebar templates from MySQL (`elementor_library`).
 * Version: 2.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Prevent duplicate canonical (WP core) and meta description (Hello Elementor) tags
add_filter('hello_elementor_description_meta_tag', '__return_false');
add_action('init', function () {
    remove_action('wp_head', 'rel_canonical');
}, 20);

add_action('wp_head', function () {
    // Emit dynamic SEO + GEO + Open Graph + JSON-LD @graph (Organization, WebSite, BlogPosting, BreadcrumbList, FAQPage)
    $site_url   = home_url('/');
    $is_single  = is_singular('post');
    $post_id    = get_queried_object_id();
    $req_path   = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $canon_url  = $post_id ? get_permalink($post_id) : home_url($req_path);
    $og_default = content_url('/uploads/compastian/og-default-1200x630.jpg');
    $logo_url   = content_url('/uploads/compastian/logo-cg-dark-bg.png');
    $page_img   = ($post_id && has_post_thumbnail($post_id))
        ? (get_the_post_thumbnail_url($post_id, 'full') ?: $og_default)
        : $og_default;

    $rm_title = $post_id ? get_post_meta($post_id, 'rank_math_title', true) : '';
    $rm_desc  = $post_id ? get_post_meta($post_id, 'rank_math_description', true) : '';
    $og_title = $rm_title ?: (is_front_page() ? 'Compastian Group | Marketplace, Apps & AI Analytics' : wp_get_document_title());
    $og_desc  = $rm_desc ?: 'Compastian Group adalah perusahaan teknologi di Surabaya, Indonesia yang mengelola layanan website, aplikasi web/mobile, bot Telegram, desktop app, produk digital, dan aplikasi gratis seperti D-Slim, TVKu, dan Ketuk2x.';

    $graph = [
        [
            '@type'       => 'Organization',
            '@id'         => $site_url . '#organization',
            'name'        => 'Compastian Group',
            'url'         => $site_url,
            'logo'        => $logo_url,
            'description' => $og_desc,
            'address'     => [
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Surabaya',
                'addressRegion'   => 'Jawa Timur',
                'addressCountry'  => 'ID',
            ],
            'founder'     => [
                '@type' => 'Person',
                'name'  => 'Danu Septi Adi',
                'url'   => 'https://danuseptiadi.my.id',
            ],
            'sameAs'      => [
                'https://danuseptiadi.my.id',
                'https://github.com/danu-septi-adi',
            ],
        ],
        [
            '@type'      => 'WebSite',
            '@id'        => $site_url . '#website',
            'url'        => $site_url,
            'name'       => 'Compastian Group',
            'inLanguage' => ['id-ID', 'en-US'],
            'publisher'  => ['@id' => $site_url . '#organization'],
        ],
    ];

    // BreadcrumbList for all interior pages & articles
    if (!is_front_page() && $post_id) {
        $crumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site_url],
        ];
        if ($is_single) {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'News & Projects', 'item' => home_url('/news/')];
            $crumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title($post_id), 'item' => $canon_url];
        } else {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => get_the_title($post_id), 'item' => $canon_url];
        }
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
    }

    // BlogPosting schema on every single article for Google Rich Results & AI citations
    if ($is_single && $post_id) {
        $graph[] = [
            '@type'            => 'BlogPosting',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canon_url],
            'headline'         => get_the_title($post_id),
            'description'      => $og_desc,
            'image'            => $page_img,
            'datePublished'    => get_the_date('c', $post_id),
            'dateModified'     => get_the_modified_date('c', $post_id),
            'inLanguage'       => 'id-ID',
            'author'           => ['@type' => 'Person', 'name' => 'Danu Septi Adi', 'url' => 'https://danuseptiadi.my.id'],
            'publisher'        => ['@id' => $site_url . '#organization'],
        ];
    }

    // FAQPage schema on Home matching visible accordion for AI Overviews / GEO
    if (is_front_page()) {
        $graph[] = [
            '@type'      => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name'  => 'Apakah seluruh teknologi yang digunakan gratis & open-source?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Ya. PostgreSQL, MySQL, MongoDB, Redis, Elasticsearch, ClickHouse, RabbitMQ, Traefik, Kong OSS, Keycloak, dan semua framework memakai edisi open-source / gratis.'],
                ],
                [
                    '@type' => 'Question',
                    'name'  => 'Mengapa gambar dikonversi ke WebP?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Format WebP memangkas ukuran file 72%-91% dibanding JPG/PNG sehingga loading halaman jauh lebih ringan dan ramah Core Web Vitals / SEO.'],
                ],
                [
                    '@type' => 'Question',
                    'name'  => 'Apakah semua halaman & artikel tersimpan di database?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Ya. Seluruh halaman Elementor, template Header/Footer/Sidebar, media WebP, dan artikel berita tersimpan penuh di MySQL (wp_cms_db).'],
                ],
            ],
        ];
    }

    $schema = ['@context' => 'https://schema.org', '@graph' => $graph];
    echo '<link rel="canonical" href="' . esc_url($canon_url) . '">' . "\n";
    echo '<meta name="description" content="' . esc_attr($og_desc) . '">' . "\n";
    echo '<link rel="alternate" hreflang="id" href="' . esc_url($canon_url) . '">' . "\n";
    echo '<link rel="alternate" hreflang="en" href="' . esc_url(add_query_arg(['cg_lang' => 'en'], $canon_url)) . '">' . "\n";
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($site_url) . '">' . "\n";
    echo '<meta property="og:locale" content="id_ID">' . "\n";
    echo '<meta property="og:locale:alternate" content="en_US">' . "\n";
    echo '<meta property="og:type" content="' . ($is_single ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:site_name" content="Compastian Group">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($og_title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($og_desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($canon_url) . '">' . "\n";
    echo '<meta name="geo.region" content="ID-JI">' . "\n";
    echo '<meta name="geo.placename" content="Surabaya, Jawa Timur, Indonesia">' . "\n";
    echo '<meta name="geo.position" content="-7.2575;112.7521">' . "\n";
    echo '<meta name="ICBM" content="-7.2575, 112.7521">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($page_img) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($og_title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($og_desc) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($page_img) . '">' . "\n";
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
      :root {
        --cg-bg: #07090d;
        --cg-surface: rgba(255, 255, 255, 0.036);
        --cg-border: rgba(255, 255, 255, 0.09);
        --cg-border-top: rgba(255, 255, 255, 0.22);
        --cg-text: #f3f4f6;
        --cg-muted: #9ca3af;
        --cg-accent: #ff6a1a;
        --cg-accent-2: #ffb020;

        /* Realistic multi-layer optical glass tokens */
        --glass-fill: linear-gradient(155deg, rgba(255,255,255,0.065) 0%, rgba(255,255,255,0.022) 52%, rgba(255,255,255,0.010) 100%);
        --glass-fill-hi: linear-gradient(155deg, rgba(255,255,255,0.092) 0%, rgba(255,255,255,0.032) 60%, rgba(255,255,255,0.016) 100%);
        --glass-shadow:
          inset 0 1px 0 rgba(255,255,255,0.20),
          inset 1px 0 0 rgba(255,255,255,0.05),
          inset 0 -1px 0 rgba(0,0,0,0.42),
          0 24px 52px -24px rgba(0,0,0,0.75);
        --glass-blur: blur(26px) saturate(165%);
      }
      body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        background-color: var(--cg-bg);
        background-image:
          radial-gradient(900px 600px at 86% -8%, rgba(255, 106, 26, 0.13), transparent 62%),
          radial-gradient(760px 540px at 8% 36%, rgba(148, 163, 184, 0.08), transparent 65%),
          radial-gradient(640px 480px at 78% 82%, rgba(255, 176, 32, 0.07), transparent 65%);
        background-attachment: fixed;
        color: var(--cg-text);
        margin: 0;
        line-height: 1.65;
        -webkit-font-smoothing: antialiased;
      }
      /* Subtle physical film grain overlay so glass feels tactile */
      body::before {
        content: "";
        position: fixed;
        inset: 0;
        z-index: 9998;
        pointer-events: none;
        opacity: 0.032;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
      }
      h1, h2, h3, h4, h5, .elementor-heading-title {
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif !important;
        letter-spacing: -0.025em;
      }
      h6.elementor-heading-title, .cg-news-cat, .cg-news-meta {
        font-family: 'JetBrains Mono', ui-monospace, monospace !important;
        letter-spacing: 0.1em !important;
      }
      /* Hide default Hello Elementor header/footer when reusable Elementor templates exist */
      .site-header#site-header, footer#site-footer { display: none !important; }
      .cg-sticky-header {
        position: sticky !important;
        top: 0;
        z-index: 999;
        background: rgba(9, 12, 18, 0.68) !important;
        backdrop-filter: blur(28px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(28px) saturate(180%) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.09) !important;
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.03), 0 12px 32px rgba(0, 0, 0, 0.35);
      }
      .cg-nav-inline {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        align-items: center;
      }
      @keyframes cg-liquid-flow {
        0% {
          border-radius: 64% 36% 42% 58% / 58% 40% 60% 42%;
          transform: scale(0.88, 0.72) translateY(6px);
        }
        45% {
          border-radius: 42% 58% 60% 40% / 45% 58% 42% 55%;
          transform: scale(1.06, 1.05) translateY(-1px);
        }
        100% {
          border-radius: 999px;
          transform: scale(1, 1) translateY(0);
        }
      }
      .cg-nav-inline a {
        position: relative;
        isolation: isolate;
        overflow: visible;
        padding: 8px 15px;
        border-radius: 999px;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: 0.01em;
        transition: color 0.28s ease, transform 0.28s cubic-bezier(0.22, 1.35, 0.36, 1);
      }
      /* Liquid blob emerging and wrapping the link on hover */
      .cg-nav-inline a::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        opacity: 0;
        border-radius: 62% 38% 46% 54% / 60% 63% 37% 40%;
        background:
          radial-gradient(circle at 26% 22%, rgba(255, 255, 255, 0.58) 0%, rgba(255, 255, 255, 0) 24%),
          radial-gradient(circle at 75% 78%, rgba(255, 176, 32, 0.55) 0%, rgba(255, 106, 26, 0.0) 48%),
          linear-gradient(135deg, rgba(255, 152, 64, 0.52), rgba(255, 106, 26, 0.42) 55%, rgba(194, 65, 12, 0.35));
        box-shadow:
          inset 0 1px 2px rgba(255, 255, 255, 0.65),
          inset 0 -3px 8px rgba(154, 52, 18, 0.45),
          0 6px 20px rgba(255, 106, 26, 0.34);
        backdrop-filter: blur(8px) saturate(140%);
        transform: scale(0.32, 0.22) translateY(10px);
        transition: opacity 0.24s ease, transform 0.42s cubic-bezier(0.22, 1.45, 0.36, 1), border-radius 0.42s ease;
        pointer-events: none;
      }
      .cg-nav-inline a:hover {
        color: #ffffff;
        transform: translateY(-1px);
      }
      .cg-nav-inline a:hover::before {
        opacity: 1;
        animation: cg-liquid-flow 0.48s cubic-bezier(0.22, 1.35, 0.36, 1) forwards;
      }
      /* Detailed optical water droplet particle spawned on hover */
      .cg-droplet {
        position: fixed;
        pointer-events: none;
        z-index: 99999;
        border-radius: 50%;
        background:
          radial-gradient(circle at 30% 26%, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.45) 16%, rgba(255, 255, 255, 0) 36%),
          radial-gradient(circle at 68% 76%, rgba(255, 198, 120, 0.72) 0%, rgba(255, 106, 26, 0.1) 46%, rgba(0, 0, 0, 0) 68%),
          radial-gradient(circle at 50% 50%, rgba(255, 140, 60, 0.28) 0%, rgba(255, 106, 26, 0.58) 78%, rgba(124, 45, 18, 0.72) 100%);
        box-shadow:
          inset 0 -1px 2px rgba(255, 237, 213, 0.55),
          0 2px 6px rgba(0, 0, 0, 0.35),
          0 0 8px rgba(255, 106, 26, 0.35);
        transform: translate(-50%, -50%) scale(0.3);
        will-change: transform, opacity;
      }
      .cg-droplet.ice {
        background:
          radial-gradient(circle at 30% 25%, rgba(255, 255, 255, 0.96) 0%, rgba(255, 237, 213, 0.6) 18%, rgba(255, 255, 255, 0) 38%),
          radial-gradient(circle at 68% 78%, rgba(255, 176, 32, 0.65) 0%, rgba(255, 106, 26, 0.0) 52%),
          radial-gradient(circle at 50% 50%, rgba(255, 237, 213, 0.25) 0%, rgba(255, 130, 50, 0.42) 82%, rgba(124, 45, 18, 0.52) 100%);
        box-shadow:
          inset 0 -1px 2px rgba(255, 237, 213, 0.72),
          0 2px 5px rgba(124, 45, 18, 0.35);
      }
      @keyframes cg-ice-shimmer {
        0%, 100% { transform: translateX(-120%) rotate(18deg); opacity: 0; }
        35% { opacity: 0.75; }
        65% { transform: translateX(260%) rotate(18deg); opacity: 0; }
      }
      /* Frozen / crystallized amber-glass active state matched to Obsidian & Solar Copper theme */
      .cg-nav-inline a.is-active {
        overflow: hidden;
        color: #FFF7ED;
        font-weight: 600;
        border-radius: 12px;
        background:
          radial-gradient(circle 2.5px at 14% 26%, rgba(255,255,255,0.92) 0%, rgba(255,224,178,0.42) 55%, transparent 100%),
          radial-gradient(circle 2px at 82% 22%, rgba(255,255,255,0.88) 0%, rgba(255,224,178,0.36) 60%, transparent 100%),
          radial-gradient(circle 3px at 74% 76%, rgba(255,255,255,0.82) 0%, rgba(255,176,32,0.42) 60%, transparent 100%),
          radial-gradient(circle 1.8px at 28% 78%, rgba(255,255,255,0.85) 0%, rgba(255,224,178,0.35) 60%, transparent 100%),
          radial-gradient(circle 1.5px at 56% 18%, rgba(255,255,255,0.78) 0%, transparent 100%),
          linear-gradient(145deg, rgba(255, 224, 178, 0.22) 0%, rgba(255, 106, 26, 0.16) 48%, rgba(255, 255, 255, 0.06) 100%);
        border: 1px solid rgba(255, 196, 130, 0.56);
        box-shadow:
          inset 0 1px 1px rgba(255, 255, 255, 0.72),
          inset 0 -3px 10px rgba(255, 106, 26, 0.26),
          0 4px 18px rgba(255, 106, 26, 0.22);
        backdrop-filter: blur(14px) saturate(160%);
        -webkit-backdrop-filter: blur(14px) saturate(160%);
      }
      .cg-nav-inline a.is-active::before {
        opacity: 0 !important;
        animation: none !important;
      }
      /* Diagonal frozen crystal shimmer sweeping periodically across the ice cube */
      .cg-nav-inline a.is-active::after {
        content: "";
        position: absolute;
        top: -40%;
        left: -25%;
        width: 48%;
        height: 190%;
        z-index: 0;
        background: linear-gradient(115deg, transparent 15%, rgba(255, 255, 255, 0.42) 50%, transparent 85%);
        animation: cg-ice-shimmer 4.8s ease-in-out infinite;
        pointer-events: none;
      }
      .cg-nav-inline a.is-active:hover {
        border-color: rgba(255, 224, 178, 0.88);
        box-shadow:
          inset 0 1px 2px rgba(255, 255, 255, 0.85),
          inset 0 -3px 12px rgba(255, 106, 26, 0.36),
          0 6px 24px rgba(255, 106, 26, 0.32);
      }
      .cg-footer-links {
        list-style: none;
        padding: 0;
        margin: 12px 0 0;
      }
      .cg-footer-links li { margin-bottom: 9px; }
      .cg-footer-links a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        transition: color .2s ease;
      }
      .cg-footer-links a:hover { color: #FF6A1A; }
      .cg-social-row { display: flex; gap: 10px; margin-top: 16px; }
      .cg-social-row a {
        width: 34px; height: 34px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        background: #111a2e; border: 1px solid rgba(148,163,184,0.2);
        color: #cbd5e1; font-size: 13px; font-weight: 700; text-decoration: none;
      }
      .cg-social-row a:hover { border-color: #FF6A1A; color: #FF6A1A; }
      .cg-form {
        background: var(--cg-surface); border: 1px solid var(--cg-border);
        border-radius: 16px; padding: 28px; max-width: 640px;
      }
      .cg-form label { display: block; font-size: 0.9rem; font-weight: 500; margin: 14px 0 6px; color: #cbd5e1; }
      .cg-form input, .cg-form textarea, .cg-form select {
        width: 100%; padding: 12px 14px; border-radius: 10px; box-sizing: border-box;
        background: #0b1120; border: 1px solid var(--cg-border); color: #f8fafc; font-family: inherit;
      }
      .cg-btn-primary {
        background: linear-gradient(135deg, #FF6A1A, #FFB020);
        color: #0B0F17; padding: 13px 24px; border-radius: 10px; font-weight: 700;
      }
      /* Modern News & Insights Card Grid */
      .cg-news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-top: 24px;
      }
      .cg-news-card {
        display: flex;
        flex-direction: column;
        background: #121826;
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 18px;
        overflow: hidden;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        text-decoration: none;
      }
      .cg-news-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 106, 26, 0.55);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.42);
      }
      .cg-news-thumb {
        position: relative;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        background: #0B0F17;
      }
      .cg-news-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.45s ease;
      }
      .cg-news-card:hover .cg-news-thumb img { transform: scale(1.06); }
      .cg-news-cat {
        position: absolute;
        top: 12px; left: 12px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase;
        background: rgba(11, 15, 23, 0.82);
        color: #FFB020;
        border: 1px solid rgba(255, 176, 32, 0.42);
        backdrop-filter: blur(8px);
      }
      .cg-news-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
      }
      .cg-news-meta { font-size: 12px; color: #64748B; margin-bottom: 8px; }
      .cg-news-title {
        margin: 0 0 10px;
        font-size: 1.1rem;
        line-height: 1.4;
        color: #F8FAFC;
        font-weight: 700;
      }
      .cg-news-excerpt {
        margin: 0 0 18px;
        color: #94A3B8;
        font-size: 0.92rem;
        line-height: 1.6;
        flex: 1;
      }
      .cg-news-more {
        color: #FF6A1A;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
      }
      .cg-news-card:hover .cg-news-more { color: #FFB020; }
      .site-main .entry-header { display: none; }
      .site-main.cg-article-wrap { max-width: 820px; margin: 0 auto; padding: 48px 24px 80px; }

      /* Clean Professional Single Article & CPT Archive Styling */
      body.single-post .site-main,
      body.single-cg_service .site-main,
      body.single-cg_product .site-main,
      body.single-cg_career .site-main {
        max-width: 860px;
        margin: 48px auto 80px;
        padding: 40px 36px;
        background: #121826;
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 22px;
      }
      body.single-post .page-header .entry-title,
      body.archive .page-header .entry-title {
        display: block;
        color: #F8FAFC;
        font-size: clamp(1.8rem, 3.2vw, 2.5rem);
        line-height: 1.2;
        margin-bottom: 24px;
      }
      body.single-post .page-content h2 {
        color: #F8FAFC;
        margin: 34px 0 12px;
        font-size: 1.4rem;
      }
      body.single-post .page-content p,
      body.single-post .page-content li {
        color: #CBD5E1;
        font-size: 1.03rem;
        line-height: 1.8;
      }
      body.single-post .page-content ul { padding-left: 22px; }
      body.single-post .page-content img.wp-post-image {
        border-radius: 16px;
        margin-bottom: 28px;
        border: 1px solid rgba(148, 163, 184, 0.18);
      }
      body.archive .site-main {
        max-width: 1160px;
        margin: 48px auto 80px;
        padding: 0 24px;
      }
      body.archive .page-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 24px;
      }
      body.archive article.post {
        background: #121826;
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 18px;
        padding: 24px;
        transition: transform 0.25s ease, border-color 0.25s ease;
      }
      body.archive article.post:hover {
        transform: translateY(-4px);
        border-color: rgba(255, 106, 26, 0.55);
      }
      body.archive article.post h2 a {
        color: #F8FAFC;
        text-decoration: none;
      }
      body.archive article.post h2 a:hover { color: #FF6A1A; }
      body.archive article.post p { color: #94A3B8; }

      /* ==================== REALISTIC OPTICAL GLASS CARDS, ICON LENS & BUTTONS ==================== */
      .elementor-widget-icon-box .elementor-widget-container {
        position: relative;
        overflow: hidden;
        padding: 28px 24px;
        border-radius: 18px;
        background: var(--glass-fill);
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border-top: 1px solid rgba(255, 255, 255, 0.22);
        border-left: 1px solid rgba(255, 255, 255, 0.09);
        border-right: 1px solid rgba(255, 255, 255, 0.09);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: var(--glass-shadow);
        transition: transform 0.34s cubic-bezier(0.22, 1.15, 0.36, 1), border-color 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
      }
      .elementor-widget-icon-box .elementor-widget-container::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0;
        background: radial-gradient(260px circle at var(--cg-mx, 50%) var(--cg-my, 50%), rgba(255, 130, 50, 0.16), transparent 64%);
        transition: opacity 0.32s ease;
      }
      .elementor-widget-icon-box .elementor-widget-container:hover {
        transform: translateY(-4px);
        background: var(--glass-fill-hi);
        border-top-color: rgba(255, 224, 178, 0.42);
        border-left-color: rgba(255, 176, 32, 0.20);
        border-right-color: rgba(255, 176, 32, 0.20);
        box-shadow:
          inset 0 1px 0 rgba(255,255,255,0.28),
          inset 0 -1px 0 rgba(0,0,0,0.45),
          0 28px 60px -22px rgba(0,0,0,0.82);
      }
      .elementor-widget-icon-box .elementor-widget-container:hover::before { opacity: 1; }
      /* Machined optical icon lens socket (thin, restrained, crisp) */
      .elementor-widget-icon-box .elementor-icon {
        width: 46px !important;
        height: 46px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 12px !important;
        background: linear-gradient(155deg, rgba(255,255,255,0.10), rgba(255,255,255,0.03)) !important;
        border-top: 1px solid rgba(255,255,255,0.28) !important;
        border-left: 1px solid rgba(255,255,255,0.12) !important;
        border-right: 1px solid rgba(255,255,255,0.10) !important;
        border-bottom: 1px solid rgba(0,0,0,0.35) !important;
        color: #f3f4f6 !important;
        font-size: 18px !important;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.26), 0 8px 18px -6px rgba(0,0,0,0.55) !important;
        transition: transform 0.36s cubic-bezier(0.22, 1.35, 0.36, 1), color 0.25s ease, border-color 0.25s ease !important;
      }
      .elementor-widget-icon-box .elementor-icon i { color: #f3f4f6 !important; transition: color 0.25s ease; }
      .elementor-widget-icon-box .elementor-widget-container:hover .elementor-icon {
        transform: scale(1.07);
        border-top-color: rgba(255, 196, 130, 0.65) !important;
        background: linear-gradient(155deg, rgba(255,106,26,0.26), rgba(255,176,32,0.08)) !important;
      }
      .elementor-widget-icon-box .elementor-widget-container:hover .elementor-icon i {
        color: #ffb020 !important;
      }

      /* Focused, tactile Solar Copper glass button (sharp contrast & specular top edge) */
      .elementor-button,
      .cg-btn-primary {
        position: relative;
        overflow: hidden;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-weight: 600 !important;
        letter-spacing: -0.01em !important;
        background: linear-gradient(180deg, #ff7a2f 0%, #e8590c 100%) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 196, 130, 0.42) !important;
        box-shadow:
          inset 0 1px 0 rgba(255, 255, 255, 0.42),
          inset 0 -1px 0 rgba(0, 0, 0, 0.28),
          0 10px 26px -10px rgba(255, 106, 26, 0.58) !important;
        transition: transform 0.24s cubic-bezier(0.22, 1.2, 0.36, 1), filter 0.2s ease, box-shadow 0.24s ease !important;
      }
      .elementor-button[style*="transparent"],
      .elementor-button-link[style*="transparent"] {
        background: linear-gradient(155deg, rgba(255,255,255,0.08), rgba(255,255,255,0.025)) !important;
        backdrop-filter: blur(18px) saturate(160%) !important;
        color: #f3f4f6 !important;
        border-top: 1px solid rgba(255,255,255,0.24) !important;
        border-left: 1px solid rgba(255,255,255,0.12) !important;
        border-right: 1px solid rgba(255,255,255,0.12) !important;
        border-bottom: 1px solid rgba(255,255,255,0.06) !important;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.18), 0 10px 24px -12px rgba(0,0,0,0.65) !important;
      }
      .elementor-button::after {
        content: "";
        position: absolute;
        top: 0; left: -120%;
        width: 52%; height: 100%;
        background: linear-gradient(110deg, transparent, rgba(255, 255, 255, 0.28), transparent);
        transition: left 0.52s ease;
        pointer-events: none;
      }
      .elementor-button:hover,
      .cg-btn-primary:hover {
        transform: translateY(-2px);
        filter: brightness(1.06);
        box-shadow:
          inset 0 1px 0 rgba(255, 255, 255, 0.52),
          0 14px 32px -10px rgba(255, 106, 26, 0.65) !important;
      }
      .elementor-button:hover::after { left: 155%; }

      /* Optical glass news & product cards */
      .cg-news-card {
        background: var(--glass-fill) !important;
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border-top: 1px solid rgba(255, 255, 255, 0.20) !important;
        border-left: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        box-shadow: var(--glass-shadow);
      }
      .cg-news-card:hover {
        background: var(--glass-fill-hi) !important;
        border-top-color: rgba(255, 196, 130, 0.45) !important;
      }

      /* Disable opacity-trap reveal so every section is crisp immediately */
      .cg-reveal { opacity: 1 !important; transform: none !important; }

      @media (prefers-reduced-motion: reduce) {
        .cg-reveal { opacity: 1; transform: none; transition: none; }
      }

      /* ==================== 4-BREAKPOINT RESPONSIVE HARDENING ==================== */
      html, body { overflow-x: clip; max-width: 100%; }
      img, video, canvas, iframe { max-width: 100%; height: auto; }
      .elementor-heading-title { word-wrap: break-word; overflow-wrap: break-word; }

      /* Tablet (<= 1024px) */
      @media (max-width: 1024px) {
        .cg-sticky-header .elementor-section,
        .cg-sticky-header .elementor-container { padding-left: 14px !important; padding-right: 14px !important; }
        .cg-nav-inline { gap: 4px; }
        .cg-nav-inline a { padding: 7px 11px; font-size: 13px; }
        .elementor-widget-heading h1.elementor-heading-title { font-size: clamp(1.9rem, 4.4vw, 2.75rem) !important; }
        .elementor-widget-heading h2.elementor-heading-title { font-size: clamp(1.45rem, 3.2vw, 2.05rem) !important; }
      }

      /* Mobile (<= 768px) */
      @media (max-width: 768px) {
        .cg-nav-inline { gap: 4px; justify-content: center; }
        .cg-nav-inline a { padding: 6px 10px; font-size: 12.5px; }
        .cg-sticky-header .elementor-column { width: 100% !important; text-align: center !important; justify-content: center !important; }
        .cg-sticky-header .elementor-widget-text-editor { text-align: center; }
        .cg-sticky-header .elementor-button-wrapper { text-align: center !important; }
        .elementor-top-section { padding-left: 16px !important; padding-right: 16px !important; }
        .elementor-widget-heading h1.elementor-heading-title { font-size: 1.95rem !important; line-height: 1.2 !important; }
        .elementor-column[style*="padding-left:32px"],
        .elementor-column > .elementor-widget-wrap { padding-left: 8px !important; padding-right: 8px !important; }
        .cg-news-grid { grid-template-columns: 1fr !important; gap: 18px; }
        body.single-post .site-main { margin: 20px 12px 48px; padding: 24px 18px; border-radius: 16px; }
        .cg-form { padding: 20px 16px; }
      }

      /* Small Phone (<= 480px) */
      @media (max-width: 480px) {
        .elementor-widget-heading h1.elementor-heading-title { font-size: 1.7rem !important; }
        .elementor-button { width: 100%; justify-content: center; text-align: center; }
      }
      /* Bilingual Flag Switcher — aligned on the exact same midline as nav & CTA */
      .cg-sticky-header .elementor-column:last-child {
        min-width: fit-content !important;
      }
      .cg-sticky-header .elementor-column:last-child .elementor-widget-wrap {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 10px !important;
        flex-wrap: nowrap !important;
        padding: 0 !important;
      }
      .cg-sticky-header .elementor-column:last-child .elementor-widget-button {
        margin: 0 !important;
        width: auto !important;
        flex-shrink: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
      }
      .cg-sticky-header .elementor-column:last-child .elementor-button {
        height: 36px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 18px !important;
        line-height: 1 !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }
      .cg-lang-switch {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        height: 36px;
        padding: 3px 4px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.045);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(14px);
        flex-shrink: 0;
        margin: 0;
        vertical-align: middle;
      }
      .cg-lang-btn {
        border: none;
        background: transparent;
        color: #94a3b8;
        height: 28px;
        padding: 0 8px;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.03em;
        transition: all 0.2s ease;
        opacity: 0.62;
      }
      .cg-lang-btn svg {
        width: 17px;
        height: 12px;
        border-radius: 2px;
        display: block;
        box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.18);
      }
      .cg-lang-btn:hover { opacity: 0.95; color: #f8fafc; }
      .cg-lang-btn:focus-visible {
        outline: 2px solid #FFB020;
        outline-offset: 2px;
        opacity: 1;
      }
      .cg-lang-btn.active {
        opacity: 1;
        color: #fff;
        background: rgba(255, 106, 26, 0.24);
        box-shadow: inset 0 0 0 1px rgba(255, 176, 32, 0.55);
      }
      /* Hero WCAG AA dark-left scrim for crisp readability over photography */
      .elementor-top-section:first-of-type:not(.cg-sticky-header) > .elementor-background-overlay {
        background: linear-gradient(90deg, rgba(7, 9, 13, 0.84) 0%, rgba(7, 9, 13, 0.56) 48%, rgba(7, 9, 13, 0.24) 100%) !important;
        opacity: 1 !important;
      }
      /* Single Article editorial header: breadcrumb, metadata & featured image */
      .cg-article-meta-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 14px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 11.5px;
        color: #94a3b8;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }
      .cg-article-crumb {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #cbd5e1;
      }
      .cg-article-crumb a {
        color: #FFB020 !important;
        text-decoration: none;
      }
      .cg-article-crumb a:hover { text-decoration: underline; }
      .cg-article-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        background: rgba(255, 106, 26, 0.14);
        border: 1px solid rgba(255, 176, 32, 0.35);
        color: #FFB020;
        font-size: 10.5px;
        letter-spacing: 0.04em;
      }
      .cg-article-hero-wrap {
        margin: 0 0 24px 0;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        background: #0b0f17;
      }
      .cg-article-hero-wrap img {
        display: block;
        width: 100%;
        height: auto;
        max-height: 360px;
        object-fit: cover;
      }
      .cg-burger-btn { display: none; }
      /* Keep brand wordmark strictly single-line on every viewport */
      .cg-sticky-header .elementor-column:first-child a,
      .cg-sticky-header .elementor-column:first-child .elementor-widget-text-editor,
      .cg-sticky-header .elementor-column:first-child span {
        white-space: nowrap !important;
      }
      /* Responsive fluid counter typography (zero awkward wraps on tablet/mobile) */
      .elementor-counter-number-wrapper {
        font-size: clamp(2rem, 4.2vw, 3.35rem) !important;
        line-height: 1.05 !important;
      }
      .elementor-counter-title {
        font-size: clamp(11.5px, 1.15vw, 14px) !important;
        line-height: 1.35 !important;
        letter-spacing: 0.01em !important;
        margin-top: 6px !important;
      }
      /* Burger breakpoint <= 1120px so 1024px laptop NEVER wraps onto 2 rows */
      @media (max-width: 1120px) {
        .cg-sticky-header .elementor-container {
          position: relative !important;
          display: flex !important;
          flex-wrap: wrap !important;
          align-items: center !important;
          justify-content: space-between !important;
        }
        .cg-sticky-header .elementor-column:first-child {
          width: auto !important;
          flex: 1 1 auto !important;
          text-align: left !important;
          justify-content: flex-start !important;
        }
        .cg-sticky-header .elementor-column:first-child .elementor-widget-wrap {
          justify-content: flex-start !important;
        }
        .cg-sticky-header .elementor-column:first-child .elementor-widget-text-editor {
          text-align: left !important;
        }
        .cg-burger-btn {
          display: inline-flex !important;
          align-items: center;
          justify-content: center;
          width: 40px;
          height: 40px;
          border-radius: 999px;
          border: 1px solid rgba(255, 255, 255, 0.2);
          background: rgba(255, 255, 255, 0.06);
          color: #f8fafc;
          font-size: 18px;
          cursor: pointer;
          flex-shrink: 0;
          margin-right: 4px;
        }
        .cg-sticky-header .elementor-column:not(:first-child) {
          display: none !important;
          width: 100% !important;
        }
        .cg-sticky-header.cg-mob-open .elementor-column:not(:first-child) {
          display: flex !important;
          width: 100% !important;
          padding-top: 10px !important;
        }
        .cg-sticky-header.cg-mob-open .cg-nav-inline {
          flex-direction: column !important;
          width: 100% !important;
          gap: 6px !important;
        }
        .cg-sticky-header.cg-mob-open .cg-nav-inline a {
          width: 100% !important;
          text-align: center !important;
        }
        .cg-sticky-header .elementor-column:last-child .elementor-widget-wrap {
          justify-content: center !important;
        }
      }
      @media (max-width: 640px) {
        .elementor-widget-heading h1.elementor-heading-title {
          font-size: clamp(1.55rem, 6.4vw, 1.95rem) !important;
          line-height: 1.15 !important;
          letter-spacing: -0.025em !important;
        }
        .elementor-widget-heading h2.elementor-heading-title {
          font-size: clamp(1.25rem, 5vw, 1.55rem) !important;
          line-height: 1.2 !important;
        }
        .elementor-widget-text-editor p {
          font-size: 0.9rem !important;
          line-height: 1.55 !important;
        }
        .elementor-button {
          padding: 12px 22px !important;
          font-size: 13.5px !important;
        }
      }
      /* Custom Obsidian & Solar Copper Scrollbars (cross-browser) */
      * {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 106, 26, 0.55) #07090d;
      }
      ::-webkit-scrollbar {
        width: 9px;
        height: 9px;
      }
      ::-webkit-scrollbar-track {
        background: #07090d;
      }
      ::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #ff6a1a 0%, #ffb020 100%);
        border-radius: 999px;
        border: 2px solid #07090d;
      }
      ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #ff8138 0%, #ffc84d 100%);
      }
      ::-webkit-scrollbar-corner {
        background: #07090d;
      }
    </style>
    <?php
});

/**
 * Render Reusable Elementor Header Template (MySQL) at top of <body>
 */
add_action('wp_body_open', function () {
    if (is_admin()) return;
    $id = (int) get_option('cg_header_template_id');
    if ($id && class_exists('\Elementor\Plugin')) {
        echo '<div class="cg-global-header-wrap">';
        echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($id, true);
        echo '</div>';
    }
}, 5);

/**
 * Render Reusable Elementor Footer Template (MySQL) before </body>
 */
add_action('wp_footer', function () {
    if (is_admin()) return;
    $id = (int) get_option('cg_footer_template_id');
    if ($id && class_exists('\Elementor\Plugin')) {
        echo '<div class="cg-global-footer-wrap">';
        echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($id, true);
        echo '</div>';
    }
}, 5);

/**
 * Enhance Single Article pages with editorial breadcrumb, metadata bar & featured image
 */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular('post') || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    $post_id = get_the_ID();
    if (!$post_id) return $content;

    $cats      = get_the_category($post_id);
    $cat_label = !empty($cats) ? esc_html($cats[0]->name) : 'Article';
    $words     = str_word_count(wp_strip_all_tags($content));
    $read_min  = max(1, (int) ceil($words / 200));
    $date_str  = esc_html(get_the_date('d M Y', $post_id));
    $thumb_url = has_post_thumbnail($post_id) ? get_the_post_thumbnail_url($post_id, 'full') : '';
    $title_esc = esc_attr(get_the_title($post_id));

    $header  = '<div class="cg-article-meta-bar">';
    $header .= '<span class="cg-article-crumb"><a href="' . esc_url(home_url('/')) . '">Beranda</a> / <a href="' . esc_url(home_url('/news/')) . '">Berita</a></span>';
    $header .= '<span class="cg-article-pill">' . $cat_label . '</span>';
    $header .= '<span>' . $date_str . '</span>';
    $header .= '<span>• Danu Septi Adi</span>';
    $header .= '<span>• ' . $read_min . ' min read</span>';
    $header .= '</div>';

    if ($thumb_url) {
        $header .= '<div class="cg-article-hero-wrap"><img src="' . esc_url($thumb_url) . '" alt="' . $title_esc . '" loading="eager" decoding="async" /></div>';
    }

    return $header . $content;
}, 15);

/**
 * Shortcode helper for Reusable Sidebar Template: [compastian_sidebar]
 */
add_shortcode('compastian_sidebar', function () {
    $id = (int) get_option('cg_sidebar_template_id');
    if ($id && class_exists('\Elementor\Plugin')) {
        return \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($id, true);
    }
    return '';
});

/**
 * Shortcode: [compastian_news_grid count="4"]
 * Renders real MySQL WordPress posts with 16:9 WebP Featured Thumbnail, category pill, date, title & excerpt.
 */
add_shortcode('compastian_news_grid', function ($atts) {
    $atts = shortcode_atts(['count' => 4], $atts);
    $q = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => (int) $atts['count'],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    if (!$q->have_posts()) {
        return '<p style="color:#94A3B8;">Belum ada artikel terbaru.</p>';
    }
    $fallback = content_url('/uploads/compastian/cloud-microservices.webp');
    $html = '<div class="cg-news-grid">';
    while ($q->have_posts()) {
        $q->the_post();
        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: $fallback;
        $cats  = get_the_category();
        $cat   = !empty($cats) ? esc_html($cats[0]->name) : 'Insights';
        $date  = esc_html(get_the_date('d M Y'));
        $title = esc_html(get_the_title());
        $link  = esc_url(get_permalink());
        $exc   = esc_html(wp_trim_words(get_the_excerpt() ?: get_the_content(), 22, '…'));
        $html .= '<a class="cg-news-card" href="' . $link . '">';
        $html .= '<div class="cg-news-thumb"><img src="' . esc_url($thumb) . '" alt="' . $title . '" loading="lazy" width="640" height="360"><span class="cg-news-cat">' . $cat . '</span></div>';
        $html .= '<div class="cg-news-body">';
        $html .= '<div class="cg-news-meta">' . $date . '</div>';
        $html .= '<h3 class="cg-news-title">' . $title . '</h3>';
        $html .= '<p class="cg-news-excerpt">' . $exc . '</p>';
        $html .= '<span class="cg-news-more">Baca Artikel →</span>';
        $html .= '</div></a>';
    }
    wp_reset_postdata();
    $html .= '</div>';
    return $html;
});

/**
 * Shortcode: [particles height="380px" count="65" color="#FF6A1A" line_color="#FFB020" distance="125" repel="130" bg="transparent"]
 * Renders a connected-particles HTML5 canvas that repels away from the cursor
 * and pauses automatically when off-screen or when the browser tab is hidden.
 */
add_shortcode('particles', function ($atts) {
    static $instance = 0;
    $instance++;
    $atts = shortcode_atts([
        'height'   => '380px',
        'count'    => 65,
        'color'    => '#FF6A1A',
        'line_color' => '#FFB020',
        'distance' => 125,
        'repel'    => 130,
        'bg'       => 'transparent',
    ], $atts, 'particles');

    $id = 'cg-particles-' . $instance;
    $cfg = wp_json_encode([
        'count'     => max(10, min(180, (int) $atts['count'])),
        'color'     => sanitize_hex_color($atts['color']) ?: '#FF6A1A',
        'lineColor' => sanitize_hex_color($atts['line_color']) ?: '#FFB020',
        'distance'  => max(40, (int) $atts['distance']),
        'repel'     => max(30, (int) $atts['repel']),
    ]);

    $height = esc_attr($atts['height']);
    $bg     = esc_attr($atts['bg']);

    ob_start();
    ?>
    <div id="<?php echo esc_attr($id); ?>" class="cg-particles-wrap" style="position:relative;width:100%;height:<?php echo $height; ?>;background:<?php echo $bg; ?>;overflow:hidden;">
      <canvas style="display:block;width:100%;height:100%;"></canvas>
    </div>
    <script>
      (function () {
        var wrap = document.getElementById(<?php echo wp_json_encode($id); ?>);
        if (!wrap) return;
        var canvas = wrap.querySelector('canvas');
        var ctx = canvas.getContext('2d');
        var cfg = <?php echo $cfg; ?>;
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function hexToRgb(hex) {
          hex = hex.replace('#', '');
          if (hex.length === 3) hex = hex.split('').map(function (c) { return c + c; }).join('');
          var n = parseInt(hex, 16);
          return [(n >> 16) & 255, (n >> 8) & 255, n & 255].join(',');
        }
        var dotRgb = hexToRgb(cfg.color);
        var lineRgb = hexToRgb(cfg.lineColor);

        var w = 0, h = 0, dpr = 1;
        var particles = [];
        var mouse = { x: -9999, y: -9999, active: false };
        var rafId = null;
        var inView = true;
        var tabVisible = !document.hidden;

        function initParticles() {
          particles = [];
          for (var i = 0; i < cfg.count; i++) {
            particles.push({
              x: Math.random() * w,
              y: Math.random() * h,
              vx: (Math.random() - 0.5) * 0.65,
              vy: (Math.random() - 0.5) * 0.65,
              r: 1.5 + Math.random() * 2.2
            });
          }
        }

        function resize() {
          var rect = wrap.getBoundingClientRect();
          w = Math.max(1, rect.width);
          h = Math.max(1, rect.height);
          dpr = Math.min(window.devicePixelRatio || 1, 2);
          canvas.width = Math.round(w * dpr);
          canvas.height = Math.round(h * dpr);
          ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
          if (!particles.length) initParticles();
        }

        function drawFrame() {
          ctx.clearRect(0, 0, w, h);
          var distSq = cfg.distance * cfg.distance;
          var repelSq = cfg.repel * cfg.repel;

          for (var i = 0; i < particles.length; i++) {
            var p = particles[i];
            if (!reduced) {
              if (mouse.active) {
                var mdx = p.x - mouse.x;
                var mdy = p.y - mouse.y;
                var md2 = mdx * mdx + mdy * mdy;
                if (md2 > 0 && md2 < repelSq) {
                  var md = Math.sqrt(md2);
                  var force = (cfg.repel - md) / cfg.repel;
                  p.vx += (mdx / md) * force * 0.65;
                  p.vy += (mdy / md) * force * 0.65;
                }
              }
              p.vx *= 0.985;
              p.vy *= 0.985;
              p.x += p.vx;
              p.y += p.vy;
              if (p.x < 0) { p.x = 0; p.vx *= -1; }
              else if (p.x > w) { p.x = w; p.vx *= -1; }
              if (p.y < 0) { p.y = 0; p.vy *= -1; }
              else if (p.y > h) { p.y = h; p.vy *= -1; }
            }

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(' + dotRgb + ', 0.85)';
            ctx.fill();

            for (var j = i + 1; j < particles.length; j++) {
              var q = particles[j];
              var dx = p.x - q.x;
              var dy = p.y - q.y;
              var d2 = dx * dx + dy * dy;
              if (d2 < distSq) {
                var alpha = (1 - Math.sqrt(d2) / cfg.distance) * 0.42;
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                ctx.lineTo(q.x, q.y);
                ctx.strokeStyle = 'rgba(' + lineRgb + ',' + alpha.toFixed(3) + ')';
                ctx.lineWidth = 1;
                ctx.stroke();
              }
            }
          }
        }

        function loop() {
          if (!inView || !tabVisible) { rafId = null; return; }
          drawFrame();
          if (!reduced) rafId = requestAnimationFrame(loop);
        }

        function syncRun() {
          if (inView && tabVisible) {
            if (!rafId) loop();
          } else if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
          }
        }

        wrap.addEventListener('mousemove', function (e) {
          var rect = wrap.getBoundingClientRect();
          mouse.x = e.clientX - rect.left;
          mouse.y = e.clientY - rect.top;
          mouse.active = true;
        });
        wrap.addEventListener('mouseleave', function () { mouse.active = false; });

        if ('IntersectionObserver' in window) {
          new IntersectionObserver(function (entries) {
            inView = entries[0].isIntersecting;
            syncRun();
          }, { threshold: 0.01 }).observe(wrap);
        }
        document.addEventListener('visibilitychange', function () {
          tabVisible = !document.hidden;
          syncRun();
        });
        if ('ResizeObserver' in window) {
          new ResizeObserver(resize).observe(wrap);
        } else {
          window.addEventListener('resize', resize);
        }

        resize();
        drawFrame();
        syncRun();
      })();
    </script>
    <?php
    return ob_get_clean();
});

/**
 * Mark active navigation link automatically as frozen ice-cube state
 */
add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
    <script>
      (function () {
        var norm = function (p) { return (p || '/').replace(/\/+$/, '') || '/'; };
        var current = norm(window.location.pathname);
        document.querySelectorAll('.cg-nav-inline a').forEach(function (a) {
          var target = norm(new URL(a.getAttribute('href'), window.location.origin).pathname);
          if (target === current) {
            a.classList.add('is-active');
            a.setAttribute('aria-current', 'page');
          }
          a.addEventListener('mouseenter', function () {
            var rect = a.getBoundingClientRect();
            var isIce = a.classList.contains('is-active');
            var count = isIce ? 7 : 12;
            for (var i = 0; i < count; i++) {
              (function (idx) {
                var d = document.createElement('span');
                d.className = 'cg-droplet' + (isIce ? ' ice' : '');
                var size = 3 + Math.random() * 6.5;
                d.style.width = size + 'px';
                d.style.height = (size * (0.85 + Math.random() * 0.35)) + 'px';
                var startX = rect.left + Math.random() * rect.width;
                var startY = rect.top + rect.height * (0.25 + Math.random() * 0.55);
                d.style.left = startX + 'px';
                d.style.top = startY + 'px';
                document.body.appendChild(d);
                var dx = (Math.random() - 0.5) * 44;
                var dy = -14 - Math.random() * 24;
                var fall = dy + 28 + Math.random() * 22;
                var dur = 520 + Math.random() * 380;
                d.animate([
                  { transform: 'translate(-50%, -50%) scale(0.25)', opacity: 0 },
                  { transform: 'translate(calc(-50% + ' + (dx * 0.55) + 'px), calc(-50% + ' + dy + 'px)) scale(1.1)', opacity: 0.96, offset: 0.32 },
                  { transform: 'translate(calc(-50% + ' + dx + 'px), calc(-50% + ' + fall + 'px)) scale(0.35)', opacity: 0 }
                ], {
                  duration: dur,
                  delay: idx * 24,
                  easing: 'cubic-bezier(0.22, 0.85, 0.35, 1)',
                  fill: 'forwards'
                }).onfinish = function () { d.remove(); };
              })(i);
            }
          });
        });

        // Cursor-tracking spotlight on interactive icon-box cards
        document.querySelectorAll('.elementor-widget-icon-box .elementor-widget-container').forEach(function (card) {
          card.addEventListener('mousemove', function (e) {
            var r = card.getBoundingClientRect();
            card.style.setProperty('--cg-mx', (e.clientX - r.left) + 'px');
            card.style.setProperty('--cg-my', (e.clientY - r.top) + 'px');
          });
        });

        // Smooth scroll-reveal for main Elementor sections (skip hero section index 0)
        var secs = document.querySelectorAll('.elementor-location-single .elementor-top-section, main .elementor-top-section, .elementor > .elementor-top-section');
        if ('IntersectionObserver' in window && secs.length) {
          var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
              if (en.isIntersecting) {
                en.target.classList.add('is-visible');
                io.unobserve(en.target);
              }
            });
          }, { threshold: 0.08 });
          secs.forEach(function (sec, idx) {
            if (idx === 0 || sec.classList.contains('cg-sticky-header')) return;
            sec.classList.add('cg-reveal');
            io.observe(sec);
          });
        }

        // ==================== BILINGUAL ID <-> EN (TEXT-NODE TREEWALKER) ====================
        // Uses WeakMap + TreeWalker(SHOW_TEXT) so EVERY text node (even inside nested spans/icons/cards/options)
        // switches cleanly in BOTH directions (ID -> EN and EN -> ID) with zero drift.
        var enDict = {
          // Nav, Header & Footer
          'Home': 'Home', 'Beranda': 'Home',
          'Tentang': 'About', 'About': 'About',
          'Visi': 'Vision', 'Vision': 'Vision',
          'Layanan': 'Services', 'Services': 'Services',
          'Produk': 'Products', 'Products': 'Products',
          'Berita': 'News', 'News': 'News',
          'Karier': 'Careers', 'Careers': 'Careers',
          'Hubungi Kami': 'Contact Us', 'Contact Us': 'Contact Us',
          'Company': 'Company', 'Perusahaan': 'Company',
          'Ecosystem': 'Ecosystem', 'Ekosistem': 'Ecosystem',
          'Contact': 'Contact', 'Kontak': 'Contact',
          'About Us': 'About Us', 'Tentang Kami': 'About Us',
          'Vision & Mission': 'Vision & Mission', 'Visi & Misi': 'Vision & Mission',
          'News & Insights': 'News & Insights', 'Berita & Wawasan': 'News & Insights',
          'Mulai Kemitraan': 'Start Partnership',
          'Quick Navigation': 'Quick Navigation', 'Navigasi Cepat': 'Quick Navigation',
          'Open Careers': 'Open Careers', 'Lowongan Karier': 'Open Careers',
          'Contact & Partnership': 'Contact & Partnership', 'Kontak & Kemitraan': 'Contact & Partnership',
          'Need a Demo?': 'Need a Demo?', 'Butuh Demo?': 'Need a Demo?',
          'Book Call': 'Book Call', 'Jadwalkan Panggilan': 'Book Call',
          'Privacy': 'Privacy', 'Privasi': 'Privacy',
          'Security': 'Security', 'Keamanan': 'Security',
          'API Status': 'API Status', 'Status API': 'API Status',
          'Skip to content': 'Skip to content',
          'All rights reserved': 'All rights reserved',
          '© 2026 Compastian Group. All rights reserved. Built with WordPress + Elementor + PRO Elements.': '© 2026 Compastian Group. All rights reserved. Built with WordPress + Elementor + PRO Elements.',
          'Jakarta, Indonesia': 'Surabaya, Indonesia',
          'SLA Response < 24 Jam': 'SLA Response < 24 Hours',
          'partnership@compastian.local • Response SLA < 24 jam kerja.': 'partnership@compastian.local • Response SLA < 24 business hours.',

          // Eyebrows & Section Headings
          'TENTANG KAMI': 'ABOUT US',
          'TENTANG COMPASTIAN GROUP': 'ABOUT COMPASTIAN GROUP',
          'FOUNDER & ENGINEER': 'FOUNDER & ENGINEER',
          'FOUNDER • COMPASTIAN GROUP': 'FOUNDER • COMPASTIAN GROUP',
          'KENAPA HARUS SATU PAYUNG?': 'WHY ONE UMBRELLA?',
          'PRODUK & APLIKASI': 'PRODUCTS & APPLICATIONS',
          'KONTAK & KEMITRAAN': 'CONTACT & PARTNERSHIP',
          'KARIER': 'CAREERS',
          'ALUR IMPLEMENTASI': 'DELIVERY WORKFLOW',
          'MARKETPLACE & COMMERCE': 'MARKETPLACE & COMMERCE',
          'MARKETPLACE ECOSYSTEM & AI ANALYTICS': 'MARKETPLACE ECOSYSTEM & AI ANALYTICS',
          'INFRASTRUKTUR & REALTIME': 'INFRASTRUCTURE & REALTIME',
          'OPEN SOURCE CATALOG': 'OPEN SOURCE CATALOG',
          'OUR SERVICES': 'OUR SERVICES',
          'NEWS & INSIGHTS': 'NEWS & INSIGHTS',
          'CAREERS AT COMPASTIAN': 'CAREERS AT COMPASTIAN',
          'CONTACT & PARTNERSHIP': 'CONTACT & PARTNERSHIP',
          'Membangun Ekosistem Digital Enterprise yang Terukur dan Cerdas': 'Building Scalable & Intelligent Enterprise Digital Ecosystems',
          'Satu Perusahaan. Satu Arsitektur Digital Terpadu.': 'One Company. One Unified Digital Architecture.',
          'Katalog Cepat, Pencarian Akurat & Checkout Transaksional': 'Fast Catalog, Accurate Search & Transactional Checkout',
          'Polyglot Database & Pemrosesan Event Realtime': 'Polyglot Databases & Realtime Event Streaming',
          'Kapabilitas Utama': 'Core Capabilities',
          'Berita & Proyek Terbaru': 'Latest News & Projects',
          'Pertanyaan Umum': 'Frequently Asked Questions',
          'Siap Bermitra dengan Compastian Group?': 'Ready to Partner With Compastian Group?',
          'Seluruh Lini Bisnis, Layanan & Inovasi Digital Perusahaan': 'All Business Lines, Services & Digital Innovations',
          'Satu Payung untuk Semua Usaha, Layanan & Aplikasi yang Kami Bangun': 'One Umbrella for Every Venture, Service & Application',
          'Satu Payung untuk Seluruh Lini Bisnis, Layanan & Inovasi Digital Perusahaan': 'One Umbrella for All Business Lines, Services & Digital Innovations',
          'Merapikan Proyek Klien, Usaha & Riset Teknologi di Satu Tempat': 'Organizing Client Work, Ventures & R&D Under One Roof',
          'Merapikan Solusi Klien, Produk & R&D di Satu Tempat': 'Organizing Client Solutions, Products & R&D Under One Roof',
          'Apa Saja yang Dinaungi Compastian Group?': 'What Compastian Group Manages',
          'Beberapa Aplikasi Gratis yang Sudah Rilis': 'Featured Free Applications',
          'Punya Ide Website, Aplikasi, atau Bot Telegram?': 'Have a Website, App, or Telegram Bot Idea?',
          'Rekayasa Sistem Enterprise & Marketplace End-to-End': 'End-to-End Enterprise & Marketplace Engineering',
          'Artikel Teknis & Pembaruan Ekosistem': 'Engineering Stories & Ecosystem Updates',
          'Produk Nyata dari Compastian Group': 'Real Products by Compastian Group',
          'Aplikasi Gratis & Open Source': 'Free & Open-Source Apps',
          'Produk Digital & Pemesanan Kustom': 'Digital Products & Custom Builds',
          'Bangun Sistem Polyglot Nyata Bersama Kami': 'Build Real Polyglot Systems With Us',
          'Posisi Terbuka (6 Role)': 'Open Positions (6 Roles)',
          'Kirim Pesan kepada Kami': 'Send Us a Message',
          'Kirim Lamaran Singkat': 'Quick Application',
          'Perbandingan Modul Produk': 'Product Module Comparison',
          '4 Tahap Implementasi Terukur': '4 Measurable Delivery Stages',
          'Ingin Demo Langsung?': 'Want a Live Demo?',
          'Siap Memulai Proyek Bersama Kami?': 'Ready to Start a Project With Us?',
          'Arsitektur Nyata yang Berjalan, Bukan Sekadar Diagram': 'Real Working Architecture, Not Just Diagrams',
          'Visi Kami': 'Our Vision', 'Misi Kami': 'Our Mission', 'Visi & Misi Kami': 'Our Vision & Mission',

          // Counters & Stats
          'Repository Independen': 'Independent Repositories',
          'Microservices Terkelola': 'Managed Microservices',
          'Database Open-Source': 'Open-Source Databases',
          'Stack Bebas Lisensi': 'License-Free Stack',
          'Lini Layanan Utama': 'Core Service Lines',
          'Target Uptime API': 'Target API Uptime',
          'Waktu Respons SLA': 'SLA Response Time',
          'Lini Usaha & Layanan': 'Business Lines & Services',
          'Aplikasi & Produk Rilis': 'Released Apps & Products',
          'Proyek Publik Open Source': 'Public Open-Source Projects',
          'Tersertifikasi BNSP': 'BNSP Certified',

          // Services, Products, Cards & Buttons
          'Pembuatan Website': 'Website Engineering',
          'Aplikasi Web & Mobile': 'Web & Mobile Apps',
          'Bot Telegram & Otomatisasi': 'Telegram Bots & Automation',
          'Aplikasi Desktop': 'Desktop Applications',
          'Produk Digital': 'Digital Products',
          'Aplikasi Gratis untuk Publik': 'Free Public Applications',
          'Jelajahi Layanan': 'Explore Services',
          'Lihat Produk': 'View Products',
          'Lihat Semua Artikel': 'View All Articles',
          'Lihat Semua Proyek': 'View All Projects',
          'Lihat Portofolio Founder': 'View Founder Portfolio',
          'Lihat Posisi Terbuka': 'View Open Roles',
          'Tentang Compastian Group': 'About Compastian Group',
          'Hubungi Tim Kami': 'Contact Our Team',
          'Diskusikan Kebutuhan Anda': 'Discuss Your Requirements',
          'Konsultasi Sekarang': 'Book Consultation',
          'Jadwalkan Demo': 'Schedule a Demo',
          'Kirim Lamaran': 'Submit Application',
          'Kirim Pesan': 'Send Message',
          'Buka Produk ↗': 'Open Product ↗',
          'Detail Artikel →': 'Read Article →',
          'Baca Artikel →': 'Read Article →',
          'Lamar Posisi →': 'Apply Now →',
          'Buka Website D-Slim': 'Open D-Slim Website',
          'Lihat Kode Sumber di GitHub →': 'View Source Code on GitHub →',
          'GitHub Profile ↗': 'GitHub Profile ↗',
          'Discovery & ADR:': 'Discovery & ADR:',
          'Foundation & Security:': 'Foundation & Security:',
          'Build & Integration:': 'Build & Integration:',
          'Observe & Scale:': 'Observe & Scale:',
          'Implementasi ERP & CRM': 'ERP & CRM Implementation',
          'Kemitraan Marketplace': 'Marketplace Partnership',
          'Karier / Lainnya': 'Careers / Other',
          'Direct Email': 'Direct Email',
          'Enterprise Inquiry': 'Enterprise Inquiry',
          'Marketplace Partnership': 'Marketplace Partnership',
          'Remote-First': 'Remote-First',
          'Modern Tech Stack': 'Modern Tech Stack',
          'Learning Budget': 'Learning Budget',
          'Health & Wellness': 'Health & Wellness',

          // Form Labels & Tables
          'Nama Lengkap': 'Full Name',
          'Nama / Perusahaan': 'Name / Company',
          'Email Bisnis': 'Business Email',
          'Posisi': 'Position',
          'Topik': 'Topic',
          'Pesan': 'Message',
          'Link GitHub / Portofolio': 'GitHub / Portfolio Link',
          'Tech Stack': 'Tech Stack', 'Database': 'Database', 'Lisensi': 'License', 'Open Source': 'Open Source',

          // About Page Content
          'Compastian Group adalah wadah yang menaungi seluruh pekerjaan, layanan pembuatan aplikasi, produk digital, hingga aplikasi gratis untuk publik di bawah pengelolaan resmi Compastian Group.': 'Compastian Group is the unified organization housing custom application services, digital products, and free public applications under official Compastian Group management.',
          'Mulai dari jasa pembuatan aplikasi untuk klien, penjualan produk digital, unit proyek fleksibel, sampai aplikasi gratis yang bisa dipakai siapa saja.': 'From custom client applications and digital products to flexible project units and free public apps.',
          'Mulai dari jasa pembuatan aplikasi untuk klien, penjualan produk digital, pekerjaan sampingan, sampai aplikasi gratis yang bisa dipakai siapa saja.': 'From custom client applications and digital products to flexible project units and free public apps.',
          'Sebelumnya proyek jasa, eksperimen pribadi, dan aplikasi gratis tersebar di banyak akun dan folder tanpa rumah yang jelas. Compastian Group hadir untuk menyatukan identitas, dokumentasi, dan standar teknisnya supaya lebih rapi dan mudah dikenal.': 'Previously, client services, R&D experiments, and free apps were scattered across separate accounts. Compastian Group unifies their identity, documentation, and engineering standards under one roof.',
          'Prinsipnya tetap sederhana: aplikasi harus cepat, hemat sumber daya, dan benar-benar terpakai oleh penggunanya.': 'Our principle stays simple: software should be fast, lightweight, and genuinely useful.',
          'Fokus utama berada pada performa ringan, keamanan yang rapi, otomatisasi alur kerja, dan ekosistem teknologi open-source.': 'Our core focus is lightweight performance, clean security, workflow automation, and open-source ecosystems.',
          'Membangun dan mengelola berbagai layanan digital di bawah payung': 'Building and operating digital services under',
          ': mulai dari website, aplikasi web & mobile, bot Telegram, desktop app, produk digital, hingga aplikasi gratis untuk pengguna umum seperti': ': spanning websites, web & mobile apps, Telegram bots, desktop apps, digital products, and free public utilities like',
          'Company profile, landing page, sistem informasi, toko online, dan optimasi SEO.': 'Company profiles, landing pages, information systems, online stores, and SEO optimization.',
          'Aplikasi Android (Kotlin / React Native Expo), dashboard admin, dan portal pelanggan.': 'Android apps (Kotlin / React Native Expo), admin dashboards, and customer portals.',
          'Bot layanan otomatis, webhook pipelines, scraping, Selenium, dan Puppeteer.': 'Automated service bots, webhook pipelines, scraping, Selenium, and Puppeteer.',
          'Tool produktivitas dan utilitas desktop ringan untuk kebutuhan kerja harian.': 'Lightweight desktop productivity tools and utilities for daily workflows.',
          'Penjualan produk digital seperti utilitas game, template web, dan tool kustom.': 'Digital products including game utilities, web templates, and custom tools.',
          'Berbagi aplikasi ringan bebas iklan seperti TVKu, D-Slim, Ketuk2x, dan Classic Project Web.': 'Lightweight ad-free apps such as TVKu, D-Slim, Ketuk2x, and Classic Project Web.',
          'Langsung ngobrol lewat halaman kontak atau kunjungi portofolio pribadi di danuseptiadi.my.id.': 'Reach out via the contact page or visit the founder portfolio at danuseptiadi.my.id.',
          'Surabaya, Indonesia • BNSP Certified Developer': 'Surabaya, Indonesia • BNSP Certified Developer',
          'Fullstack Developer, Rust & Automation Engineer • Surabaya, Indonesia • BNSP Certified': 'Fullstack Developer, Rust & Automation Engineer • Surabaya, Indonesia • BNSP Certified',
          ', dan': ', and',

          // Home Page Content
          'Compastian Group menyatukan Marketplace multi-modul, ERP, CRM, Commerce Engine, Realtime Streaming, dan AI Analytics di atas': 'Compastian Group unifies multi-module Marketplace, ERP, CRM, Commerce Engine, Realtime Streaming, and AI Analytics across',
          '19 microservices open-source': '19 open-source microservices',
          '6 database gratis': '6 free databases',
          'Setiap microservice berjalan terisolasi (': 'Each microservice runs in isolation (',
          '1 proses = 1 container': '1 process = 1 container',
          ') di belakang Kong API Gateway & Traefik, lengkap dengan segmentasi jaringan zero-trust dan observability terpusat.': ') behind Kong API Gateway & Traefik, with zero-trust network segmentation and centralized observability.',
          '(Go Gin), katalog dinamis': '(Go Gin), dynamic catalog',
          ', serta transaksi ACID Order, Inventory & Billing berbasis': ', plus ACID Order, Inventory & Billing transactions on',
          'terhubung ke pencarian': 'connected to',
          'mendistribusikan event bisnis ke': 'distributes business events to',
          'untuk diproses ke': 'to be processed into',
          '(OLAP AI Analytics) dan didorong live ke dashboard via WebSocket.': '(OLAP AI Analytics) and pushed live to dashboards via WebSocket.',
          'Unified Digital Enterprise Ecosystem — Marketplace, ERP, CRM, Realtime Streaming, dan AI Analytics berbasis 19 microservices open-source & 6 database gratis.': 'Unified Digital Enterprise Ecosystem — Marketplace, ERP, CRM, Realtime Streaming, and AI Analytics powered by 19 open-source microservices & 6 free databases.',
          'Next.js, NestJS + MongoDB, Spring Boot.': 'Next.js, NestJS + MongoDB, Spring Boot.',
          'FastAPI + ClickHouse untuk prediksi & rekomendasi.': 'FastAPI + ClickHouse for forecasting & recommendations.',
          'Laravel 12 + Keycloak OIDC terpusat.': 'Centralized Laravel 12 + Keycloak OIDC.',
          'Go Gin, Rust Tokio, & ASP.NET Core 10.': 'Go Gin, Rust Tokio, & ASP.NET Core 10.',
          'Apakah seluruh teknologi yang digunakan gratis & open-source?': 'Are all technologies used free & open-source?',
          'Mengapa gambar dikonversi ke WebP?': 'Why are images converted to WebP?',
          'Apakah semua halaman & artikel tersimpan di database?': 'Are all pages & articles stored in the database?',
          'Ya. PostgreSQL, MySQL, MongoDB, Redis, Elasticsearch, ClickHouse, RabbitMQ, Traefik, Kong OSS, Keycloak, dan semua framework memakai edisi open-source / gratis.': 'Yes. PostgreSQL, MySQL, MongoDB, Redis, Elasticsearch, ClickHouse, RabbitMQ, Traefik, Kong OSS, Keycloak, and every framework run on free/open-source editions.',
          'Format WebP memangkas ukuran file 72%–91% dibanding JPG/PNG sehingga loading halaman jauh lebih ringan dan ramah Core Web Vitals / SEO.': 'WebP cuts image sizes by 72%–91% compared to JPG/PNG for faster loading and better Core Web Vitals / SEO.',
          'Ya. Seluruh halaman Elementor, template Header/Footer/Sidebar, media WebP, dan artikel berita tersimpan penuh di MySQL (': 'Yes. All Elementor pages, Header/Footer/Sidebar templates, WebP media, and news articles are stored directly in MySQL (',

          // Services Page Content
          'Dari integrasi ERP inti hingga pipeline AI Analytics real-time — dirancang modular, open-source, dan siap produksi.': 'From core ERP integration to real-time AI Analytics pipelines — modular, open-source, and production-ready.',
          'Implementasi Identity, Organization, HR, CRM, dan Administration berbasis Laravel 12 + Keycloak OIDC.': 'Identity, Organization, HR, CRM, and Administration built on Laravel 12 + Keycloak OIDC.',
          'Katalog multi-vendor NestJS + MongoDB, checkout ACID Order/Inventory/Billing dengan Spring Boot.': 'Multi-vendor NestJS + MongoDB catalog with ACID Order/Inventory/Billing checkout on Spring Boot.',
          'Demand forecasting, rekomendasi produk, anomaly/fraud detection dengan FastAPI + ClickHouse.': 'Demand forecasting, product recommendations, and anomaly/fraud detection with FastAPI + ClickHouse.',
          'Full-text Elasticsearch search, HMAC webhook verification, dan adapter logistik (Go Gin).': 'Full-text Elasticsearch search, HMAC webhook verification, and logistics adapters (Go Gin).',
          'RabbitMQ consumer throughput tinggi & live WebSocket order tracking berbasis Rust Tokio.': 'High-throughput RabbitMQ consumers & live WebSocket order tracking on Rust Tokio.',
          'Ekspor laporan settlement, pajak, dan audit dokumen PDF/CSV berbasis ASP.NET Core 10.': 'Settlement, tax, and PDF/CSV audit report exports built on ASP.NET Core 10.',
          'Ceritakan kebutuhan sistem Anda — tim kami akan merespons dalam < 24 jam kerja.': 'Tell us about your system needs — our team will respond within 24 business hours.',
          'pemetaan bounded context, kontrak OpenAPI/AsyncAPI, dan kepemilikan DB.': 'bounded context mapping, OpenAPI/AsyncAPI contracts, and DB ownership.',
          'Docker multi-container, Kong/Traefik, Keycloak OIDC, CI/CD.': 'multi-container Docker, Kong/Traefik, Keycloak OIDC, and CI/CD.',
          'pengembangan per service, unit/integration testing, & RabbitMQ events.': 'per-service implementation, unit/integration testing, and RabbitMQ events.',
          'Prometheus, Grafana, Loki, backup drill, dan readiness production.': 'Prometheus, Grafana, Loki, backup drills, and production readiness.',

          // Products Page Content
          'Kumpulan aplikasi gratis, utilitas Android, dan proyek open-source yang sudah dirilis dan dapat langsung digunakan, ditambah layanan & produk digital kustom.': 'A collection of free applications, Android utilities, and open-source projects ready to use, alongside custom digital products and services.',
          'Selain aplikasi gratis di atas, kami juga menyediakan jasa pembuatan website, aplikasi web/mobile, bot Telegram, desktop app, dan produk digital sesuai kebutuhan.': 'Beyond our free apps, we provide website engineering, web/mobile applications, Telegram bots, desktop apps, and tailored digital products.',
          'Aplikasi streaming TV Indonesia super ringan (1,41 MB) untuk STB RAM 1 GB & Android TV. Langsung fullscreen, bebas iklan.': 'Ultra-lightweight Indonesian TV streaming app (1.41 MB) for 1 GB RAM STBs & Android TV. Instant fullscreen, ad-free.',
          'Kompres foto, video, PDF, Office & ZIP langsung di HP (2,01 GB → 450 MB, hemat 78,1%). Gratis & bebas iklan.': 'Compress photos, videos, PDFs, Office docs & ZIPs locally on your phone (2.01 GB → 450 MB, 78.1% saved). Free & ad-free.',
          'Nyalakan & matikan layar tanpa tombol power (36,4 KB). Tanpa root, bebas iklan, aman bersama mobile banking.': 'Turn your screen on & off without the power button (36.4 KB). No root, ad-free, safe with mobile banking.',
          'Catatan keuangan offline-first dengan multi-mata uang, kalkulator kurs, dan FX Radar XAUUSD.': 'Offline-first finance tracker with multi-currency support, exchange calculator, and XAUUSD FX Radar.',
          'Antarmuka visual untuk merangkai pipeline tugas & otomatisasi modular langsung di browser.': 'Visual interface to build modular task pipelines & automation workflows directly in the browser.',
          'Katalog & showcase terpadu untuk berbagai inisiatif emulasi retro.': 'Unified catalog & showcase for retro emulation initiatives.',

          // Careers Page Content
          'Kami mencari engineer yang suka membangun arsitektur nyata, rapi, dan terukur di lingkungan remote-friendly.': 'We seek engineers who enjoy building real, clean, scalable systems in a remote-friendly environment.',
          'Kerja fleksibel lintas kota dengan komunikasi asinkron yang jelas.': 'Flexible cross-city remote work with clear async communication.',
          'Pengalaman langsung dengan Go, Rust, Java 21, .NET 10, & AI.': 'Hands-on experience with Go, Rust, Java 21, .NET 10, & AI.',
          'Dukungan sertifikasi, buku teknis, dan kontribusi open-source.': 'Support for certifications, technical books, and open-source work.',
          'Asuransi kesehatan & cuti tahunan yang layak.': 'Health insurance & generous annual leave.',
          'Bangun integration gateway HMAC, search API Elasticsearch, dan event processor RabbitMQ berlatensi rendah.': 'Build HMAC integration gateways, Elasticsearch search APIs, and low-latency RabbitMQ event processors.',
          'Kelola transaksi Order, Inventory locking, dan Billing dengan PostgreSQL, MySQL, serta pola Saga.': 'Manage Order transactions, Inventory locking, and Billing with PostgreSQL, MySQL, and Saga patterns.',
          'Kembangkan Identity, HR, CRM API di Laravel 12 serta storefront Next.js 16 dan dashboard React.': 'Develop Identity, HR, and CRM APIs in Laravel 12 alongside Next.js 16 storefront and React dashboard.',
          'Rancang pipeline forecasting, rekomendasi produk, dan deteksi anomali transaksi marketplace.': 'Design forecasting pipelines, product recommendations, and marketplace anomaly detection.',
          'Bangun API reporting, ekspor dokumen PDF/CSV, dan audit kepatuhan di atas PostgreSQL.': 'Build reporting APIs, PDF/CSV exports, and compliance audits on PostgreSQL.',
          'Kelola multi-container Docker, Kong, Traefik, Keycloak OIDC, Prometheus, Grafana & Loki.': 'Manage multi-container Docker, Kong, Traefik, Keycloak OIDC, Prometheus, Grafana & Loki.',

          // Contact Page Content
          'Hubungi kami untuk kemitraan marketplace, implementasi ERP, atau kolaborasi AI Analytics.': 'Contact us for marketplace partnerships, ERP implementations, or AI Analytics collaboration.',
          'Hubungi tim Compastian Group untuk kemitraan marketplace, implementasi ERP, maupun kolaborasi teknologi.': 'Contact the Compastian Group team for marketplace partnerships, ERP implementations, or technology collaboration.',
          'Onboarding seller, integrasi katalog, dan kemitraan ekosistem.': 'Seller onboarding, catalog integration, and ecosystem partnerships.',
          'Implementasi ERP, HR, CRM, dan AI Analytics kustom.': 'Custom ERP, HR, CRM, and AI Analytics implementations.',
          'Diskusikan arsitektur Marketplace & AI Analytics bersama tim kami.': 'Discuss Marketplace & AI Analytics architecture with our team.',

          // News & Article Content
          'Artikel teknis, pembaruan arsitektur, dan studi kasus dari tim Compastian Group.': 'Technical articles, architecture updates, and case studies from Compastian Group.',
          'Kumpulan artikel arsitektur microservices, polyglot database, marketplace commerce, dan AI analytics.': 'Technical articles on microservices architecture, polyglot databases, marketplace commerce, and AI analytics.',
          'D-Slim: Kompres Foto, Video, dan Dokumen Langsung di HP Tanpa Server': 'D-Slim: Compress Photos, Videos, and Documents Offline on Android',
          'Di pengujian langsung, file 2,01 GB turun jadi 450,93 MB (hemat 78,1%). Semua proses jalan di HP Android, gratis, dan bebas iklan.': 'In real-world tests, 2.01 GB shrunk to 450.93 MB (78.1% saved). Processed locally on Android, free and ad-free.',
          'TVKu: Aplikasi Streaming TV Indonesia 1,41 MB untuk Android TV dan STB': 'TVKu: 1.41 MB Indonesian TV Streaming App for Android TV & STB',
          'Dirancang khusus untuk STB RAM 1 GB dan Android TV. Langsung fullscreen, pindah channel pakai CH+/CH- seperti TV biasa, dan tanpa iklan.': 'Built for 1 GB RAM STBs and Android TV. Instant fullscreen, CH+/CH- channel switching, and completely ad-free.',
          'Ketuk2x: Nyalakan dan Matikan Layar Tanpa Tombol Power (Hanya 36,4 KB)': 'Ketuk2x: Wake and Lock Your Screen Without the Power Button (36.4 KB)',
          'Ukurannya 36,4 KB, tidak butuh root, bebas iklan, dan aman dipakai bareng aplikasi mobile banking.': 'Only 36.4 KB, no root required, ad-free, and safe to use alongside mobile banking apps.',
          'MyNotes: Catatan Keuangan Offline Multi-Mata Uang dengan React Native dan SQLite': 'MyNotes: Offline Multi-Currency Finance Tracker with React Native & SQLite',
          'Aplikasi offline-first pakai React Native (Expo) dan SQLite untuk catat pengeluaran, kalkulator kurs, dan FX Radar XAUUSD.': 'Offline-first app built with React Native (Expo) and SQLite for expense tracking, FX conversion, and XAUUSD FX Radar.',
          'Automation Builder: Antarmuka Visual untuk Merancang Pipeline Tugas': 'Automation Builder: Visual Interface for Designing Task Pipelines',
          'Antarmuka web untuk menyusun alur otomatisasi dan pipeline tugas modular secara visual.': 'Web interface for visually composing automation flows and modular task pipelines.',
          'Classic Project Web: Katalog Inisiatif Emulasi Retro': 'Classic Project Web: Retro Emulation Initiatives Catalog',
          'Halaman katalog dan showcase untuk proyek-proyek emulasi retro dalam satu tempat yang rapi.': 'Clean catalog and showcase for retro emulation projects in one place.',
          'Kebanyakan aplikasi kompres file meminta kita mengunggah foto, video, atau dokumen kantor ke server mereka dulu. Cara itu makan kuota, terasa lambat saat koneksi jelek, dan bikin file pribadi mampir ke komputer orang lain.': 'Most file compressors upload your photos, videos, and office documents to remote servers. That wastes mobile data, slows down on weak connections, and exposes private files.',
          'dibuat supaya semua proses kompresi berjalan di HP sendiri.': 'is built so every compression job runs locally on your phone.',
          'Kenapa tetap offline': 'Why keep it offline',
          'Apa saja yang bisa diperkecil': 'What can be compressed',
          'Siapa yang cocok memakai': 'Who it is built for',
          'Tidak perlu koneksi internet saat memproses file.': 'No internet connection required while processing files.',
          'Dokumen kerja dan foto keluarga tidak pernah keluar dari perangkat.': 'Work documents and family photos never leave your device.',
          'Gratis digunakan tanpa iklan yang mengganggu layar.': 'Completely free with zero intrusive ads.',
          'D-Slim mendukung foto, video, audio, PDF, dokumen Office, dan arsip ZIP dalam satu aplikasi Android. Pada pengujian nyata dengan kumpulan file campuran sebesar': 'D-Slim supports photos, videos, audio, PDFs, Office documents, and ZIP archives in one Android app. In real-world testing with mixed files totaling',
          ', hasil kompresinya turun menjadi': ', output size dropped to',
          '— hemat ruang sekitar': '— saving approximately',
          'Cocok buat pengguna Android dengan ruang penyimpanan terbatas, pelajar yang sering mengirim PDF tugas, atau siapa saja yang ingin merapikan galeri dan folder unduhan tanpa berlangganan aplikasi berbayar.': 'Ideal for Android users with limited storage, students submitting PDFs, or anyone tidying up galleries and downloads without paying for subscriptions.',

          // Misc Connectors
          'dan': 'and',
          'di atas': 'on top of'
        };

        var idDict = {
          // Nav, Header & Footer (EN -> ID)
          'Home': 'Beranda', 'About': 'Tentang', 'Vision': 'Visi', 'Services': 'Layanan',
          'Products': 'Produk', 'News': 'Berita', 'Careers': 'Karier', 'Contact Us': 'Hubungi Kami',
          'Company': 'Perusahaan', 'Ecosystem': 'Ekosistem', 'Contact': 'Kontak',
          'About Us': 'Tentang Kami', 'Vision & Mission': 'Visi & Misi', 'News & Insights': 'Berita & Wawasan',
          'Quick Navigation': 'Navigasi Cepat', 'Open Careers': 'Lowongan Karier',
          'Contact & Partnership': 'Kontak & Kemitraan', 'Need a Demo?': 'Butuh Demo?',
          'Book Call': 'Jadwalkan Panggilan', 'Privacy': 'Privasi', 'Security': 'Keamanan',
          'API Status': 'Status API', 'Skip to content': 'Lompat ke konten',
          'All rights reserved': 'Hak cipta dilindungi',
          '© 2026 Compastian Group. All rights reserved. Built with WordPress + Elementor + PRO Elements.': '© 2026 Compastian Group. Hak cipta dilindungi. Dibangun dengan WordPress + Elementor + PRO Elements.',
          'Jakarta, Indonesia': 'Surabaya, Indonesia',
          'Unified Digital Enterprise Ecosystem': 'Ekosistem Digital Enterprise Terpadu',

          // Eyebrows & Section Headings (EN -> ID)
          'OUR SERVICES': 'LAYANAN KAMI',
          'NEWS & INSIGHTS': 'BERITA & WAWASAN',
          'CAREERS AT COMPASTIAN': 'KARIER DI COMPASTIAN',
          'CONTACT & PARTNERSHIP': 'KONTAK & KEMITRAAN',
          'OPEN SOURCE CATALOG': 'KATALOG OPEN SOURCE',
          'MARKETPLACE ECOSYSTEM & AI ANALYTICS': 'EKOSISTEM MARKETPLACE & ANALITIK AI',
          'FOUNDER & ENGINEER': 'PENDIRI & INSINYUR',
          'FOUNDER • COMPASTIAN GROUP': 'PENDIRI • COMPASTIAN GROUP',
          'Let’s Build Something Impactful Together': 'Mari Bangun Sesuatu yang Berdampak Bersama',
          'Direct Email': 'Email Langsung',
          'Enterprise Inquiry': 'Pertanyaan Enterprise',
          'Marketplace Partnership': 'Kemitraan Marketplace',
          'Remote-First': 'Remote-First (Kerja Jarak Jauh)',
          'Modern Tech Stack': 'Teknologi Modern',
          'Learning Budget': 'Anggaran Belajar',
          'Health & Wellness': 'Kesehatan & Kesejahteraan',
          'Discovery & ADR:': 'Riset & ADR:',
          'Foundation & Security:': 'Fondasi & Keamanan:',
          'Build & Integration:': 'Pengembangan & Integrasi:',
          'Observe & Scale:': 'Observabilitas & Skala:',
          'GitHub Profile ↗': 'Profil GitHub ↗',
          'Open Source': 'Sumber Terbuka',
          'Automation': 'Otomatisasi',
          'Mobile & Finance': 'Mobile & Keuangan',
          'Core Capabilities': 'Kapabilitas Utama',
          'Explore Services': 'Jelajahi Layanan',
          'Start Partnership': 'Mulai Kemitraan',
          'Read Article →': 'Baca Artikel →',
          'Apply Now →': 'Lamar Posisi →',
          'Frequently Asked Questions': 'Pertanyaan Umum',
          'Latest News & Insights': 'Berita & Proyek Terbaru',

          // WordPress Comment Form (EN -> ID)
          'Leave a Reply': 'Tinggalkan Komentar',
          'Your email address will not be published.': 'Alamat email Anda tidak akan dipublikasikan.',
          'Required fields are marked': 'Kolom wajib ditandai',
          'Comment': 'Komentar',
          'Name': 'Nama',
          'Website': 'Situs Web',
          'Save my name, email, and website in this browser for the next time I comment.': 'Simpan nama, email, dan situs web saya di peramban ini untuk komentar berikutnya.',
          'Cancel reply': 'Batalkan balasan',

          // Page Titles (EN -> ID)
          'About Us – Compastian Group': 'Tentang Kami – Compastian Group',
          'Services – Compastian Group': 'Layanan – Compastian Group',
          'Products – Compastian Group': 'Produk – Compastian Group',
          'News & Insights – Compastian Group': 'Berita & Wawasan – Compastian Group',
          'Careers – Compastian Group': 'Karier – Compastian Group',
          'Contact & Partnership – Compastian Group': 'Kontak & Kemitraan – Compastian Group',
          'Compastian Group – Unified Digital Enterprise Ecosystem': 'Compastian Group – Ekosistem Digital Enterprise Terpadu'
        };

        var titleEn = {
          'About Us – Compastian Group': 'About Us – Compastian Group',
          'Services – Compastian Group': 'Services – Compastian Group',
          'Products – Compastian Group': 'Products – Compastian Group',
          'News & Insights – Compastian Group': 'News & Insights – Compastian Group',
          'Careers – Compastian Group': 'Careers – Compastian Group',
          'Contact & Partnership – Compastian Group': 'Contact & Partnership – Compastian Group',
          'Compastian Group – Unified Digital Enterprise Ecosystem': 'Compastian Group – Unified Digital Enterprise Ecosystem',
          'D-Slim: Kompres Foto, Video, dan Dokumen Langsung di HP Tanpa Server – Compastian Group': 'D-Slim: Compress Photos, Videos, and Documents Offline on Android – Compastian Group'
        };

        var placeholderEn = {
          'Nama Anda': 'Your Name',
          'PT Contoh Nusantara': 'Acme Corp',
          'bisnis@perusahaan.com': 'business@company.com',
          'Ceritakan kebutuhan atau pertanyaan Anda...': 'Tell us about your project or inquiry...'
        };

        var origNodes = new WeakMap();
        var origPlaceholders = new WeakMap();
        var origTitle = document.title;
        var saved = new URLSearchParams(window.location.search).get('cg_lang') || localStorage.getItem('cg_lang') || 'id';
        if (saved !== 'en' && saved !== 'id') saved = 'id';

        // Safeguard Elementor counters so hero stats never stay stuck at "0" before scroll/animation
        function hydrateCounters() {
          document.querySelectorAll('.elementor-counter-number[data-to-value]').forEach(function (el) {
            var target = el.getAttribute('data-to-value');
            if (target !== null && target !== '' && (el.textContent.trim() === '0' || el.textContent.trim() === '')) {
              el.textContent = target;
            }
          });
        }
        hydrateCounters();
        setTimeout(hydrateCounters, 250);

        function applyLang(lang) {
          localStorage.setItem('cg_lang', lang);
          document.documentElement.lang = lang;
          document.querySelectorAll('.cg-lang-btn').forEach(function (b) {
            b.classList.toggle('active', b.dataset.lang === lang);
          });
          // Keep document title synchronized
          if (lang === 'en') {
            document.title = titleEn[origTitle] || origTitle;
          } else {
            document.title = idDict[origTitle] || origTitle;
          }
          var map = lang === 'en' ? enDict : idDict;
          var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
            acceptNode: function (node) {
              var parent = node.parentElement;
              if (!parent) return NodeFilter.FILTER_REJECT;
              var tag = parent.tagName;
              if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT' || tag === 'CODE' || tag === 'PRE') {
                return NodeFilter.FILTER_REJECT;
              }
              if (parent.closest('.cg-lang-switch')) return NodeFilter.FILTER_REJECT;
              return node.nodeValue && node.nodeValue.trim().length > 0
                ? NodeFilter.FILTER_ACCEPT
                : NodeFilter.FILTER_SKIP;
            }
          });
          var n;
          while ((n = walker.nextNode())) {
            if (!origNodes.has(n)) origNodes.set(n, n.nodeValue);
            var raw = origNodes.get(n);
            var trimmed = raw.trim();
            if (map[trimmed]) {
              n.nodeValue = raw.replace(trimmed, map[trimmed]);
            } else {
              var out = raw;
              if (lang === 'en') {
                out = out.replace('Compastian Group menyatukan Marketplace multi-modul, ERP, CRM, Commerce Engine, Realtime Streaming, dan AI Analytics di atas', 'Compastian Group unifies multi-module Marketplace, ERP, CRM, Commerce Engine, Realtime Streaming, and AI Analytics across');
                out = out.replace('Setiap perubahan order dan aktivitas pengguna mengalir sebagai event ke RabbitMQ, dikonsumsi oleh Rust Tokio Event Processor, dan disimpan secara batch di ClickHouse. FastAPI kemudian menyajikan endpoint AI inference & KPI real-time.', 'Every order change and user event flows into RabbitMQ, is processed by Rust Tokio, and stored in ClickHouse so FastAPI can serve real-time AI inference & KPIs.');
                out = out.replace('dan AI Analytics berbasis 19 microservices open-source & 6 database gratis.', 'and AI Analytics powered by 19 open-source microservices & 6 free databases.');
                out = out.replace('hemat ruang sekitar', 'saving approximately');
                out = out.replace('Jakarta, Indonesia', 'Surabaya, Indonesia');
                out = out.replace('Response SLA < 24 jam kerja.', 'Response SLA < 24 business hours.');
              } else {
                out = out.replace('All rights reserved.', 'Hak cipta dilindungi.');
                out = out.replace('Built with WordPress + Elementor + PRO Elements.', 'Dibangun dengan WordPress + Elementor + PRO Elements.');
                out = out.replace('Jakarta, Indonesia', 'Surabaya, Indonesia');
              }
              n.nodeValue = out;
            }
          }
          // Translate form placeholders cleanly
          document.querySelectorAll('input[placeholder], textarea[placeholder]').forEach(function (inp) {
            if (!origPlaceholders.has(inp)) origPlaceholders.set(inp, inp.getAttribute('placeholder'));
            var o = origPlaceholders.get(inp);
            inp.setAttribute('placeholder', lang === 'en' ? (placeholderEn[o] || o) : o);
          });
        }

        // Crisp inline SVG flags (renders sharply on Windows Chrome — no ugly "ID"/"US" emoji fallback)
        var flagID = '<svg viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="8" fill="#E11D48"/><rect y="8" width="24" height="8" fill="#FFFFFF"/></svg>';
        var flagEN = '<svg viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="16" fill="#1E3A8A"/><path d="M0 0L24 16M24 0L0 16" stroke="#FFFFFF" stroke-width="3"/><path d="M0 0L24 16M24 0L0 16" stroke="#E11D48" stroke-width="1.4"/><path d="M12 0V16M0 8H24" stroke="#FFFFFF" stroke-width="4.6"/><path d="M12 0V16M0 8H24" stroke="#E11D48" stroke-width="2.6"/></svg>';

        var rightWrap = document.querySelector('.cg-sticky-header .elementor-column:last-child .elementor-widget-wrap');
        var btnWidget = rightWrap ? rightWrap.querySelector('.elementor-widget-button') : null;
        if (rightWrap && !document.querySelector('.cg-lang-switch')) {
          var sw = document.createElement('span');
          sw.className = 'cg-lang-switch';
          sw.setAttribute('aria-label', 'Language switcher');
          sw.innerHTML =
            '<button type="button" class="cg-lang-btn" data-lang="id" title="Bahasa Indonesia">' + flagID + '<span>ID</span></button>' +
            '<button type="button" class="cg-lang-btn" data-lang="en" title="English">' + flagEN + '<span>EN</span></button>';
          if (btnWidget) {
            rightWrap.insertBefore(sw, btnWidget);
          } else {
            rightWrap.appendChild(sw);
          }
          sw.querySelectorAll('.cg-lang-btn').forEach(function (btn) {
            btn.addEventListener('click', function () { applyLang(btn.dataset.lang); });
          });
        }
        applyLang(saved);

        // Mobile Burger Menu Toggle (<= 768px, per realistic-glass-ui skill)
        var hdr = document.querySelector('.cg-sticky-header');
        var hdrRow = hdr ? hdr.querySelector('.elementor-container') : null;
        var firstCol = hdrRow ? hdrRow.querySelector('.elementor-column:first-child') : null;
        if (hdr && hdrRow && firstCol && !hdr.querySelector('.cg-burger-btn')) {
          var bg = document.createElement('button');
          bg.type = 'button';
          bg.className = 'cg-burger-btn';
          bg.setAttribute('aria-label', 'Buka menu navigasi');
          bg.setAttribute('aria-expanded', 'false');
          bg.textContent = '☰';
          bg.addEventListener('click', function () {
            var open = hdr.classList.toggle('cg-mob-open');
            bg.setAttribute('aria-expanded', open ? 'true' : 'false');
            bg.textContent = open ? '✕' : '☰';
          });
          firstCol.insertAdjacentElement('afterend', bg);
        }
      })();
    </script>
    <?php
}, 20);
