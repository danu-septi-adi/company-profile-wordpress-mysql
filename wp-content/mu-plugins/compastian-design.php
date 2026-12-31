<?php
/**
 * Plugin Name: Compastian Group Design System
 * Description: Loads global styles and renders reusable Elementor Header, Footer, and Sidebar templates from MySQL (`elementor_library`).
 * Version: 2.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', function () {
    // Emit OG/Twitter Card + Organization JSON-LD Schema for complete technical SEO
    $site_url = home_url('/');
    $og_img   = content_url('/uploads/compastian/og-default-1200x630.jpg');
    $logo_url = content_url('/uploads/compastian/logo-cg-dark-bg.png');
    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'       => 'Organization',
                '@id'         => $site_url . '#organization',
                'name'        => 'Compastian Group',
                'url'         => $site_url,
                'logo'        => $logo_url,
                'description' => 'Perusahaan teknologi terpadu yang mengelola layanan website, aplikasi web/mobile, bot Telegram, desktop app, ekosistem Marketplace & AI Analytics, produk digital, dan aplikasi gratis untuk publik.',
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
                '@type'       => 'WebSite',
                '@id'         => $site_url . '#website',
                'url'         => $site_url,
                'name'        => 'Compastian Group',
                'inLanguage'  => ['id-ID', 'en-US'],
                'publisher'   => ['@id' => $site_url . '#organization'],
            ],
        ],
    ];
    echo '<link rel="alternate" hreflang="id" href="' . esc_url(home_url(add_query_arg([], $_SERVER['REQUEST_URI'] ?? '/'))) . '">' . "\n";
    echo '<link rel="alternate" hreflang="en" href="' . esc_url(add_query_arg(['lang' => 'en'], home_url(strtok($_SERVER['REQUEST_URI'] ?? '/', '?')))) . '">' . "\n";
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($site_url) . '">' . "\n";
    echo '<meta property="og:locale" content="id_ID">' . "\n";
    echo '<meta property="og:locale:alternate" content="en_US">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:site_name" content="Compastian Group">' . "\n";
    echo '<meta name="geo.region" content="ID-JI">' . "\n";
    echo '<meta name="geo.placename" content="Surabaya, Jawa Timur, Indonesia">' . "\n";
    echo '<meta name="geo.position" content="-7.2575;112.7521">' . "\n";
    echo '<meta name="ICBM" content="-7.2575, 112.7521">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($og_img) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($og_img) . '">' . "\n";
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
        display: inline-flex !important;
        align-items: center !important;
      }
      .cg-sticky-header .elementor-column:last-child .elementor-button {
        height: 36px !important;
        display: inline-flex !important;
        align-items: center !important;
        padding: 0 18px !important;
        line-height: 1 !important;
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
      .cg-lang-btn.active {
        opacity: 1;
        color: #fff;
        background: rgba(255, 106, 26, 0.24);
        box-shadow: inset 0 0 0 1px rgba(255, 176, 32, 0.55);
      }
      @media (max-width: 768px) {
        .cg-sticky-header .elementor-column:last-child .elementor-widget-wrap {
          justify-content: center !important;
        }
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

        // ==================== BILINGUAL ID <-> EN (FLAGS + FULL-PAGE TRANSLATION) ====================
        var idToEn = {
          'Tentang': 'About', 'Visi': 'Vision', 'Layanan': 'Services', 'Produk': 'Products', 'Berita': 'News', 'Karier': 'Careers', 'Hubungi Kami': 'Contact Us',
          'Home': 'Home', 'About': 'About', 'Vision': 'Vision', 'Services': 'Services', 'Products': 'Products', 'News': 'News', 'Careers': 'Careers', 'Contact Us': 'Contact Us',
          'TENTANG COMPASTIAN GROUP': 'ABOUT COMPASTIAN GROUP',
          'PRODUK & APLIKASI': 'PRODUCTS & APPLICATIONS',
          'KONTAK & KEMITRAAN': 'CONTACT & PARTNERSHIP',
          'KARIER': 'CAREERS',
          'FOUNDER & ENGINEER': 'FOUNDER & ENGINEER',
          'KENAPA HARUS SATU PAYUNG?': 'WHY ONE UMBRELLA?',
          'Seluruh Lini Bisnis, Layanan & Inovasi Digital Perusahaan': 'All Business Lines, Services & Digital Innovations',
          'Satu Payung untuk Semua Usaha, Layanan & Aplikasi yang Kami Bangun': 'One Umbrella for Every Venture, Service & Application',
          'Merapikan Proyek Klien, Usaha & Riset Teknologi di Satu Tempat': 'Organizing Client Work, Ventures & R&D Under One Roof',
          'Apa Saja yang Dinaungi Compastian Group?': 'What Compastian Group Manages',
          'Beberapa Aplikasi Gratis yang Sudah Rilis': 'Featured Free Applications',
          'Punya Ide Website, Aplikasi, atau Bot Telegram?': 'Have a Website, App, or Telegram Bot Idea?',
          'Lini Usaha & Layanan': 'Business Lines & Services',
          'Aplikasi & Produk Rilis': 'Released Apps & Products',
          'Proyek Publik Open Source': 'Public Open-Source Projects',
          'Tersertifikasi BNSP': 'BNSP Certified',
          'Pembuatan Website': 'Website Engineering',
          'Aplikasi Web & Mobile': 'Web & Mobile Apps',
          'Bot Telegram & Otomatisasi': 'Telegram Bots & Automation',
          'Aplikasi Desktop': 'Desktop Applications',
          'Produk Digital': 'Digital Products',
          'Aplikasi Gratis untuk Publik': 'Free Public Applications',
          'Produk Nyata dari Compastian Group': 'Real Products by Compastian Group',
          'Aplikasi Gratis & Open Source': 'Free & Open-Source Apps',
          'Produk Digital & Pemesanan Kustom': 'Digital Products & Custom Builds',
          'Lihat Semua Proyek': 'View All Projects',
          'Lihat Portofolio Founder': 'View Founder Portfolio',
          'Diskusikan Kebutuhan Anda': 'Discuss Your Requirements',
          'Hubungi Tim Kami': 'Contact Our Team',
          'Konsultasi Sekarang': 'Book Consultation',
          'Buka Produk ↗': 'Open Product ↗',
          'Detail Artikel →': 'Read Article →',
          'Baca Artikel →': 'Read Article →',
          'Perbandingan Modul Produk': 'Product Module Comparison',
          '4 Tahap Implementasi Terukur': '4 Measurable Delivery Stages',
          'Lihat Posisi Terbuka': 'View Open Roles',
          'Kirim Lamaran Singkat': 'Quick Application',
          'Kirim Lamaran': 'Submit Application',
          'Kirim Pesan': 'Send Message',
          'Ingin Demo Langsung?': 'Want a Live Demo?',
          'Jadwalkan Demo': 'Schedule a Demo',
          'Siap Memulai Proyek Bersama Kami?': 'Ready to Start a Project With Us?',
          'Pertanyaan Umum': 'Frequently Asked Questions',
          'Lamar Posisi →': 'Apply Now →'
        };
        var enToId = {
          'About': 'Tentang', 'Vision': 'Visi', 'Services': 'Layanan',
          'Products': 'Produk', 'News': 'Berita', 'Careers': 'Karier', 'Contact Us': 'Hubungi Kami',
          'Explore Services': 'Jelajahi Layanan', 'View All Articles': 'Lihat Semua Artikel',
          'Latest News & Insights': 'Berita & Proyek Terbaru', 'Core Capabilities': 'Kapabilitas Utama',
          'Frequently Asked Questions': 'Pertanyaan Umum', 'Ready to Partner With Compastian Group?': 'Siap Bermitra dengan Compastian Group?',
          'Contact & Partnership': 'Kontak & Kemitraan', 'WHO WE ARE': 'TENTANG KAMI',
          'One Company. One Unified Digital Architecture.': 'Satu Perusahaan. Satu Arsitektur Digital Terpadu.',
          'About Compastian Group': 'Tentang Compastian Group', 'View Products': 'Lihat Produk',
          'Send Us a Message': 'Kirim Pesan kepada Kami', 'Open Positions (6 Roles)': 'Posisi Terbuka (6 Role)'
        };

        var saved = new URLSearchParams(window.location.search).get('lang') || localStorage.getItem('cg_lang') || 'id';
        if (saved !== 'en' && saved !== 'id') saved = 'id';

        function applyLang(lang) {
          localStorage.setItem('cg_lang', lang);
          document.documentElement.lang = lang;
          document.querySelectorAll('.cg-lang-btn').forEach(function (b) {
            b.classList.toggle('active', b.dataset.lang === lang);
          });
          var map = lang === 'en' ? idToEn : enToId;
          document.querySelectorAll('a, button, h1, h2, h3, h4, h5, h6, .elementor-button-text, .elementor-counter-title, .cg-news-more, .cg-news-title').forEach(function (el) {
            if (el.classList.contains('cg-lang-btn') || el.closest('.cg-lang-switch') || el.children.length > 0) return;
            if (!el.dataset.cgOrig) el.dataset.cgOrig = el.textContent.trim();
            var orig = el.dataset.cgOrig;
            el.textContent = map[orig] || orig;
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
      })();
    </script>
    <?php
}, 20);
