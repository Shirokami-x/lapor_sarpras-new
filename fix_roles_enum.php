<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CEK STRUKTUR KOLOM 'name' DI TABEL 'roles' ===\n\n";

$result = DB::select("SHOW COLUMNS FROM roles WHERE Field = 'name'");

foreach ($result as $column) {
    echo "Field: {$column->Field}\n";
    echo "Type: {$column->Type}\n";
    echo "Null: {$column->Null}\n";
    echo "Key: {$column->Key}\n";
    echo "Default: {$column->Default}\n";
    echo "Extra: {$column->Extra}\n";
}

echo "\n=== UBAH KE ENUM ===\n";

try {
    DB::statement("ALTER TABLE roles MODIFY COLUMN name ENUM('admin', 'petugas', 'warga') NOT NULL");
    echo "✓ Berhasil! Kolom 'name' sekarang adalah ENUM('admin', 'petugas', 'warga')\n";
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n=== CEK LAGI SETELAH DIUBAH ===\n\n";

$result = DB::select("SHOW COLUMNS FROM roles WHERE Field = 'name'");

foreach ($result as $column) {
    echo "Type sekarang: {$column->Type}\n";
}
