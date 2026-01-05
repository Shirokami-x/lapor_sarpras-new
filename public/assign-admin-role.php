<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $userId = $_POST['user_id'];
    
    $user = User::find($userId);
    if (!$user) {
        die("User tidak ditemukan!");
    }
    
    // Pastikan role admin ada
    $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    
    // Hapus semua role lama
    $user->roles()->detach();
    
    // Assign role admin
    $user->assignRole('admin');
    
    // Clear permission cache
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    
    echo "<h1 style='color:green'>✓ Berhasil!</h1>";
    echo "<p>User <strong>{$user->name}</strong> ({$user->email}) sekarang adalah ADMIN.</p>";
    echo "<p><a href='/debug_admin_user.php'>← Kembali</a></p>";
    echo "<p><a href='/login'>→ Login sebagai Admin</a></p>";
} else {
    header('Location: /debug_admin_user.php');
    exit;
}
