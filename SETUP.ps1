param([switch]$SkipSeed)
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
function Run($cmd, $arguments) { & $cmd @arguments; if ($LASTEXITCODE -ne 0) { throw "Failed: $cmd $arguments" } }
if (!(php -m | Select-String '^sodium$')) { throw 'Enable sodium in php.ini first.' }
if (!(Test-Path .env)) { Copy-Item .env.example .env }
Run composer @('install','--no-interaction')
Run composer @('require','php-open-source-saver/jwt-auth:2.8.3','--no-interaction','--with-all-dependencies')
if (!(Select-String -Path .env -Pattern '^APP_KEY=.+')) { Run php @('artisan','key:generate') }
if (!(Test-Path config/jwt.php)) { Run php @('artisan','vendor:publish','--provider=PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider') }
if (!(Select-String -Path .env -Pattern '^JWT_SECRET=.+')) { Run php @('artisan','jwt:secret') }
Run php @('artisan','optimize:clear')
Run php @('artisan','migrate')
if (!$SkipSeed) { Run php @('artisan','db:seed') }
if (!(Test-Path public/storage)) { Run php @('artisan','storage:link') }
Write-Host 'Setup complete. Run php artisan serve' -ForegroundColor Green
