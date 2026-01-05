<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

DB::statement('DROP TRIGGER IF EXISTS update_user_role_after_insert');
DB::statement('DROP TRIGGER IF EXISTS update_user_role_after_update');
DB::statement('DROP TRIGGER IF EXISTS update_user_role_after_delete');

echo "✓ Semua trigger dihapus\n\n";

// Test lagi
$user = \App\Models\User::find(2);
$user->syncRoles(['admin']);
echo "✓ BERHASIL! User {$user->name} sekarang admin\n";
