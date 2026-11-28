$ErrorActionPreference = 'Stop'

$phpDir = 'C:\tools\php84'
$phpExe = Join-Path $phpDir 'php.exe'

if (-not (Test-Path $phpExe)) {
    Write-Host 'Mengunduh PHP portable 8.4...'
    New-Item -ItemType Directory -Force -Path $phpDir | Out-Null
    $zip = Join-Path $env:TEMP 'php-8.4.28.zip'
    Invoke-WebRequest 'https://downloads.php.net/~windows/releases/archives/php-8.4.28-nts-Win32-vs17-x64.zip' -OutFile $zip
    Expand-Archive $zip $phpDir -Force

    Copy-Item (Join-Path $phpDir 'php.ini-production') (Join-Path $phpDir 'php.ini')
    $ini = Get-Content (Join-Path $phpDir 'php.ini')
    $ini = $ini -replace ';extension=curl','extension=curl'
    $ini = $ini -replace ';extension=fileinfo','extension=fileinfo'
    $ini = $ini -replace ';extension=mbstring','extension=mbstring'
    $ini = $ini -replace ';extension=mysqli','extension=mysqli'
    $ini = $ini -replace ';extension=pdo_mysql','extension=pdo_mysql'
    $ini = $ini -replace ';extension=pdo_sqlite','extension=pdo_sqlite'
    $ini = $ini -replace ';extension=openssl','extension=openssl'
    $ini = $ini -replace ';extension=zip','extension=zip'
    Set-Content (Join-Path $phpDir 'php.ini') $ini
}

$composer = 'C:\tools\composer.phar'
if (-not (Test-Path $composer)) {
    Write-Host 'Mengunduh Composer...'
    New-Item -ItemType Directory -Force -Path 'C:\tools' | Out-Null
    Invoke-WebRequest 'https://getcomposer.org/download/latest-stable/composer.phar' -OutFile $composer
}

Set-Location 'C:\Users\Lenovo\Documents\pkl\laravel'
& $phpExe $composer install
Write-Host 'Laravel dependencies terpasang.'
Write-Host 'Buat database MySQL ditpolairud_kalsel, sesuaikan laravel/.env, lalu jalankan:'
Write-Host '& C:\tools\php84\php.exe artisan migrate --seed'
