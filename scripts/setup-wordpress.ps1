# Automated WordPress + Plugins Setup Script (WP-CLI)
# Requires: PHP 8.2+ in PATH and MySQL running (Laragon or Docker on localhost:3306)

param(
    [string]$SiteUrl = "http://localhost:8082",
    [string]$DbHost = "127.0.0.1:3306",
    [string]$DbName = "wp_cms_db",
    [string]$DbUser = "root",
    [string]$DbPass = "",
    [string]$AdminUser = "admin",
    [string]$AdminPassword = "ChangeMe_LocalDev2026!",
    [string]$AdminEmail = "admin@compastian.local"
)

$ErrorActionPreference = "Stop"
if (Test-Path "C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin") {
    $env:PATH = "C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin;$env:PATH"
}
$wpDir = Split-Path -Parent $PSScriptRoot
$wpPhar = Join-Path $PSScriptRoot "wp-cli.phar"
$manifest = Get-Content (Join-Path $PSScriptRoot "wp-config-manifest.json") -Raw | ConvertFrom-Json

function WP {
    php $wpPhar --path="$wpDir" --allow-root @args
    if ($LASTEXITCODE -ne 0) { throw "WP-CLI command failed: $($args -join ' ')" }
}

if (-not (Test-Path $wpPhar)) {
    Write-Host "Downloading WP-CLI..."
    Invoke-WebRequest -Uri "https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar" -OutFile $wpPhar
}

# 1. Download WordPress Core if missing
if (-not (Test-Path "$wpDir\wp-load.php")) {
    Write-Host "=== 1. Downloading WordPress Core ==="
    WP core download
}

# 2. Generate wp-config.php if missing
if (-not (Test-Path "$wpDir\wp-config.php")) {
    Write-Host "=== 2. Creating wp-config.php ==="
    WP config create --dbname="$DbName" --dbuser="$DbUser" --dbpass="$DbPass" --dbhost="$DbHost" --skip-check
    WP config set DISALLOW_FILE_EDIT true --raw
    WP config set WP_DEBUG false --raw
}

# 3. Ensure database exists & install WordPress
Write-Host "=== 3. Creating DB & Installing WordPress ==="
& mysql -h 127.0.0.1 -P 3306 -u $DbUser -e "CREATE DATABASE IF NOT EXISTS $DbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if ($LASTEXITCODE -ne 0) { throw "Failed to create database $DbName" }
$isInstalled = $false
try {
    php $wpPhar --path="$wpDir" --allow-root core is-installed 2>$null | Out-Null
    if ($LASTEXITCODE -eq 0) { $isInstalled = $true }
} catch { $isInstalled = $false }
if (-not $isInstalled) {
    WP core install --url="$SiteUrl" --title="$($manifest.site_title)" --admin_user="$AdminUser" --admin_password="$AdminPassword" --admin_email="$AdminEmail" --skip-email
    WP option update blogdescription "$($manifest.site_tagline)"
}

# 4. Permalinks (required for WP REST API /wp-json/)
Write-Host "=== 4. Configuring Pretty Permalinks ==="
WP rewrite structure "/%postname%/" --hard
WP rewrite flush --hard

# 5. Theme
Write-Host "=== 5. Installing Theme: $($manifest.theme) ==="
WP theme install "$($manifest.theme)" --activate

# 6. Plugins (Elementor, Rank Math SEO, Contact Form 7, Wordfence, Cache, SMTP, Backup)
Write-Host "=== 6. Installing & Activating Plugins ==="
foreach ($p in $manifest.plugins) {
    Write-Host " -> $($p.name) ($($p.slug))"
    WP plugin install "$($p.slug)" --activate
}

# 7. Rank Math SEO baseline options
Write-Host "=== 7. Configuring Rank Math SEO Baseline ==="
$rmJson = @{
    knowledgegraph_type = $manifest.rank_math_defaults.knowledgegraph_type
    knowledgegraph_name = $manifest.rank_math_defaults.knowledgegraph_name
    title_separator     = $manifest.rank_math_defaults.title_separator
} | ConvertTo-Json -Compress
WP option update rank-math-options-titles "$rmJson" --format=json

# 8. Create Pages & set Front Page / Posts Page
Write-Host "=== 8. Creating Corporate Pages ==="
foreach ($pg in $manifest.pages) {
    $existingId = (php $wpPhar --path="$wpDir" --allow-root post list --post_type=page --name="$($pg.slug)" --field=ID 2>$null).Trim()
    if (-not $existingId) {
        $existingId = (WP post create --post_type=page --post_title="$($pg.title)" --post_name="$($pg.slug)" --post_status=publish --porcelain).Trim()
        Write-Host "   [+] Created page: $($pg.title) (ID $existingId)"
    }
    if ($pg.is_front_page) {
        WP option update show_on_front "page"
        WP option update page_on_front "$existingId"
    }
    if ($pg.is_posts_page) {
        WP option update page_for_posts "$existingId"
    }
}

Write-Host "=== DONE ==="
Write-Host "Site URL : $SiteUrl"
Write-Host "Admin    : $SiteUrl/wp-admin (user: $AdminUser)"
Write-Host "REST API : $SiteUrl/wp-json/compastian/v1/health"
Write-Host "Next     : Create an Application Password in WP Admin -> Users -> Profile, then run scripts/build-company-profile.py"
