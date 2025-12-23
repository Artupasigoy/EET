<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\BsreService;
use App\Models\VerificationLog;
use Illuminate\Support\Facades\Auth;

class Verify extends Component
{
    use WithFileUploads;

    public $file;
    public $verificationResult = null;
    public $isLoading = false;
    public $errorMessage = '';

    public function updatedFile()
    {
        $this->validate([
            'file' => 'required|mimes:pdf|max:10240',
        ]);
        $this->verificationResult = null;
        $this->errorMessage = '';
    }

    public function verify(BsreService $bsreService)
    {
        $this->validate([
            'file' => 'required|mimes:pdf|max:10240',
        ]);

        $this->isLoading = true;
        $this->errorMessage = '';
        $this->verificationResult = null;

        try {
            $path = $this->file->getRealPath();
            $result = $bsreService->verify($path);

            if ($result['success']) {
                $this->verificationResult = $result['data'];
                
                // Log Verification
                VerificationLog::create([
                    'user_id' => Auth::id(), // Nullable
                    'filename' => $this->file->getClientOriginalName(),
                    'is_valid' => true, // Simplification, should parse result
                    'ip_address' => request()->ip(),
                    'signer_name' => $this->parseSignerName($result['data']),
                    'signer_info' => json_encode($result['data']),
                ]);
            } else {
                $this->errorMessage = $result['message'];
                 
                // Log Failed Verification
                VerificationLog::create([
                    'user_id' => Auth::id(),
                    'filename' => $this->file->getClientOriginalName(),
                    'is_valid' => false,
                    'notes' => $result['message'],
                    'ip_address' => request()->ip(),
                ]);
            }

        } catch (\Exception $e) {
            $this->errorMessage = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        } finally {
            $this->isLoading = false;
        }
    }
    
    // Helper to extract signer name from complex BSRE JSON structure
    private function parseSignerName($data)
    {
        // Structure depends on BSRE API version
        // Usually: details[0].info_signer.nama_signer
        try {
            if (isset($data['details'][0]['info_signer']['nama_signer'])) {
                return $data['details'][0]['info_signer']['nama_signer'];
            }
            // Fallback parsing logic can be added here
            return 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    public function render()
    {
        return view('livewire.documents.verify')->title('Verifikasi Dokumen - E-Signature BSRE');
    }
}
