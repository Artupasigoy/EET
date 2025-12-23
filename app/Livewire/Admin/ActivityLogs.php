<?php

namespace App\Livewire\Admin;

use App\Models\SignatureLog;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityLogs extends Component
{
    use WithPagination, AuthorizesRequests;

    public $search = '';
    public $perPage = 10;

    /**
     * Pastikan hanya Superuser yang dapat mengakses log aktivitas sistem.
     */
    public function mount()
    {
        $this->authorize('superuser');
    }

    /**
     * Reset halaman ke nomor 1 setiap kali input pencarian berubah.
     */
    public function updatedSearch()
    {
        $this->resetPage();
    }

    /**
     * Reset halaman ke nomor 1 setiap kali jumlah data per halaman diubah.
     */
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    /**
     * Mengambil data log dari database dengan filter pencarian dan pagination.
     */
    public function render()
    {
        $query = SignatureLog::with(['user', 'document'])
            ->latest();

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('user', function ($inner) {
                    $inner->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                })->orWhereHas('document', function ($inner) {
                    $inner->where('original_filename', 'like', '%' . $this->search . '%');
                });
            });
        }

        $logs = $query->paginate($this->perPage);

        return view('livewire.admin.activity-logs', [
            'logs' => $logs
        ])->title('Log Aktivitas Sistem - E-Signature BSRE');
    }
}
