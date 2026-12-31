"""
Compastian Group — WordPress REST API Company Profile Builder

Populates all 8 corporate pages and sample Custom Post Types (Services, Products, Careers)
using the official WordPress REST API + Application Password authentication.

Usage:
  set WP_URL=http://localhost:8082
  set WP_USER=admin
  set WP_APP_PASSWORD=xxxx xxxx xxxx xxxx xxxx xxxx
  python scripts/build-company-profile.py
"""

import base64
import json
import os
import sys
import urllib.request
import urllib.error

WP_URL = os.environ.get("WP_URL", "http://localhost:8082").rstrip("/")
WP_USER = os.environ.get("WP_USER", "admin")
WP_APP_PASSWORD = os.environ.get("WP_APP_PASSWORD", "")

if not WP_APP_PASSWORD:
    print("ERROR: Set WP_APP_PASSWORD (WP Admin -> Users -> Profile -> Application Passwords)")
    sys.exit(1)

AUTH_TOKEN = base64.b64encode(f"{WP_USER}:{WP_APP_PASSWORD}".encode()).decode()
HEADERS = {
    "Authorization": f"Basic {AUTH_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
}


def wp_request(method: str, path: str, payload: dict | None = None):
    url = f"{WP_URL}/wp-json{path}"
    data = json.dumps(payload).encode("utf-8") if payload is not None else None
    req = urllib.request.Request(url, data=data, headers=HEADERS, method=method)
    with urllib.request.urlopen(req, timeout=15) as resp:
        return json.loads(resp.read().decode("utf-8"))


def upsert_content(endpoint: str, slug: str, title: str, content: str, meta: dict | None = None):
    existing = wp_request("GET", f"/wp/v2/{endpoint}?slug={slug}&status=any")
    body = {"title": title, "slug": slug, "content": content, "status": "publish"}
    if meta:
        body["meta"] = meta
    if existing:
        item_id = existing[0]["id"]
        res = wp_request("POST", f"/wp/v2/{endpoint}/{item_id}", body)
        print(f"[UPDATED] {endpoint}/{slug} (ID {res['id']})")
    else:
        res = wp_request("POST", f"/wp/v2/{endpoint}", body)
        print(f"[CREATED] {endpoint}/{slug} (ID {res['id']})")


PAGES = [
    (
        "home",
        "Home",
        """<!-- wp:heading {"level":1} --><h1>Compastian Group</h1><!-- /wp:heading -->
<!-- wp:paragraph --><p><strong>Unified Digital Enterprise Ecosystem</strong> — Single-company technology organization integrating ERP, CRM, E-Commerce, AI/ML, and Realtime Platform.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link" href="/services/">Explore Services</a></div><div class="wp-block-button is-style-outline"><a class="wp-block-button__link" href="/contact/">Partner With Us</a></div></div><!-- /wp:buttons -->""",
    ),
    (
        "about",
        "About Us",
        """<!-- wp:heading --><h2>One Company. Unified Digital Ecosystem.</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Compastian Group beroperasi sebagai satu organisasi teknologi terpadu tanpa struktur holding, menghubungkan departemen Executive, Engineering, Operations, Marketing, HR, AI & Data, serta Security & Compliance melalui satu identitas dan arsitektur microservices polyglot.</p><!-- /wp:paragraph -->""",
    ),
    (
        "vision-mission",
        "Vision & Mission",
        """<!-- wp:heading --><h2>Vision</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Membangun ekosistem enterprise digital yang terintegrasi, aman, cepat, dan terukur dari satu sumber kebenaran arsitektur.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Mission</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>Mengintegrasikan layanan publik WordPress dengan domain internal melalui API bertanda tangan.</li><li>Menjaga isolasi database-per-service dengan tata kelola polyglot persistence.</li><li>Mengutamakan observability, automated testing, dan security engineering sejak hari pertama.</li></ul><!-- /wp:list -->""",
    ),
    (
        "services",
        "Services",
        """<!-- wp:paragraph --><p>Layanan teknologi Compastian Group mencakup Enterprise Software Engineering, Cloud & DevOps Platform, AI/ML & Business Intelligence, serta Security & Compliance.</p><!-- /wp:paragraph -->""",
    ),
    (
        "products",
        "Products",
        """<!-- wp:paragraph --><p>Katalog solusi digital Compastian Group terintegrasi langsung dengan Product Catalog Service (NestJS + MongoDB) dan Customer Portal (Next.js).</p><!-- /wp:paragraph -->""",
    ),
    (
        "careers",
        "Careers",
        """<!-- wp:paragraph --><p>Bergabung bersama tim Compastian Group. Lamaran dikirim aman melalui Go Gin Integration API (HMAC-SHA256) langsung ke Laravel HR Service.</p><!-- /wp:paragraph -->""",
    ),
    (
        "contact",
        "Contact & Partnership",
        """<!-- wp:paragraph --><p>Hubungi tim kami untuk inquiry bisnis dan partnership. Setiap formulir terintegrasi dengan Laravel CRM Service melalui API Gateway.</p><!-- /wp:paragraph -->""",
    ),
]

SAMPLE_SERVICES = [
    ("enterprise-erp", "Enterprise ERP & Core Systems", "<p>Sistem Identity, Organization, HR, CRM, dan Administration berbasis Laravel dengan PostgreSQL & MySQL.</p>"),
    ("commerce-platform", "Commerce & Billing Engine", "<p>Platform Order, Inventory, dan Billing transaksional berbasis Spring Boot dan Product Catalog NestJS + MongoDB.</p>"),
    ("ai-analytics", "AI, ML & BI Analytics", "<p>Layanan inferensi AI, rekomendasi ML, otomasi, dan analitik ClickHouse berbasis FastAPI.</p>"),
]

SAMPLE_CAREERS = [
    ("senior-backend-engineer", "Senior Backend Engineer (Go / Rust / Java)", "<p>Membangun integration gateway, webhook engine, dan high-throughput event processing.</p>"),
    ("fullstack-engineer", "Full-Stack Engineer (Laravel / React / Next.js)", "<p>Mengembangkan Admin Dashboard, Customer Portal, dan modul ERP/CRM inti.</p>"),
]


def main():
    print(f"Checking WordPress health at {WP_URL}...")
    health = wp_request("GET", "/compastian/v1/health")
    print(f"[HEALTH OK] {health}")

    for slug, title, html in PAGES:
        upsert_content("pages", slug, title, html)

    for slug, title, html in SAMPLE_SERVICES:
        upsert_content("cg_service", slug, title, html)

    for slug, title, html in SAMPLE_CAREERS:
        upsert_content("cg_career", slug, title, html)

    print("Company profile content built successfully via WordPress REST API!")


if __name__ == "__main__":
    try:
        main()
    except urllib.error.HTTPError as e:
        print(f"HTTP Error {e.code}: {e.read().decode()}")
        sys.exit(1)
