<?php
// ============================================
// DIAGNOSTIK SISTEM - Hapus file ini setelah selesai!
// ============================================

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "<h2>🔍 Diagnostik Sistem DUDI</h2>";
echo "<hr>";

// 1. PHP Version
echo "<h3>1. PHP Version</h3>";
echo "PHP: " . PHP_VERSION . "<br>";
echo "Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? '-') . "<br>";

// 2. Database Connection
echo "<h3>2. Database Connection</h3>";
try {
    DB::connection()->getPdo();
    echo "✅ Database: " . DB::connection()->getDatabaseName() . "<br>";
    echo "   Host: " . DB::connection()->getConfig('host') . "<br>";
} catch (Exception $e) {
    echo "❌ Database ERROR: " . $e->getMessage() . "<br>";
}

// 3. Cek tabel
echo "<h3>3. Cek Tabel Penting</h3>";
$tables = ['settings', 'dudis', 'mous', 'pkls', 'activity_logs', 'kategori_kerjasamas', 'mou_kategori', 'kurikulum_kategori', 'pembelajaran_kategori'];
foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        echo "✅ $table: $count baris<br>";
    } catch (Exception $e) {
        echo "❌ $table: TIDAK ADA - " . $e->getMessage() . "<br>";
    }
}

// 4. Storage
echo "<h3>4. Storage Check</h3>";
$storagePublic = __DIR__.'/storage';
if (is_dir($storagePublic)) {
    echo "✅ public/storage/ ada<br>";
    $logos = glob($storagePublic.'/logos/*');
    echo "   File logo: " . count($logos) . " file<br>";
    foreach ($logos as $l) {
        echo "   - " . basename($l) . " (" . round(filesize($l)/1024) . " KB)<br>";
    }
} elseif (is_link($storagePublic)) {
    echo "❌ public/storage masih symlink (tidak akan bekerja di InfinityFree)<br>";
} else {
    echo "❌ public/storage TIDAK ADA!<br>";
}

echo "<h3>5. Tes DashboardController</h3>";
try {
    $ctrl = app()->make(App\Http\Controllers\DashboardController::class);
    $result = $ctrl->index();
    echo "✅ DashboardController OK<br>";
} catch (Exception $e) {
    echo "❌ DashboardController ERROR: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<h3>6. .env Config</h3>";
echo "APP_URL: " . (env('APP_URL') ?? 'KOSONG') . "<br>";
echo "APP_ENV: " . (env('APP_ENV') ?? 'KOSONG') . "<br>";
echo "APP_DEBUG: " . (env('APP_DEBUG') ?? 'KOSONG') . "<br>";
echo "APP_KEY: " . (env('APP_KEY') ? 'TERISI' : 'KOSONG') . "<br>";

echo "<hr>";
echo "<small>Hapus file <strong>cek-error.php</strong> setelah selesai debugging!</small>";
