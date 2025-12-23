<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BsreService
{
    protected $baseUrl;
    protected $username;
    protected $password;

    public function __construct()
    {
        $this->baseUrl = config('bsre.base_url');
        $this->username = config('bsre.username');
        $this->password = config('bsre.password');
        $this->isMock = config('bsre.mock', false); // Initialize isMock
    }

    /**
     * Sign PDF with QR Code using BSRE API
     */
    public function signWithQR($filePath, $nik, $passphrase, $position = [])
    {
        // Best Practice: Gunakan Mock Mode untuk Development/Testing
        if ($this->isMock) {
            Log::info('BSRE Mock Signing: ' . basename($filePath));

            // Dalam mode mock, kita kembalikan file asli (yang sudah ada footernya)
            // seolah-olah sudah ditandatangani oleh BSrE.
            return [
                'success' => true,
                'file_content' => file_get_contents($filePath),
                'message' => 'MOCK SIGNATURE SUCCESS'
            ];
        }

        try {
            $fileContent = file_get_contents($filePath);
            $base64File = base64_encode($fileContent);

            $payload = [
                'nik' => $nik,
                'passphrase' => $passphrase,
                'file' => $base64File,
                'tampilan' => 'visible',
                'page' => $position['page'] ?? 1,
                'image' => true, // Menggunakan QR Code default BSrE
                'xAxis' => $position['x'] ?? 100,
                'yAxis' => $position['y'] ?? 100,
                'width' => $position['width'] ?? 100,
                'height' => $position['height'] ?? 100,
            ];

            // TODO: Sesuaikan struktur payload dengan dokumentasi versi BSRE yang digunakan
            // NOTE: Struktur ini sangat bergantung pada dokumentasi BSRE yang bisa bervariasi.
            // Menggunakan struktur umum.

            // Jika endpoint adalah /api/v2/sign/pdf
            $endpoint = $this->baseUrl . '/sign/pdf';

            $response = Http::withBasicAuth($this->username, $this->password)
                ->timeout(config('bsre.timeout', 60))
                ->post($endpoint, $payload);

            if ($response->successful()) {
                // Mengembalikan konten file PDF yang sudah ditandatangani
                // Biasanya BSRE mengembalikan file binary atau base64
                // Asumsi: mengembalikan binary stream
                return [
                    'success' => true,
                    'file_content' => $response->body()
                ];
            }

            Log::error('BSRE Sign Error: ' . $response->body());

            // Format pesan error yang lebih jelas dari BSrE jika ada
            $errorMsg = 'Gagal melakukan tanda tangan ke BSrE.';
            if ($response->header('Content-Type') === 'application/json') {
                $json = $response->json();
                if (isset($json['error']))
                    $errorMsg .= ' ' . $json['error'];
            }

            return [
                'success' => false,
                'message' => $errorMsg . ' (' . $response->status() . ')'
            ];

        } catch (\Exception $e) {
            Log::error('BSRE Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Verifikasi dokumen PDF yang sudah ditandatangani.
     * Menggunakan endpoint /verify dari API BSrE.
     *
     * @param string $filePath Path file PDF yang akan diverifikasi
     * @return array Hasil verifikasi
     */
    public function verifyDocument($filePath)
    {
        try {
            $fileContent = file_get_contents($filePath);
            $base64File = base64_encode($fileContent);

            $endpoint = $this->baseUrl . '/verify';

            $response = Http::withBasicAuth($this->username, $this->password)
                ->timeout(config('bsre.timeout', 60))
                ->post($endpoint, [
                    'file' => $base64File
                ]);

            // Log response body untuk debugging
            Log::info('BSRE Verify Response: ' . $response->body());

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json() // Asumsi format respons JSON
                ];
            }

            return [
                'success' => false,
                'message' => 'Dokumen tidak valid atau gagal diverifikasi. (' . $response->status() . ') - ' . $response->body()
            ];

        } catch (\Exception $e) {
            Log::error('BSRE Verify Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat verifikasi: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Download dokumen yang sudah ditandatangani berdasarkan ID Dokumen BSrE.
     *
     * @param string $idDokumen ID Dokumen dari BSrE
     * @return array [success, file_content]
     */
    public function downloadDocument($idDokumen)
    {
        try {
            $endpoint = $this->baseUrl . '/sign/download/' . $idDokumen;

            $response = Http::withBasicAuth($this->username, $this->password)
                ->timeout(config('bsre.timeout', 60))
                ->get($endpoint);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'file_content' => $response->body()
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal mendownload dokumen. (' . $response->status() . ')'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cek status user BSrE berdasarkan NIK.
     *
     * @param string $nik NIK user
     * @return array [success, status (ACTIVE/EXPIRED/etc)]
     */
    public function checkUserStatus($nik)
    {
        try {
            // Endpoint to check status, e.g. /user/status/{nik}
            $endpoint = $this->baseUrl . '/user/status/' . $nik;

            // Debugging
            Log::info("Checking BSrE User Status for NIK: {$nik} at {$endpoint}");

            $response = Http::withBasicAuth($this->username, $this->password)
                ->timeout(config('bsre.timeout', 60))
                ->get($endpoint);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal mengecek status user. Status: ' . $response->status() . ' Body: ' . $response->body()
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
