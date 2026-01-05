<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DATABASE CONFIG ===\n";
echo "Database: " . config('database.connections.mysql.database') . "\n";
echo "Host: " . config('database.connections.mysql.host') . "\n\n";

echo "=== SEMUA TABEL DI DATABASE ===\n";
$tables = DB::select('SHOW TABLES');
foreach ($tables as $table) {
    $tableName = array_values((array)$table)[0];
    echo "- {$tableName}\n";
}

echo "\n=== STRUKTUR LENGKAP TABEL 'roles' ===\n";
$columns = DB::select('SHOW FULL COLUMNS FROM roles');
foreach ($columns as $col) {
    echo "\nColumn: {$col->Field}\n";
    echo "  Type: {$col->Type}\n";
    echo "  Collation: {$col->Collation}\n";
    echo "  Null: {$col->Null}\n";
    echo "  Key: {$col->Key}\n";
    echo "  Default: " . ($col->Default ?? 'NULL') . "\n";
}

echo "\n=== DATA DI TABEL 'roles' ===\n";
$roles = DB::table('roles')->get();
foreach ($roles as $role) {
    echo "ID: {$role->id} | Name: {$role->name} | Guard: {$role->guard_name}\n";
}

echo "\n=== FORCE ALTER TABLE ===\n";
try {
    // Hapus index dulu jika ada masalah
    DB::statement("ALTER TABLE roles DROP INDEX roles_name_guard_name_unique");
    echo "✓ Index dihapus\n";
} catch (\Exception $e) {
    echo "Index mungkin tidak ada: " . $e->getMessage() . "\n";
}

try {
    DB::statement("ALTER TABLE roles MODIFY COLUMN `name` ENUM('admin', 'petugas', 'warga') NOT NULL");
    echo "✓ Kolom name berhasil diubah ke ENUM\n";
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

try {
    DB::statement("ALTER TABLE roles ADD UNIQUE KEY roles_name_guard_name_unique (`name`, `guard_name`)");
    echo "✓ Index ditambahkan kembali\n";
} catch (\Exception $e) {
    echo "Error menambah index: " . $e->getMessage() . "\n";
}

echo "\n=== CEK HASIL AKHIR ===\n";
$result = DB::select("SHOW COLUMNS FROM roles WHERE Field = 'name'");
foreach ($result as $column) {
    echo "Type FINAL: {$column->Type}\n";
}
