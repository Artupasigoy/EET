<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        $stats = [
            'total' => Document::where('user_id', $user->id)->count(),
            'pending' => Document::where('user_id', $user->id)->where('status', 'pending')->count(),
            'signed' => Document::where('user_id', $user->id)->where('status', 'signed')->count(),
            'failed' => Document::where('user_id', $user->id)->where('status', 'failed')->count(),
        ];

        // Jika superuser, tampilkan statistik global
        if ($user->role === 'superuser') {
            $stats['total_all'] = Document::count();
            $stats['pending_all'] = Document::where('status', 'pending')->count();
        }

        $recentDocuments = Document::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'recentDocuments' => $recentDocuments,
        ])->title('Dashboard - E-Signature BSRE');
    }
}
