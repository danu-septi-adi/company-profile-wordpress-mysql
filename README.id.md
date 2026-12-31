# Compastian Group — Company Profile (WordPress + Elementor + MySQL)

**[English](./README.md) · [Bahasa Indonesia](./README.id.md)**

Website profil perusahaan dwibahasa (`ID/EN`) untuk **Compastian Group**, dibangun dengan WordPress, Elementor, MySQL 8, Rank Math SEO, dan Polylang di atas tema optical glass **Obsidian & Solar Copper**.

## Tampilan (4 Viewport • `overflow=0px`)

| Desktop (`1440×900`) | Laptop (`1024×768`) |
| :---: | :---: |
| ![Desktop](./docs/screenshots/desktop.jpg) | ![Laptop](./docs/screenshots/laptop.jpg) |
| **Tablet (`768×1024`)** | **Mobile (`390×844` • Menu Burger)** |
| ![Tablet](./docs/screenshots/tablet.jpg) | ![Mobile](./docs/screenshots/mobile.jpg) |

## Yang Sudah Dikerjakan

- MU-plugin `compastian-design.php` mengatur token kaca optik, animasi partikel `[particles]`, pengalih bahasa `ID | EN` dengan bendera SVG, tipografi fluid `clamp()`, dan tombol menu burger pada layar `<= 1120px`.
- MU-plugin `compastian-catalog-sync.php` menyediakan shortcode `[compastian_catalog_search]` dan pengaturan sinkronisasi ke Go Gin Search (`:8503`) di WP Admin.
- SEO & GEO bersih tanpa duplikasi: 1 `canonical`, 1 `description`, `og:image`, `geo.region=ID-JI`, JSON-LD `@graph`, `robots.txt`, dan `llms.txt`.
- Semua gambar berita dan thumbnail memakai format WebP yang sudah dioptimasi.

## Cara Menjalankan

### Opsi A — Dengan Docker
```bash
git clone https://github.com/danu-septi-adi/company-profile-wordpress-mysql.git
cd company-profile-wordpress-mysql
cp .env.example .env
docker network create compastian_mesh
docker compose up -d --build
```

### Opsi B — Tanpa Docker (Laragon / XAMPP / PHP Lokal)
1. Pasang WordPress di folder web root lokal (`PHP 8.2+`, `MySQL 8.0+`).
2. Salin isi `wp-content/mu-plugins/*`, `wp-content/themes/*`, `robots.txt`, dan `llms.txt` ke instalasi WordPress.
3. Buat database `wp_cms_db` dan sesuaikan `wp-config.php`.
4. Pasang plugin Elementor, PRO Elements, Rank Math SEO, dan Polylang.

## URL Penting
- Website: `http://localhost:8082/`
- WP Admin: `http://localhost:8082/wp-admin/`
- Health REST: `http://localhost:8082/wp-json/compastian/v1/health`
- Ringkasan GEO: `http://localhost:8082/llms.txt`

## Lisensi
MIT License © 2026 **Danu Septi Adi (Compastian Group)**.
