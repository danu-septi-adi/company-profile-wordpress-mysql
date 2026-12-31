# Compastian Group — Elementor CLI Helper
# Usage:
#   .\scripts\elementor-cli.ps1 flush-css
#   .\scripts\elementor-cli.ps1 status
#   .\scripts\elementor-cli.ps1 library-sync

param(
    [Parameter(Position = 0)]
    [ValidateSet("flush-css", "library-sync", "status", "replace-urls")]
    [string]$Action = "flush-css",
    [string]$OldUrl = "",
    [string]$NewUrl = ""
)

$wpDir = Split-Path -Parent $PSScriptRoot
$wpPhar = Join-Path $PSScriptRoot "wp-cli.phar"
$env:WORDPRESS_DB_HOST = "127.0.0.1:3306"

switch ($Action) {
    "flush-css" {
        php $wpPhar --path="$wpDir" --allow-root elementor flush-css
    }
    "library-sync" {
        php $wpPhar --path="$wpDir" --allow-root elementor library sync
    }
    "replace-urls" {
        if (-not $OldUrl -or -not $NewUrl) {
            throw "Provide -OldUrl and -NewUrl"
        }
        php $wpPhar --path="$wpDir" --allow-root elementor replace-urls "$OldUrl" "$NewUrl"
    }
    "status" {
        php $wpPhar --path="$wpDir" --allow-root plugin list --status=active
        php $wpPhar --path="$wpDir" --allow-root post list --post_type=page --fields=ID,post_name,post_title,post_status
    }
}
