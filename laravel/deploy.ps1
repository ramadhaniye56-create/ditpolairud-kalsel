param(
    [switch]$SkipBackup,
    [switch]$SkipSeed
)

$ErrorActionPreference = 'Stop'
$php = 'C:\tools\php84\php.exe'
$composer = 'C:\tools\composer.phar'

Set-Location $PSScriptRoot

if (-not $SkipBackup) {
    $backupDir = Join-Path $PSScriptRoot 'backups'
    New-Item -ItemType Directory -Force -Path $backupDir | Out-Null
    $stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
    Copy-Item '.env' (Join-Path $backupDir ".env.$stamp")
    if (Test-Path 'database\database.sqlite') {
        Copy-Item 'database\database.sqlite' (Join-Path $backupDir "database-$stamp.sqlite")
    }
}

& $php $composer install --no-dev --optimize-autoloader --no-interaction
& $php artisan optimize:clear
& $php artisan migrate --force

if (-not $SkipSeed) {
    & $php artisan db:seed --force
}

& $php artisan optimize
& $php artisan storage:link
& $php artisan view:cache
& $php artisan route:cache

Write-Host 'Deployment Laravel selesai. Verifikasi log dan lakukan UAT.'
