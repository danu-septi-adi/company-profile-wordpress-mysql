"""
Regenerates richer, agency-grade 1280x720 (16:9) WebP thumbnails for all 9 real
open-source project posts using layered dark glass, unique accent palettes,
vector geometric illustrations, crisp metric pills, and the real CG Octagon mark.
"""

import os
from PIL import Image, ImageDraw, ImageFont

OUT = r"c:\project\complex\company-profile-wordpress-mysql\wp-content\uploads\compastian\posts"
LOGO = r"c:\project\complex\brand-assets\logos\logo-cg-dark-bg.png"
os.makedirs(OUT, exist_ok=True)

logo = Image.open(LOGO).convert("RGBA")
logo.thumbnail((88, 88), Image.Resampling.LANCZOS)

try:
    f_badge = ImageFont.truetype("C:/Windows/Fonts/segoeuib.ttf", 20)
    f_title = ImageFont.truetype("C:/Windows/Fonts/segoeuib.ttf", 70)
    f_sub   = ImageFont.truetype("C:/Windows/Fonts/segoeui.ttf", 30)
    f_big   = ImageFont.truetype("C:/Windows/Fonts/segoeuib.ttf", 54)
    f_lbl   = ImageFont.truetype("C:/Windows/Fonts/segoeui.ttf", 22)
    f_url   = ImageFont.truetype("C:/Windows/Fonts/consolab.ttf", 23)
except Exception:
    f_badge = f_title = f_sub = f_big = f_lbl = f_url = ImageFont.load_default()

POSTS = [
    ("d-slim",              "ANDROID • OFFLINE",     "D-Slim",              "Kompres foto, video, PDF & Office\nlangsung di HP tanpa server.",         "78,1%",   "Penghematan ruang\n2,01 GB → 450,93 MB",   "d-slim.is-fast.my.id",      (255, 106, 26), (255, 176, 32)),
    ("tvku",                "ANDROID TV • STB",      "TVKu",                "Streaming TV Indonesia langsung\nfullscreen untuk STB RAM 1 GB.",         "1,41 MB", "Ukuran APK\nCH+/CH- • Bebas iklan",        "tvku.is-fast.my.id",        (249, 115, 22), (250, 204, 21)),
    ("ketuk2x",             "ANDROID UTILITY",       "Ketuk2x",             "Nyalakan & matikan layar tanpa\ntombol power, aman mobile banking.",       "36,4 KB", "Ultra ringan\nTanpa root • Tanpa iklan",   "ketuk2x.is-fast.my.id",     (234, 88, 12),  (251, 146, 60)),
    ("mynotes",             "REACT NATIVE • SQLITE", "MyNotes",             "Catatan keuangan offline, kurs\nmulti-mata uang & FX Radar XAUUSD.",       "100%",    "Offline-first\nExpo + Local SQLite",       "github.com/danu-septi-adi", (255, 106, 26), (245, 158, 11)),
    ("automation-builder",  "WORKFLOW AUTOMATION",   "Automation",          "Antarmuka visual untuk merangkai\npipeline tugas modular di web.",         "Visual",  "Workflow Builder\nNode & Task Pipelines",  "github.com/danu-septi-adi", (217, 119, 6),  (255, 176, 32)),
    ("classic-project-web", "OPEN SOURCE CATALOG",   "Classic Hub",         "Katalog & showcase terpadu untuk\ninisiatif proyek emulasi retro.",         "Catalog", "Retro Emulation\nUnified Web Showcase",    "github.com/danu-septi-adi", (194, 65, 12),  (253, 186, 116)),
    ("wedding-invitation",  "WEB & UI • JSON",       "Wedding Web",         "Undangan digital responsif di HP\ndengan konten JSON & musik latar.",       "JSON",    "Data-Driven UI\nResponsive + Audio",       "github.com/danu-septi-adi", (234, 88, 12),  (251, 191, 36)),
    ("android-kotlin",      "ANDROID STARTER",       "Kotlin DSL",          "Template starter Android bersih\ndengan Kotlin & Gradle Kotlin DSL.",       "Starter", "Ready to Clone\nClean Android Setup",      "github.com/danu-septi-adi", (255, 106, 26), (251, 146, 60)),
    ("laravel-crud",        "PHP • LARAVEL 10",      "Laravel CRUD",        "Referensi arsitektur CRUD dan\nBlade templating untuk belajar cepat.",      "Laravel", "Blade + CRUD\nArchitecture Reference",     "github.com/danu-septi-adi", (220, 38, 38),  (255, 106, 26)),
]

W, H = 1280, 720
for idx, (slug, badge, title, sub, big_val, lbl, url, c1, c2) in enumerate(POSTS):
    img = Image.new("RGBA", (W, H), (10, 14, 22, 255))
    glow = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    gd = ImageDraw.Draw(glow)

    # Rich layered ambient glow
    gd.ellipse([620, -160, 1460, 680], fill=(*c1, 46))
    gd.ellipse([820, 260, 1420, 860], fill=(*c2, 30))
    gd.ellipse([-240, 420, 420, 1040], fill=(*c1, 22))
    img = Image.alpha_composite(img, glow)
    d = ImageDraw.Draw(img)

    # Fine dot matrix background
    for gx in range(36, W, 48):
        for gy in range(36, H, 48):
            d.ellipse([gx, gy, gx + 2, gy + 2], fill=(148, 163, 184, 28))

    # Top accent gradient line
    d.rectangle([0, 0, W, 8], fill=(*c1, 255))
    d.rectangle([W // 2, 0, W, 8], fill=(*c2, 255))

    # Left column: High-contrast Badge (composited cleanly), Title, Subtitle, URL
    bx = 76
    tw = int(d.textlength(badge, font=f_badge))
    bw = tw + 48
    badge_layer = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    bd = ImageDraw.Draw(badge_layer)
    bd.rounded_rectangle([bx, 78, bx + bw, 126], radius=24, fill=(14, 19, 30, 235), outline=(*c2, 220), width=2)
    bd.text((bx + 24, 90), badge, font=f_badge, fill=(255, 240, 214, 255))
    img = Image.alpha_composite(img, badge_layer)
    d = ImageDraw.Draw(img)

    d.text((bx, 188), title, font=f_title, fill=(248, 250, 252, 255))
    d.multiline_text((bx, 290), sub, font=f_sub, fill=(148, 163, 184, 255), spacing=10)

    # Footer bar left URL
    d.line([(bx, 595), (680, 595)], fill=(148, 163, 184, 42), width=1)
    d.text((bx, 616), url, font=f_url, fill=(203, 213, 225, 220))

    # Right glass metric panel
    px1, py1, px2, py2 = 770, 150, 1204, 520
    panel = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    pd = ImageDraw.Draw(panel)
    pd.rounded_rectangle([px1, py1, px2, py2], radius=28, fill=(18, 24, 38, 218), outline=(*c2, 120), width=2)
    # Inner specular highlight line
    pd.line([(px1 + 32, py1 + 2), (px2 - 32, py1 + 2)], fill=(255, 255, 255, 95), width=2)
    # Decorative mini bars inside panel
    bar_y = py2 - 86
    for bi in range(6):
        bh = 18 + ((idx * 13 + bi * 19) % 42)
        bx0 = px1 + 42 + bi * 58
        pd.rounded_rectangle([bx0, bar_y + (50 - bh), bx0 + 36, bar_y + 50], radius=6, fill=(*c1, 80 + bi * 22))
    img = Image.alpha_composite(img, panel)
    d = ImageDraw.Draw(img)

    d.text((px1 + 42, py1 + 48), big_val, font=f_big, fill=(*c2, 255))
    d.multiline_text((px1 + 42, py1 + 126), lbl, font=f_lbl, fill=(203, 213, 225, 255), spacing=8)

    # Real CG Octagon mark bottom-right
    img.alpha_composite(logo, (W - 160, H - 146))

    out_path = os.path.join(OUT, f"{slug}.webp")
    img.convert("RGB").save(out_path, "WEBP", quality=85, method=6)
    print(f"[RICH THUMB] {slug}.webp ({os.path.getsize(out_path)//1024} KB)")
