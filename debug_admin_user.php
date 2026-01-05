<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Debug User Admin</h1>";

// Ambil user yang email/username mengandung 'admin'
$adminUsers = User::where('email', 'like', '%admin%')
    ->orWhere('username', 'like', '%admin%')
    ->get();

echo "<h2>Users dengan kata 'admin':</h2>";
if ($adminUsers->count() > 0) {
    foreach ($adminUsers as $user) {
        echo "<div style='background:#f3f4f6;padding:15px;margin:10px 0;border-radius:8px'>";
        echo "<p><strong>ID:</strong> {$user->id}</p>";
        echo "<p><strong>Name:</strong> {$user->name}</p>";
        echo "<p><strong>Email:</strong> {$user->email}</p>";
        echo "<p><strong>Username:</strong> {$user->username}</p>";
        
        // Cek roles
        echo "<h4>Roles:</h4>";
        $roles = $user->roles;
        if ($roles->count() > 0) {
            echo "<ul>";
            foreach ($roles as $role) {
                echo "<li style='color:green'><strong>{$role->name}</strong> (ID: {$role->id})</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color:red'>⚠ TIDAK ADA ROLE!</p>";
        }
        
        // Test hasRole
        echo "<h4>Role Checks:</h4>";
        echo "<p>hasRole('admin'): " . ($user->hasRole('admin') ? '✅ YES' : '❌ NO') . "</p>";
        echo "<p>hasRole('petugas'): " . ($user->hasRole('petugas') ? '✅ YES' : '❌ NO') . "</p>";
        echo "<p>hasRole('resident'): " . ($user->hasRole('resident') ? '✅ YES' : '❌ NO') . "</p>";
        echo "</div>";
    }
} else {
    echo "<p>Tidak ada user dengan kata 'admin'</p>";
}

echo "<hr>";
echo "<h2>Semua Users dengan Roles:</h2>";
$allUsers = User::with('roles')->get();
foreach ($allUsers as $user) {
    $roleNames = $user->roles->pluck('name')->join(', ');
    $roleColor = $user->hasRole('admin') ? 'green' : ($user->hasRole('petugas') ? 'blue' : 'gray');
    echo "<p style='color:{$roleColor}'><strong>{$user->name}</strong> ({$user->email}) - Roles: " . ($roleNames ?: 'NONE') . "</p>";
}

echo "<hr>";
echo "<h2>Actions:</h2>";
echo "<p>Jika user admin tidak punya role 'admin', klik tombol di bawah:</p>";

// Form untuk assign role admin
echo "<form method='POST' action='/assign-admin-role.php' style='margin:20px 0'>";
echo "<label>Pilih User untuk dijadikan Admin:</label><br>";
echo "<select name='user_id' style='padding:8px;margin:10px 0;width:300px'>";
foreach ($allUsers as $u) {
    $selected = $u->hasRole('admin') ? 'selected' : '';
    echo "<option value='{$u->id}' {$selected}>{$u->name} ({$u->email})</option>";
}
echo "</select><br>";
echo "<button type='submit' style='padding:10px 20px;background:#2563eb;color:white;border:none;border-radius:8px;cursor:pointer'>Assign Role Admin</button>";
echo "</form>";
