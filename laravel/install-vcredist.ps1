$url = 'https://aka.ms/vc14/vc_redist.x64.exe'
$installer = Join-Path $env:TEMP 'vc_redist.x64.exe'
Invoke-WebRequest $url -OutFile $installer
Start-Process $installer -ArgumentList '/quiet','/norestart' -Wait
