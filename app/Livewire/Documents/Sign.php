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
        if (Auth::user()->role !== 'superuser' && $document->user_id !== Auth::id()) {
            abort(403);
        }

        // Check if already signed
        if ($document->status === 'signed') {
            return redirect()->route('documents.index')->with('error', 'Dokumen sudah ditandatangani.');
        }

        if (!Auth::user()->nik && Auth::user()->role !== 'superuser') {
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
        $this->passphrase = '';
    }

    public function sign(BsreService $bsreService)
    {
        $this->validate([
            'passphrase' => 'required',
        ]);

        $this->isProcessing = true;
        $this->errorMessage = '';

        try {
            $user = Auth::user();
            $filePath = Storage::path($this->document->stored_filename);

            // Prepare signature position logic
            // NOTE: BSRE usually expects absolute points (mm or dpi based) or pixel.
            // Coordinate conversion from Web Viewer (Pixels) to PDF Points is critical.
            // Usually PDF is 72 DPI. 
            // We'll trust the JS to send relative or converted coordinates, 
            // OR we pass coordinates as they are if BSRE API handles visual placement logic.
            
            // For now, passing raw values captured.
            $position = [
                'page' => $this->page,
                'x' => $this->x,
                'y' => $this->y,
                'width' => $this->width,
                'height' => $this->height,
            ];

            // Call BSRE Service
            $nik = $user->nik ?? '0000000000000000'; // Fallback for testing/admin
            $result = $bsreService->signWithQR($filePath, $nik, $this->passphrase, $position);

            if ($result['success']) {
                // Save signed file
                // Filename: signed_{original_name}
                $info = pathinfo($this->document->stored_filename);
                $signedFilename = $info['dirname'] . '/signed_' . $info['basename'];
                
                Storage::put($signedFilename, $result['file_content']);

                // Update Document
                $this->document->update([
                    'status' => 'signed',
                    'signed_filename' => $signedFilename,
                    'signed_at' => now(),
                    'signature_page' => $this->page,
                    'signature_x' => $this->x,
                    'signature_y' => $this->y,
                    'signature_width' => $this->width,
                    'signature_height' => $this->height,
                ]);

                // Log Activity
                SignatureLog::create([
                    'document_id' => $this->document->id,
                    'user_id' => $user->id,
                    'action' => 'sign',
                    'signature_position' => json_encode($position),
                    'status' => 'success',
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);

                session()->flash('success', 'Dokumen berhasil ditandatangani!');
                $this->redirect(route('documents.index'));
            } else {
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
