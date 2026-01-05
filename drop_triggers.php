<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== HAPUS SEMUA TRIGGER DI model_has_roles ===\n\n";

$triggers = [
    'update_user_role_on_insert',
    'update_user_role_on_update',
    'update_user_role_on_delete',
];

foreach ($triggers as $trigger) {
    try {
        DB::statement("DROP TRIGGER IF EXISTS {$trigger}");
        echo "✓ Trigger '{$trigger}' dihapus\n";
    } catch (\Exception $e) {
        echo "✗ Error drop trigger '{$trigger}': " . $e->getMessage() . "\n";
    }
}

echo "\n=== CEK TRIGGER YANG TERSISA ===\n";
$remainingTriggers = DB::select("SHOW TRIGGERS LIKE 'model_has_roles'");
if (count($remainingTriggers) > 0) {
    foreach ($remainingTriggers as $t) {
        echo "- {$t->Trigger}\n";
    }
} else {
    echo "✓ Tidak ada trigger\n";
}

echo "\n=== TEST ASSIGN ROLE LAGI ===\n";
try {
    $user = \App\Models\User::find(2);
    $user->syncRoles(['warga']);
    echo "✓ BERHASIL! User {$user->name} sekarang role warga\n";
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
