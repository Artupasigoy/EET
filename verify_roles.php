<?php

use App\Models\User;
use App\Models\Document;
use Illuminate\Support\Facades\Gate;

// Setup Dummy Users
$superuser = new User(['role' => User::ROLE_SUPERUSER, 'name' => 'Super']);
$superuser->id = 1;

$admin = new User(['role' => User::ROLE_ADMIN, 'name' => 'Admin']);
$admin->id = 2;

$user = new User(['role' => User::ROLE_USER, 'name' => 'User']);
$user->id = 3;

$otherUser = new User(['role' => User::ROLE_USER, 'name' => 'Other']);
$otherUser->id = 4;

// Setup Dummy Document
$docOwnedByUser = new Document();
$docOwnedByUser->id = 1;
$docOwnedByUser->user_id = 3;
$docOwnedByUser->original_filename = 'test.pdf';

$output = "=== Testing UserPolicy ===\n";

// 1. Can Superuser view Users?
$output .= "Superuser viewAny User: " . (Gate::forUser($superuser)->allows('viewAny', User::class) ? 'PASS' : 'FAIL') . "\n";

// 2. Can Admin view Users?
$output .= "Admin viewAny User: " . (Gate::forUser($admin)->allows('viewAny', User::class) ? 'PASS' : 'FAIL') . "\n";

// 3. Can User view Users? 
$output .= "User viewAny User: " . (Gate::forUser($user)->denies('viewAny', User::class) ? 'PASS' : 'FAIL') . "\n";

// 4. Update Rule: Admin can update User?
$output .= "Admin update User: " . (Gate::forUser($admin)->allows('update', $user) ? 'PASS' : 'FAIL') . "\n";

// 5. Update Rule: Admin can update Superuser? (Should FAIL)
$output .= "Admin update Superuser: " . (Gate::forUser($admin)->denies('update', $superuser) ? 'PASS' : 'FAIL') . "\n";

$output .= "\n=== Testing DocumentPolicy ===\n";

// 1. Superuser can view any document?
$output .= "Superuser view Document: " . (Gate::forUser($superuser)->allows('view', $docOwnedByUser) ? 'PASS' : 'FAIL') . "\n";

// 2. Owner can view own document?
$output .= "Debug: User ID type: " . gettype($user->id) . " Value: " . $user->id . "\n";
$output .= "Debug: Doc User ID type: " . gettype($docOwnedByUser->user_id) . " Value: " . $docOwnedByUser->user_id . "\n";
$output .= "Owner view Document: " . (Gate::forUser($user)->allows('view', $docOwnedByUser) ? 'PASS' : 'FAIL') . "\n";

// 3. Other user can view document? (Should FAIL)
$output .= "Other User view Document: " . (Gate::forUser($otherUser)->denies('view', $docOwnedByUser) ? 'PASS' : 'FAIL') . "\n";

// 4. Owner can delete own document?
$output .= "Owner delete Document: " . (Gate::forUser($user)->allows('delete', $docOwnedByUser) ? 'PASS' : 'FAIL') . "\n";

file_put_contents(__DIR__ . '/verify_result.txt', $output);
echo "Verification complete. Check verify_result.txt\n";
