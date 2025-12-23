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

        // Optimized: Single query with aggregates
        $userStats = Document::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'signed' THEN 1 ELSE 0 END) as signed,
            SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed
        ")->where('user_id', $user->id)->first();

        $stats = [
            'total' => $userStats->total ?? 0,
            'pending' => $userStats->pending ?? 0,
            'signed' => $userStats->signed ?? 0,
            'failed' => $userStats->failed ?? 0,
        ];

        // Global stats for superuser
        if ($user->isSuperuser()) {
            $globalStats = Document::selectRaw("
                COUNT(*) as total_all,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_all
            ")->first();

            $stats['total_all'] = $globalStats->total_all ?? 0;
            $stats['pending_all'] = $globalStats->pending_all ?? 0;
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
