# Compastian Group — Company Profile (WordPress + Elementor + MySQL)

**[English](./README.md) · [Bahasa Indonesia](./README.id.md)**

![WordPress](https://img.shields.io/badge/WordPress-7.2-21759B?logo=wordpress&logoColor=white)
![Elementor](https://img.shields.io/badge/Elementor-PRO%20Elements%20GPLv3-92003B?logo=elementor&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Multi--Container-2496ED?logo=docker&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

Official corporate website repository for **Compastian Group** — part of a 11-repository polyglot open-source ecosystem covering **Marketplace, ERP, Commerce, Realtime Streaming, and AI Analytics**.

Built with **100% free / open-source plugins and infrastructure**, **Obsidian & Solar Copper** optical-glass UI, **PHP OPcache + Linux named volume** tuning (sub-`0.3s` page loads), **Technical SEO + GEO (`llms.txt`, `hreflang`, JSON-LD `@graph`)**, and **HMAC-SHA256 webhook integration** to the Go Gin Integration API.

---

## Screenshots

| Home — Bahasa Indonesia (ID) | Home — English (EN) |
| :---: | :---: |
| ![Home ID](./docs/screenshots/home-id.jpg) | ![Home EN](./docs/screenshots/home-en.jpg) |
| **About Us & Ecosystem Overview** | **Services & Architecture** |
| ![About Us](./docs/screenshots/about.jpg) | ![Services](./docs/screenshots/services.jpg) |
| **Real Open-Source Products** | **Single Article (`BlogPosting` + Breadcrumb)** |
| ![Products](./docs/screenshots/products.jpg) | ![D-Slim Article](./docs/screenshots/d-slim-article.jpg) |

> See also: [News & Insights](./docs/screenshots/news.jpg)

---

## Business Process Flow

```mermaid
flowchart LR
    Visitor(["Public Visitor / Googlebot / AI Crawler"]) --> WP["WordPress 7.2 + Elementor<br/>(MySQL wp_cms_db)"]
    WP -->|"ID / EN Switch"| I18N["TreeWalker Bilingual Engine<br/>(?cg_lang=en / id)"]
    WP -->|"JSON-LD @graph + llms.txt"| SEO["SEO & GEO Indexing<br/>(Organization, BlogPosting, FAQPage)"]
    WP -->|"Contact / Partnership / Career Form<br/>(HMAC-SHA256 Signed Webhook)"| GO["Go Gin Integration API<br/>(:8501)"]
    GO --> HR["Laravel HR Service (:8103)"]
    GO --> CRM["Laravel CRM Service (:8104)"]
    HR --> MQ[["RabbitMQ Events"]]
    CRM --> MQ
    MQ --> AI["FastAPI AI & Notifications"]
    WP -->|"[compastian_catalog_search]<br/>(60s Transient Cache)"| SRCH["Go Gin Search API (:8503)"]
    SRCH -.->|"Fallback"| NEST["NestJS Catalog (:8201)"]
```

### System Data Handling Workflow

```mermaid
sequenceDiagram
    actor User as Visitor / Lead
    participant WP as WordPress + Elementor
    participant DB as MySQL (wp_cms_db)
    participant MU as MU-Plugin (HMAC / Sync)
    participant GO as Go Gin API (:8501 / :8503)
    participant Core as Laravel HR / CRM
    participant MQ as RabbitMQ

    User->>WP: GET Page (?cg_lang=en / id)
    WP->>DB: Query Elementor JSON, Templates & Rank Math Meta
    DB-->>WP: Page Content + WebP Featured Media
    WP-->>User: HTML + JSON-LD @graph + TreeWalker i18n

    User->>WP: Visit Products ([compastian_catalog_search])
    WP->>MU: Check 60s Transient Cache (cg_cat_*)
    MU->>GO: GET /api/v1/search?q=... (:8503)
    GO-->>MU: Live Catalog Hits & Rating (or fallback to NestJS :8201)
    MU-->>WP: Render Optical-Glass Product Cards

    User->>WP: Submit Contact / Partnership / Career Form
    WP->>MU: Validate & Sanitize Input Fields
    MU->>GO: POST Webhook (X-Compastian-Signature HMAC-SHA256)
    GO->>GO: Verify HMAC Signature & Replay Window
    GO->>Core: Forward Lead / Applicant Payload
    Core-->>MQ: Publish LeadCreated / ApplicantSubmitted Event
    MQ-->>Core: Async Notification / AI Scoring
    GO-->>WP: 202 Accepted
    WP-->>User: Confirmation Message
```

---

## Key Features

- **Reusable Elementor Theme Builder Templates (MySQL):**
  - Sticky optical-glass **Global Header** (`cg-global-header`) with real **CG Octagon** logo, **liquid hover + realistic water droplets**, and **smoked amber-glass active state**.
  - 4-column enterprise **Global Footer** (`cg-global-footer`) & **Reusable Sidebar** (`[compastian_sidebar]`).
- **Complete Corporate Pages (Native Elementor JSON):**
  - `Home`, `About Us`, `Vision & Mission`, `Services`, `Products` (*D-Slim, TVKu, Ketuk2x, MyNotes, Automation Builder, Classic Project Web*), `News & Insights`, `Careers`, and `Contact & Partnership`.
- **Custom MU-Plugins (`wp-content/mu-plugins/`):**
  - `compastian-integration.php` — registers corporate CPTs (`cg_service`, `cg_product`, `cg_career`), exposes `/wp-json/compastian/v1/health`, and signs outbound webhooks with **HMAC-SHA256**.
  - `compastian-design.php` — optical glass tokens, film grain overlay, interactive spotlight cards, `[compastian_news_grid]`, **`[particles]`** (connected canvas repelling from cursor, auto-pauses off-screen), SVG flag language switcher (`ID | EN`), 4-breakpoint responsive hardening, and JSON-LD `@graph` + GEO meta tags.
- **Performance Optimization:**
  - Core & plugins live in a **Linux ext4 Docker named volume (`wp_html`)** with custom `docker/php-opcache.ini` (`256M`, `max_accelerated_files=20000`) — cutting load times from `~9s` (Windows NTFS bind mount) down to **`0.19s–0.39s`**.
  - Bespoke lightweight **WebP** images (`72%–91%` smaller than JPG/PNG).
- **SEO & GEO Ready:**
  - **Rank Math SEO** metadata, **Polylang** bilingual plugin support (`id_ID` / `en_US`), `hreflang`, Open Graph / Twitter Cards, `robots.txt`, and **`llms.txt`** for AI crawlers.

---

## Setup Tutorial

### Option A — With Docker (Recommended)

**Prerequisites:** Docker Desktop / Docker Engine + Compose v2.

```bash
# 1. Clone repo (or extract release tarball)
git clone https://github.com/danu-septi-adi/company-profile-wordpress-mysql.git
cd company-profile-wordpress-mysql

# 2. Create shared ecosystem network (once)
docker network create compastian_mesh

# 3. Configure environment variables
cp .env.example .env

# 4. Build and start WordPress (connects to mysql:3306 on compastian_mesh)
docker compose up -d --build

# 5. Check logs / stop
docker logs -f compastian-wordpress
docker compose down
```

### Option B — Without Docker (Local PHP / Laragon / XAMPP)

**Prerequisites:** PHP `8.2+`, MySQL `8.0+` (e.g. Laragon), WordPress `6.x/7.x`.

1. Extract WordPress into your web root (e.g. `C:\laragon\www\compastian`).
2. Copy `wp-content/mu-plugins/*`, `wp-content/themes/*`, `robots.txt`, and `llms.txt` from this repo into your WordPress folder.
3. Create MySQL database `wp_cms_db` and configure `wp-config.php` (`DB_HOST=127.0.0.1`, `DB_NAME=wp_cms_db`).
4. Install free plugins: **Elementor**, **PRO Elements** (`github.com/proelements/proelements`), **Rank Math SEO**, and **Polylang**.
5. Open WordPress via Laragon or run `php -S localhost:8082`.

### Endpoints
- **Website:** `http://localhost:8082/`
- **WP Admin:** `http://localhost:8082/wp-admin/`
- **Catalog Sync Settings:** `WP Admin → Settings → Compastian Catalog` (`[compastian_catalog_search]`)
- **REST Health:** `http://localhost:8082/wp-json/compastian/v1/health`
- **GEO Summary:** `http://localhost:8082/llms.txt`

## Release Bundle (`v0.1.0`)

Each GitHub Release attaches a clean `.tar.gz` archive containing the **Docker configuration, custom MU-plugins, theme, provisioning scripts, WebP media assets, `llms.txt`, and `robots.txt`** (no secrets, no WordPress core bloat).

```bash
tar -xzf compastian-company-profile-docker-v0.1.0.tar.gz
cd company-profile-wordpress-mysql-0.1.0
cp .env.example .env
docker compose up -d
```

## License

Released under the **[MIT License](./LICENSE)** © 2026 **Danu Septi Adi (Compastian Group)**.
