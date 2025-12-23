<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Upload extends Component
{
    use WithFileUploads;

    public $file;
    public $isUploading = false;

    public function updatedFile()
    {
        $this->validate([
            'file' => 'required|mimes:pdf|max:10240', // Max 10MB
        ]);
    }

    public function save()
    {
        $this->validate([
            'file' => 'required|file|mimes:pdf|max:10240', // 10MB
        ]);

        if (empty(Auth::user()->nik)) {
            $this->addError('file', 'Anda harus melengkapi NIK pada profil sebelum mengupload dokumen.');
            return;
        }

        $this->isUploading = true;

        try {
            Log::info('Upload started for user ' . Auth::id());

            $originalFilename = $this->file->getClientOriginalName();
            $storedFilename = $this->file->store('documents');

            Log::info('File stored at ' . $storedFilename);

            $document = Document::create([
                'user_id' => Auth::id(),
                'original_filename' => $originalFilename,
                'stored_filename' => $storedFilename,
                'file_size' => $this->file->getSize(),
                'status' => 'pending',
                'signature_page' => 1,
            ]);

            Log::info('Document record created: ' . $document->id);

            session()->flash('success', 'Dokumen berhasil diupload.');
            return $this->redirect(route('documents.sign', ['document' => $document->id]), navigate: true);

        } catch (\Exception $e) {
            $this->addError('file', 'Gagal mengupload dokumen: ' . $e->getMessage());
        } finally {
            $this->isUploading = false;
        }
    }

    public function render()
    {
        return view('livewire.documents.upload')->title('Upload Dokumen - E-Signature BSRE');
    }
}
