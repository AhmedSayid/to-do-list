$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot
$runtimePhp = Join-Path $PSScriptRoot '.runtime\php\php.exe'
if (!(Test-Path -LiteralPath $runtimePhp)) { throw 'Portable PHP is missing. Install PHP 8.3+ and use php artisan serve.' }
Write-Host 'Momayaz Tasks: http://127.0.0.1:8089' -ForegroundColor Green
Set-Location -LiteralPath (Join-Path $PSScriptRoot 'public')
& $runtimePhp -S 127.0.0.1:8089 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
