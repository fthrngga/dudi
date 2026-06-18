<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$rows = \Illuminate\Support\Facades\DB::table('dudi_user')->get();
echo "=== PIVOT dudi_user ===\n";
foreach($rows as $r) {
    echo "dudi_id={$r->dudi_id} user_id={$r->user_id}\n";
}

$user = \App\Models\User::where('email', 'user.dudi@gmail.com')->first();
echo "\n=== user.dudi@gmail.com ===\n";
echo "id: {$user->id}, role: {$user->role}, name: {$user->name}\n";
echo "linked dudis: " . $user->dudis->count() . "\n";
foreach($user->dudis as $d) {
    echo "  - {$d->kode_dudi} ({$d->nama})\n";
}

echo "\n=== DUDI-UO8 ===\n";
$dudi = \App\Models\Dudi::where('kode_dudi', 'DUDI-UO8')->first();
if ($dudi) {
    echo "Found: {$dudi->nama}\n";
    echo "password_bawaan: {$dudi->password_bawaan}\n";
    echo "linked users count: " . $dudi->users()->count() . "\n";
    
    // Test accessor
    echo "user (accessor): " . ($dudi->user ? $dudi->user->email . ' (role: ' . $dudi->user->role . ')' : 'NULL') . "\n";
}
