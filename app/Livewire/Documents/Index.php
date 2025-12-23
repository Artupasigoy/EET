<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function download($id)
    {
        $document = Document::findOrFail($id);
        
        // Authorization check
        if (Auth::user()->role !== 'superuser' && $document->user_id !== Auth::id()) {
            abort(403);
        }

        $path = $document->status === 'signed' ? $document->signed_filename : $document->stored_filename;
        
        if (!Storage::exists($path)) {
            $this->dispatch('error', 'File tidak ditemukan.');
            return;
        }

        return response()->download(Storage::path($path), $document->original_filename);
    }

    public function delete($id)
    {
        $document = Document::findOrFail($id);

        if (Auth::user()->role !== 'superuser' && $document->user_id !== Auth::id()) {
            abort(403);
        }

        // Delete physical files
        if (Storage::exists($document->stored_filename)) {
            Storage::delete($document->stored_filename);
        }
        if ($document->signed_filename && Storage::exists($document->signed_filename)) {
            Storage::delete($document->signed_filename);
        }

        $document->delete();
        $this->dispatch('success', 'Dokumen berhasil dihapus.');
    }

    public function render()
    {
        $user = Auth::user();
        
        $query = Document::query();

        if ($user->role !== 'superuser') {
            $query->where('user_id', $user->id);
        }

        if ($this->search) {
            $query->where('original_filename', 'like', '%' . $this->search . '%');
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $documents = $query->latest()->paginate(10);

        return view('livewire.documents.index', [
            'documents' => $documents
        ])->title('Dokumen Saya - E-Signature BSRE');
    }
}
