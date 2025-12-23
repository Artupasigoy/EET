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

    /**
     * Verify user can access the document (owner or superuser)
     */
    private function authorizeDocument(Document $document): void
    {
        $this->authorize('view', $document);
    }

    public function download($id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('view', $document);

        $path = $document->status === 'signed' ? $document->signed_filename : $document->stored_filename;

        if (!Storage::exists($path)) {
            $this->dispatch('error', 'File tidak ditemukan.');
            return;
        }

        $downloadName = $document->original_filename;
        if ($document->status === 'signed') {
            $info = pathinfo($document->original_filename);
            $downloadName = $info['filename'] . '_signed.' . $info['extension'];
        }

        return response()->download(Storage::path($path), $downloadName);
    }

    public function delete($id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('delete', $document);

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

        // Superuser sees all files, others only their own
        if (!$user->isSuperuser()) {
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
