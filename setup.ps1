$ErrorActionPreference = "Stop"
$root   = $PSScriptRoot
$htdocs = Split-Path $root -Parent
$xampp  = Split-Path $htdocs -Parent
Set-Location $root

Write-Host "== Pemasangan Web Promo Toko ==" -ForegroundColor Cyan

if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    Write-Host "Composer belum terpasang. Pasang dulu dari https://getcomposer.org lalu jalankan setup.bat lagi." -ForegroundColor Red
    exit 1
}
if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host "PHP tidak dikenali di terminal. Pastikan PHP XAMPP sudah masuk PATH." -ForegroundColor Red
    exit 1
}

# 0. Bersihkan file versi lama yang sudah tidak dipakai (aman dijalankan berulang)
$lama = @(
    "app\Services", "app\Models\Member.php", "app\Models\Setting.php", "app\Models\Voucher.php",
    "app\Models\Order.php", "app\Models\OrderItem.php",
    "app\Http\Controllers\VoucherController.php", "app\Http\Controllers\MemberController.php",
    "app\Http\Controllers\PesananController.php", "app\Http\Controllers\EtalaseController.php",
    "app\Http\Controllers\DashboardController.php",
    "resources\views\member", "resources\views\voucher", "resources\views\pesanan", "resources\views\etalase",
    "resources\views\dashboard", "resources\views\kategori", "resources\views\bantuan.blade.php",
    "resources\views\simulasi.blade.php", "resources\views\layouts\publik.blade.php",
    "database\migrations\2026_11_18_000006_create_members_table.php",
    "database\migrations\2026_11_18_000007_create_settings_table.php",
    "database\migrations\2026_11_18_000008_create_vouchers_table.php",
    "database\migrations\2026_11_18_000009_create_orders_table.php",
    "database\migrations\2026_11_18_000010_create_order_items_table.php",
    "jalankan-jaringan.bat"
)
foreach ($p in $lama) {
    $t = Join-Path $root $p
    if (Test-Path $t) { Remove-Item $t -Recurse -Force -ErrorAction SilentlyContinue }
}

$sudahTerpasang = Test-Path (Join-Path $root "artisan")

# 1. Pasang Laravel di folder ini (hanya sekali)
if (-not (Test-Path (Join-Path $root "artisan"))) {
    Write-Host "1/4 Memasang Laravel di folder ini (butuh internet, tunggu beberapa menit)..." -ForegroundColor Yellow
    $ov = Join-Path $root "_overlay"
    $lv = Join-Path $root "_laravel"
    if (Test-Path $ov) { Remove-Item $ov -Recurse -Force }
    if (Test-Path $lv) { Remove-Item $lv -Recurse -Force }
    New-Item $ov -ItemType Directory | Out-Null
    foreach ($f in "app","database","public","resources","routes") {
        Copy-Item (Join-Path $root $f) $ov -Recurse -Force
    }

    composer create-project laravel/laravel _laravel
    if ($LASTEXITCODE -ne 0 -or -not (Test-Path (Join-Path $lv "artisan"))) {
        Write-Host "Gagal mengunduh Laravel. Cek koneksi internet lalu jalankan setup.bat lagi." -ForegroundColor Red
        exit 1
    }

    robocopy $lv $root /E /MOVE /NFL /NDL /NJH /NJS /NP | Out-Null
    if ($LASTEXITCODE -ge 8) { Write-Host "Gagal memindahkan file Laravel." -ForegroundColor Red; exit 1 }

    robocopy $ov $root /E /NFL /NDL /NJH /NJS /NP | Out-Null
    if ($LASTEXITCODE -ge 8) { Write-Host "Gagal menyalin file aplikasi." -ForegroundColor Red; exit 1 }

    Remove-Item $ov -Recurse -Force -ErrorAction SilentlyContinue
    Remove-Item $lv -Recurse -Force -ErrorAction SilentlyContinue
} else {
    Write-Host "1/4 Laravel sudah terpasang, dilewati." -ForegroundColor Yellow
}

# 2. Atur .env
Write-Host "2/4 Mengatur database di .env..." -ForegroundColor Yellow
$envFile = Join-Path $root ".env"
$envText = Get-Content $envFile -Raw
$set = [ordered]@{
    DB_CONNECTION = "mysql"; DB_HOST = "127.0.0.1"; DB_PORT = "3306"
    DB_DATABASE = "promo_toko"; DB_USERNAME = "root"; DB_PASSWORD = ""
    APP_TIMEZONE = "Asia/Jakarta"
}
foreach ($k in $set.Keys) {
    $pattern = "(?m)^[ \t]*#?[ \t]*$k=.*$"
    $line = "$k=" + $set[$k]
    if ([regex]::IsMatch($envText, $pattern)) {
        $envText = [regex]::Replace($envText, $pattern, $line)
    } else {
        $envText += "`n$line"
    }
}
Set-Content -Path $envFile -Value $envText -NoNewline

# 3. Buat database
Write-Host "3/4 Membuat database promo_toko..." -ForegroundColor Yellow
$mysql = Join-Path $xampp "mysql\bin\mysql.exe"
if (Test-Path $mysql) {
    & $mysql -u root -e "CREATE DATABASE IF NOT EXISTS promo_toko"
    if ($LASTEXITCODE -ne 0) {
        Write-Host "Gagal terhubung ke MySQL. Pastikan MySQL di XAMPP sudah Start, lalu jalankan setup.bat lagi." -ForegroundColor Red
        exit 1
    }
} else {
    Write-Host "mysql.exe tidak ditemukan. Buat database 'promo_toko' manual di phpMyAdmin, lalu tekan Enter." -ForegroundColor Red
    Read-Host
}

# 4. Tabel + data contoh, lalu jalankan
Write-Host "4/4 Membuat tabel dan data contoh..." -ForegroundColor Yellow
php artisan optimize:clear | Out-Null
if ($sudahTerpasang) {
    Write-Host ""
    Write-Host "Web ini sudah pernah dipasang. Data lama (produk, foto, promo, riwayat) masih tersimpan." -ForegroundColor Cyan
    $jawab = Read-Host "Hapus semua data dan isi ulang dengan data contoh? Ketik y untuk hapus, atau tekan Enter untuk MEMPERTAHANKAN data"
    if ($jawab -eq "y") {
        php artisan migrate:fresh --seed --force
    } else {
        php artisan migrate --force
    }
} else {
    php artisan migrate:fresh --seed --force
}
if ($LASTEXITCODE -ne 0) { Write-Host "Migrasi gagal. Kirim pesan error di atas ke Claude." -ForegroundColor Red; exit 1 }

Write-Host ""
Write-Host "SELESAI. Membuka http://127.0.0.1:8000 (tekan Ctrl+C untuk berhenti)" -ForegroundColor Green
Write-Host "Login: admin@toko.com / admin123" -ForegroundColor Green
Start-Process "http://127.0.0.1:8000"
php artisan serve
