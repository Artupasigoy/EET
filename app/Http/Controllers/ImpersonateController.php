<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ImpersonateController extends Controller
{
    public function impersonate(User $user)
    {
        // 1. Strict Gate Check: Only Superuser can do this
        // We use Gate::authorize which throws 403 if failed
        Gate::authorize('superuser');

        // 2. Prevent impersonating self (redundant but good UX)
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda sudah login sebagai diri sendiri.');
        }

        // 3. Perform the login
        // Helper: You might want to store the original ID in session if you want a "Stop Impersonating" feature later.
        // For now, simple switch as requested.
        Auth::login($user);

        return redirect()->route('dashboard')->with('success', "Berhasil login sebagai {$user->name}.");
    }
}
