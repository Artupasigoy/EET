<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ImpersonateController;

// Mock Request
$controller = new ImpersonateController();

// 1. Setup Users
$superuser = new User(['role' => User::ROLE_SUPERUSER, 'name' => 'Super']);
$superuser->id = 1;

$admin = new User(['role' => User::ROLE_ADMIN, 'name' => 'Admin']);
$admin->id = 2;

$targetUser = new User(['role' => User::ROLE_USER, 'name' => 'Target']);
$targetUser->id = 3;

echo "=== Testing Impersonation Security ===\n";

// Test 1: Superuser CAN impersonate
Auth::login($superuser);
try {
    // We cannot fully test the controller action because it uses global function helpers and return types that expect HTTP.
    // Instead we test the Gate mechanism it uses.
    $canImpersonate = Gate::allows('superuser');
    echo "Superuser Gate Check: " . ($canImpersonate ? "PASS" : "FAIL") . "\n";
} catch (\Exception $e) {
    echo "Superuser Gate Check: ERROR " . $e->getMessage() . "\n";
}

// Test 2: Admin CANNOT impersonate
Auth::login($admin);
try {
    $canImpersonate = Gate::allows('superuser');
    echo "Admin Gate Check: " . (!$canImpersonate ? "PASS" : "FAIL") . "\n";
} catch (\Exception $e) {
    echo "Admin Gate Check: ERROR " . $e->getMessage() . "\n";
}

// Test 3: User CANNOT impersonate
Auth::login($targetUser);
try {
    $canImpersonate = Gate::allows('superuser');
    echo "User Gate Check: " . (!$canImpersonate ? "PASS" : "FAIL") . "\n";
} catch (\Exception $e) {
    echo "User Gate Check: ERROR " . $e->getMessage() . "\n";
}
