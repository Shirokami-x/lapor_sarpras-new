<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Update role 'resident' jadi 'warga'
$updated = DB::table('roles')->where('name', 'resident')->update(['name' => 'warga']);

echo "✓ {$updated} role 'resident' berhasil diubah jadi 'warga'\n";

// Tampilkan semua roles sekarang
$roles = DB::table('roles')->get();
echo "\nDaftar roles sekarang:\n";
foreach ($roles as $role) {
    echo "- {$role->name} (ID: {$role->id})\n";
}
