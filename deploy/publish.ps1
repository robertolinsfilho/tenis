$ErrorActionPreference = "Stop"
$key = "$env:USERPROFILE\.ssh\id_ed25519_roberto"
$hostName = "root@62.238.120.251"
$root = Split-Path $PSScriptRoot -Parent
$archive = "$env:TEMP\vsimports.tgz"

if (Test-Path $archive) { Remove-Item $archive -Force }

Push-Location $root
tar -czf $archive `
  --exclude=./vendor `
  --exclude=./_laravel `
  --exclude=./.git `
  --exclude=./node_modules `
  --exclude=./.env `
  --exclude=./storage/logs `
  --exclude=./storage/framework `
  --exclude=./bootstrap/cache `
  .
Pop-Location

scp -i $key -o IdentitiesOnly=yes $archive "${hostName}:/tmp/vsimports.tgz"
ssh -i $key -o IdentitiesOnly=yes $hostName "tar -xzf /tmp/vsimports.tgz -C /var/www/vsimports && docker compose -f /var/www/vsimports/docker-compose.prod.yml restart app nginx"
Write-Output "Published to http://62.238.120.251"
