param([string]$Destination = '.\backups')

$ErrorActionPreference = 'Stop'
New-Item -ItemType Directory -Force -Path $Destination | Out-Null
$stamp = Get-Date -Format 'yyyyMMdd-HHmmss'

Copy-Item '.env' (Join-Path $Destination "env-$stamp.txt")
if (Test-Path 'database\database.sqlite') {
    Copy-Item 'database\database.sqlite' (Join-Path $Destination "database-$stamp.sqlite")
}
if (Test-Path 'storage\app\public') {
    Compress-Archive 'storage\app\public' (Join-Path $Destination "public-storage-$stamp.zip") -Force
}

Write-Host "Backup selesai di $Destination"
