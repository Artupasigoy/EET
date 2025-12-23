<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'superadmin@demo.test')->first();
if ($user) {
    $user->password = Hash::make('admin123');
    $user->save();
    echo "Password for superadmin@demo.test has been reset to admin123\n";
} else {
    echo "User superadmin@demo.test not found\n";
}
