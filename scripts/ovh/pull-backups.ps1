$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent (Split-Path -Parent $PSScriptRoot)
$destination = Join-Path $root 'backups/ovh'
New-Item -ItemType Directory -Force $destination | Out-Null
$log = Join-Path $destination 'transfer.log'
"$(Get-Date -Format o) Inicio de copia fuera del VPS" | Add-Content $log
& "$env:LOCALAPPDATA\Microsoft\WindowsApps\python.exe" (Join-Path $PSScriptRoot 'pull-backups.py') >> $log 2>&1
if ($LASTEXITCODE -ne 0) { throw "La copia OVH falló. Consulta $log" }
