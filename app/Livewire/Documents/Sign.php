<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\SignatureLog;
use App\Services\BsreService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Sign extends Component
{
    public Document $document;

    // UI State
    public $passphrase = '';
    public $showPassphraseModal = false;
    public $errorMessage = '';
    public $isProcessing = false;

    // Signature Coordinates (from JS)
    public $page = 1;
    public $x = 0;
    public $y = 0;
    public $width = 100;
    public $height = 100; // Aspect ratio of QR usually
    public $pdfWidth = 0; // Needed to calculate relative position
    public $pdfHeight = 0;

    public function mount(Document $document)
    {
        $this->document = $document;

        // Authorization
        $this->authorize('view', $document);

        // Check if already signed
        if ($document->status === 'signed') {
            return redirect()->route('documents.index')->with('error', 'Dokumen sudah ditandatangani.');
        }

        if (!Auth::user()->nik && !Auth::user()->isSuperuser()) {
            session()->flash('error', 'Anda belum memiliki NIK. Hubungi admin untuk melengkapi profil.');
            return redirect()->route('dashboard');
        }
    }

    public function openSignModal($coords)
    {
        // $coords received from JS: { page, x, y, width, height, canvasWidth, canvasHeight }
        $this->page = $coords['page'];
        $this->x = $coords['x'];
        $this->y = $coords['y'];
        $this->width = $coords['width'];
        $this->height = $coords['height'];

        $this->showPassphraseModal = true;
        $this->errorMessage = '';

        // Reset pesan error sebelumnya
        $this->errorMessage = '';
        $this->passphrase = ''; // Added to clear passphrase
    }

    /**
     * Proses utama penandatanganan dokumen.
     * Dipanggil ketika form modal disubmit.
     * 
     * Note: Footer teks tidak ditambahkan karena BSrE sudah menambahkan
     * QR Code sebagai bukti keabsahan tanda tangan elektronik.
     */
    public function sign(BsreService $bsreService)
    {
        // Validasi input passphrase tidak boleh kosong
        $this->validate([
            'passphrase' => 'required',
        ]);

        $user = Auth::user();
        $this->errorMessage = '';
        $this->isProcessing = true;

        try {
            // Path file fisik dokumen asli yang akan ditandatangani
            $filePath = Storage::path($this->document->stored_filename);

            // Persiapkan posisi tanda tangan (koordinat dari canvas JS)
            $position = [
                'page' => $this->page,
                'x' => $this->x,
                'y' => $this->y,
                'width' => $this->width,
                'height' => $this->height,
            ];

            // Validasi: Pastikan NIK user tersedia (mandatory dari BSrE)
            if (empty($user->nik)) {
                $this->errorMessage = 'NIK tidak ditemukan. Lengkapi profil Anda terlebih dahulu.';
                return;
            }

            // Panggil service BSrE untuk melakukan tanda tangan
            // BSrE akan menambahkan QR Code sebagai bukti keabsahan
            $result = $bsreService->signWithQR($filePath, $user->nik, $this->passphrase, $position);

            if ($result['success']) {
                // Simpan file hasil tanda tangan (format: slug-original-name_signed_timestamp.pdf)
                $originalName = pathinfo($this->document->original_filename, PATHINFO_FILENAME);
                $safeName = \Illuminate\Support\Str::slug($originalName);
                $signedFilename = 'signed/' . $safeName . '_signed_' . time() . '.pdf';
                Storage::put($signedFilename, $result['file_content']);

                // Update status dokumen di database
                $this->document->update([
                    'status' => 'signed',
                    'signed_filename' => $signedFilename,
                    'signed_at' => now(),
                ]);

                // Buat log aktivitas tanda tangan
                SignatureLog::create([
                    'document_id' => $this->document->id,
                    'user_id' => $user->id,
                    'signer_nik' => $user->nik,
                    'signer_name' => $user->name,
                    'signed_at' => now(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);

                $this->showPassphraseModal = false;

                // Beri notifikasi sukses ke user
                session()->flash('success', 'Dokumen berhasil ditandatangani secara elektronik.');
                return redirect()->route('documents.index');
            } else {
                // Tampilkan pesan error dari BSrE jika gagal
                $this->errorMessage = $result['message'];

                // Log Failed Attempt
                SignatureLog::create([
                    'document_id' => $this->document->id,
                    'user_id' => $user->id,
                    'action' => 'sign',
                    'status' => 'failed',
                    'error_message' => $result['message'],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Sign Exception: ' . $e->getMessage());
            $this->errorMessage = 'Error: ' . $e->getMessage();
        } finally {
            $this->isProcessing = false;
        }
    }

    public function render()
    {
        return view('livewire.documents.sign')->title('Tanda Tangan Dokumen - E-Signature BSRE');
    }
}

