<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('role', 'admin')->first();
if ($user) {
    $user->password = Hash::make('password123');
    $user->save();
    echo "Password untuk admin (".$user->email.") berhasil direset menjadi: password123\n";
} else {
    echo "User dengan role admin tidak ditemukan.\n";
}
