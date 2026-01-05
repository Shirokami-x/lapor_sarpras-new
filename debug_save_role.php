<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

echo "=== DEBUG SAVE USER ROLE ===\n\n";

// Test insert role warga
echo "Test 1: Insert role assignment...\n";
try {
    // Cek apakah role warga ada
    $wargaRole = Role::where('name', 'warga')->first();
    if (!$wargaRole) {
        echo "✗ Role 'warga' tidak ditemukan di tabel roles!\n";
        echo "Membuat role warga...\n";
        $wargaRole = Role::create(['name' => 'warga', 'guard_name' => 'web']);
        echo "✓ Role warga dibuat (ID: {$wargaRole->id})\n";
    } else {
        echo "✓ Role warga ditemukan (ID: {$wargaRole->id})\n";
    }
    
    // Test assign ke user ID 1
    echo "\nTest 2: Assign role ke user ID 1...\n";
    $user = \App\Models\User::find(1);
    if ($user) {
        DB::table('model_has_roles')->insert([
            'role_id' => $wargaRole->id,
            'model_type' => 'App\\Models\\User',
            'model_id' => $user->id
        ]);
        echo "✓ Berhasil insert ke model_has_roles\n";
    }
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
    echo "SQL State: " . $e->getCode() . "\n";
}

echo "\n=== CEK STRUKTUR TABEL roles ===\n";
$columns = DB::select("SHOW COLUMNS FROM roles WHERE Field = 'name'");
foreach ($columns as $col) {
    echo "Type: {$col->Type}\n";
    echo "Null: {$col->Null}\n";
    echo "Default: " . ($col->Default ?? 'NULL') . "\n";
}

echo "\n=== CEK DATA roles ===\n";
$roles = DB::table('roles')->get();
foreach ($roles as $role) {
    echo "ID: {$role->id} | Name: '{$role->name}' | Guard: {$role->guard_name}\n";
}

echo "\n=== CEK model_has_roles ===\n";
$assignments = DB::table('model_has_roles')->get();
if ($assignments->count() > 0) {
    foreach ($assignments as $a) {
        echo "User ID: {$a->model_id} → Role ID: {$a->role_id}\n";
    }
} else {
    echo "Tabel kosong\n";
}

echo "\n=== TEST: Buat role petugas jika belum ada ===\n";
try {
    $petugasRole = Role::firstOrCreate(['name' => 'petugas', 'guard_name' => 'web']);
    echo "✓ Role petugas ready (ID: {$petugasRole->id})\n";
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
