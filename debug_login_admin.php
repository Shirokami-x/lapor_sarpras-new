<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "=== DEBUG LOGIN ADMIN ===\n\n";

// Cek semua user dan rolenya
$users = User::with('roles')->get();

echo "SEMUA USER DAN ROLE:\n";
foreach ($users as $user) {
    $roleNames = $user->roles->pluck('name')->join(', ');
    echo "ID: {$user->id} | Name: {$user->name} | Email: {$user->email}\n";
    echo "  Roles: " . ($roleNames ?: 'TIDAK ADA ROLE') . "\n";
    echo "  hasRole('admin'): " . ($user->hasRole('admin') ? 'YES' : 'NO') . "\n";
    echo "  hasRole('petugas'): " . ($user->hasRole('petugas') ? 'YES' : 'NO') . "\n";
    echo "  hasRole('warga'): " . ($user->hasRole('warga') ? 'YES' : 'NO') . "\n\n";
}

echo "\n=== TABEL model_has_roles ===\n";
$assignments = DB::table('model_has_roles')
    ->join('users', 'model_has_roles.model_id', '=', 'users.id')
    ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
    ->select('users.name as user_name', 'users.email', 'roles.name as role_name', 'roles.id as role_id')
    ->get();

foreach ($assignments as $a) {
    echo "User: {$a->user_name} ({$a->email}) → Role: {$a->role_name} (role_id: {$a->role_id})\n";
}

echo "\n=== CLEAR PERMISSION CACHE ===\n";
app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
echo "✓ Cache cleared\n";

echo "\n=== FIX: Assign admin role ke user pertama ===\n";
$adminUser = User::first();
if ($adminUser) {
    $adminUser->syncRoles(['admin']);
    echo "✓ User {$adminUser->name} ({$adminUser->email}) di-assign role admin\n";
    
    // Verifikasi
    $adminUser->refresh();
    echo "Verifikasi hasRole('admin'): " . ($adminUser->hasRole('admin') ? 'YES' : 'NO') . "\n";
}
