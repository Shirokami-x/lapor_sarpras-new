<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== STRUKTUR TABEL model_has_roles ===\n\n";
$columns = DB::select('SHOW COLUMNS FROM model_has_roles');
foreach ($columns as $col) {
    echo "Field: {$col->Field}\n";
    echo "  Type: {$col->Type}\n";
    echo "  Null: {$col->Null}\n";
    echo "  Key: {$col->Key}\n";
    echo "  Default: " . ($col->Default ?? 'NULL') . "\n\n";
}

echo "=== PERBAIKI: Hapus kolom role_name jika ada ===\n";
try {
    $hasRoleName = DB::select("SHOW COLUMNS FROM model_has_roles WHERE Field = 'role_name'");
    if (count($hasRoleName) > 0) {
        echo "Kolom role_name ditemukan, menghapus...\n";
        DB::statement("ALTER TABLE model_has_roles DROP COLUMN role_name");
        echo "✓ Kolom role_name berhasil dihapus\n";
    } else {
        echo "✓ Kolom role_name tidak ada (sudah benar)\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n=== STRUKTUR SETELAH PERBAIKAN ===\n";
$columns = DB::select('SHOW COLUMNS FROM model_has_roles');
foreach ($columns as $col) {
    echo "- {$col->Field} ({$col->Type})\n";
}
