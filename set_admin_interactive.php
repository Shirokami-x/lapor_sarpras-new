<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "PILIH USER UNTUK DIJADIKAN ADMIN:\n\n";

$users = User::all();
foreach ($users as $i => $user) {
    echo ($i + 1) . ". {$user->name} ({$user->email})\n";
}

echo "\nMasukkan nomor user yang mau dijadikan admin: ";
$handle = fopen("php://stdin", "r");
$line = trim(fgets($handle));
fclose($handle);

$index = (int)$line - 1;

if (isset($users[$index])) {
    $user = $users[$index];
    $user->syncRoles(['admin']);
    
    // Clear cache
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    
    echo "\n✓ User {$user->name} ({$user->email}) sekarang adalah ADMIN\n";
    echo "\nSilakan login dengan:\n";
    echo "Email: {$user->email}\n";
    echo "\nDan logout dulu jika masih login, lalu login lagi.\n";
} else {
    echo "Nomor tidak valid!\n";
}
