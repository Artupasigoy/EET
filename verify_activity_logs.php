<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

// Setup Users
$superuser = new User(['role' => User::ROLE_SUPERUSER, 'name' => 'Super', 'id' => 1]);
$admin = new User(['role' => User::ROLE_ADMIN, 'name' => 'Admin', 'id' => 2]);
$user = new User(['role' => User::ROLE_USER, 'name' => 'User', 'id' => 3]);

echo "=== Testing Activity Log Access ===\n";

// Test 1: Superuser Access
Auth::login($superuser);
$canAccess = Gate::allows('superuser'); // The controller uses authorize('superuser')
echo "Superuser Gate Check: " . ($canAccess ? "PASS" : "FAIL") . "\n";

// Test 2: Admin Access
Auth::login($admin);
$canAccess = Gate::allows('superuser');
echo "Admin Gate Check: " . (!$canAccess ? "PASS" : "FAIL") . "\n";

// Test 3: Standard User Access
Auth::login($user);
$canAccess = Gate::allows('superuser');
echo "User Gate Check: " . (!$canAccess ? "PASS" : "FAIL") . "\n";

echo "\nNote: This confirms security gates. Visual verification is needed to check if data loads correctly.\n";
