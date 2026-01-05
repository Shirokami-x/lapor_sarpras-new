<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

// Ambil user pertama (shirokami hina)
$user = User::first();

if (!$user) {
    die("User tidak ditemukan!");
}

echo "User: {$user->name} ({$user->email})\n";
echo "Role sebelumnya: " . $user->roles->pluck('name')->join(', ') . "\n\n";

// Pastikan role admin ada
$adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

// Hapus role lama dan assign admin
$user->syncRoles(['admin']);

// Clear permission cache
app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

echo "✓ Role berhasil diubah menjadi: ADMIN\n";
echo "User {$user->name} sekarang adalah ADMIN.\n\n";

// Verifikasi
echo "Verifikasi:\n";
echo "hasRole('admin'): " . ($user->hasRole('admin') ? 'YES' : 'NO') . "\n";
echo "hasRole('warga'): " . ($user->hasRole('warga') ? 'YES' : 'NO') . "\n";

echo "\nSilakan login kembali dengan:\n";
echo "Email: {$user->email}\n";
