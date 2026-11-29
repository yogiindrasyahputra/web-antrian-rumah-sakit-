# Windows setup script for Laragon/XAMPP
$ErrorActionPreference = "Stop"

Write-Host "Menyiapkan aplikasi Rumah Sakit..." -ForegroundColor Cyan

if (-not (Test-Path ".env")) {
    if (-not (Test-Path ".env.example")) {
        throw "File .env.example tidak ditemukan."
    }
    Copy-Item ".env.example" ".env"
}

$envLines = Get-Content ".env"
$getEnv = {
    param([string]$Name)
    $line = $envLines | Where-Object { $_ -match "^$Name=" } | Select-Object -First 1
    if ($line) { return ($line -split "=", 2)[1].Trim('"') }
    return ""
}
$dbHost = & $getEnv "DB_HOST"
$dbPort = & $getEnv "DB_PORT"
$dbName = & $getEnv "DB_DATABASE"
$dbUser = & $getEnv "DB_USERNAME"
$dbPassword = & $getEnv "DB_PASSWORD"
$appKey = & $getEnv "APP_KEY"

if (Get-Command composer -ErrorAction SilentlyContinue) {
    composer install --no-interaction --prefer-dist
} elseif (Test-Path "C:\laragon\bin\composer\composer.bat") {
    & "C:\laragon\bin\composer\composer.bat" install --no-interaction --prefer-dist
} else {
    throw "Composer tidak ditemukan. Instal Composer, lalu jalankan script ini kembali."
}

if (Get-Command npm -ErrorAction SilentlyContinue) {
    npm install
    npm run build
} else {
    throw "Node.js/npm tidak ditemukan. Instal Node.js, lalu jalankan script ini kembali."
}

$php = Get-Command php -ErrorAction SilentlyContinue
if (-not $php) {
    $laragonPhp = Get-ChildItem "C:\laragon\bin\php" -Filter php.exe -Recurse -ErrorAction SilentlyContinue |
        Select-Object -First 1
    if ($laragonPhp) {
        $php = $laragonPhp.FullName
    } else {
        throw "PHP tidak ditemukan. Jalankan Laragon/XAMPP, lalu jalankan script ini kembali."
    }
}
$phpCommand = if ($php.FullName) { $php.FullName } else { $php.Source }

if ([string]::IsNullOrWhiteSpace($appKey)) {
    & $phpCommand artisan key:generate --force
}
& $phpCommand artisan optimize:clear

if (Test-Path "database\rumah_sakit.sql") {
    $mysql = Get-ChildItem "C:\laragon\bin\mysql" -Filter mysql.exe -Recurse -ErrorAction SilentlyContinue |
        Select-Object -First 1
    if (-not $mysql) {
        $mysql = Get-ChildItem "C:\xampp\mysql\bin" -Filter mysql.exe -Recurse -ErrorAction SilentlyContinue |
            Select-Object -First 1
    }
    if ($mysql) {
        if ([string]::IsNullOrWhiteSpace($dbName)) { $dbName = "laravel" }
        if ([string]::IsNullOrWhiteSpace($dbHost)) { $dbHost = "127.0.0.1" }
        if ([string]::IsNullOrWhiteSpace($dbPort)) { $dbPort = "3306" }
        if ([string]::IsNullOrWhiteSpace($dbUser)) { $dbUser = "root" }

        $createSql = "CREATE DATABASE IF NOT EXISTS ``$($dbName.Replace('`','``'))`` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
        $baseArgs = @("-h$dbHost", "-P$dbPort", "-u$dbUser")
        if (-not [string]::IsNullOrWhiteSpace($dbPassword)) {
            $baseArgs += "-p$dbPassword"
        }

        & $mysql.FullName @baseArgs "-e" $createSql
        & $mysql.FullName @baseArgs $dbName "-e" "source database\rumah_sakit.sql"
    } else {
        Write-Warning "mysql.exe tidak ditemukan. Impor database\rumah_sakit.sql secara manual."
    }
}

& $phpCommand artisan migrate --force

Write-Host "`nSetup selesai. Jalankan aplikasi dengan:" -ForegroundColor Green
Write-Host "php artisan serve" -ForegroundColor Yellow
