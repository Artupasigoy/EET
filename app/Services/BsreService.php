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
    }

    /**
     * Sign PDF with QR Code using BSRE API
     */
    public function signWithQR($filePath, $nik, $passphrase, $position, $options = [])
    {
        if (config('bsre.mock')) {
            Log::info('BSRE Mock: Signing document ' . $filePath);
            return [
                'success' => true,
                'file_content' => file_get_contents($filePath), // Return same file for mock
                'response_data' => ['mock' => true]
            ];
        }

        try {
            $fileContent = file_get_contents($filePath);
            $base64File = base64_encode($fileContent);

            $payload = [
                'file' => $base64File,
                'nik' => $nik,
                'passphrase' => $passphrase,
                'tampilan' => 'visible',
                'page' => (int) ($position['page'] ?? 1),
                'xAxis' => (float) ($position['x'] ?? 0),
                'yAxis' => (float) ($position['y'] ?? 0),
                'width' => (float) ($position['width'] ?? 100),
                'height' => (float) ($position['height'] ?? 40),
                'reason' => $options['reason'] ?? 'Tanda Tangan Elektronik',
                'location' => $options['location'] ?? 'Surabaya',
                'linkQR' => $options['linkQR'] ?? '',
                // Parameter 'image' if custom image needed
            ];

            // Handle API version variations (v1 vs v2 parameter names might differ slightly, using standard v2 params here)
            // Some BSRE implementations use 'signatureProperties' array instead of direct coords
            // Adjusting to common standard for /sign/pdf
            
            // Adjusting payload for /api/v2/sign/pdf usually requires specific structure
            // NOTE: This structure depends highly on exact BSRE documentation which can vary.
            // Using a generic structure often used.
            
            // If the endpoint is /api/v2/sign/pdf
            $endpoint = $this->baseUrl . '/sign/pdf';

            $response = Http::withBasicAuth($this->username, $this->password)
                ->timeout(60) // Signing takes time
                ->post($endpoint, $payload);

            if ($response->successful()) {
                // Determine if response is file download or JSON
                // Usually BSRE returns the signed PDF binary directly or a JSON with ID
                
                // Assuming it returns the PDF binary if successful (common in Esign Client v2)
                // Or sometimes it returns JSON. Let's check Content-Type.
                $contentType = $response->header('Content-Type');
                
                if (str_contains($contentType, 'application/pdf')) {
                    return [
                        'success' => true,
                        'file_content' => $response->body(),
                        'response_data' => []
                    ];
                }
                
                // Check if JSON
                $json = $response->json();
                if (isset($json['id_dokumen'])) {
                    // We might need to download it separately if only ID returned
                    return $this->downloadDocument($json['id_dokumen']);
                }
                
                // If it is binary but Header is generic
                if (strlen($response->body()) > 1000) {
                     return [
                        'success' => true,
                        'file_content' => $response->body(),
                        'response_data' => []
                    ];
                }

                return [
                    'success' => false,
                    'message' => 'Format responses tidak dikenali',
                    'debug' => $response->body()
                ];
            }

            Log::error('BSRE Sign Error', ['status' => $response->status(), 'body' => $response->body()]);
            
            // Try to parse error message
            $errorMessage = 'Gagal melakukan tanda tangan ke server BSRE.';
            try {
                $json = $response->json();
                if (isset($json['error'])) $errorMessage = $json['error'];
                if (isset($json['message'])) $errorMessage = $json['message'];
            } catch (\Exception $e) {}

            return [
                'success' => false,
                'message' => $errorMessage,
                'status_code' => $response->status()
            ];

        } catch (\Exception $e) {
            Log::error('BSRE Exception', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ];
        }
    }

    public function downloadDocument($idDokumen)
    {
        try {
            $endpoint = $this->baseUrl . '/sign/download/' . $idDokumen;
            
            $response = Http::withBasicAuth($this->username, $this->password)
                ->timeout(60)
                ->get($endpoint);

            if ($response->successful()) {
                 return [
                    'success' => true,
                    'file_content' => $response->body(),
                    'response_data' => ['id_dokumen' => $idDokumen]
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Gagal mendownload dokumen signed.'
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function verify($filePath)
    {
        if (config('bsre.mock')) {
             return [
                'success' => true,
                'data' => [
                    'details' => [
                        [
                            'info_signer' => [
                                'nama_signer' => 'MOCK USER (TEST)',
                                'nik' => '1234567890123456',
                                'issuer' => 'BSrE'
                            ]
                        ]
                    ]
                ]
            ];
        }

        try {
             $fileContent = file_get_contents($filePath);
            
            $response = Http::withBasicAuth($this->username, $this->password)
                ->attach('signed_file', $fileContent, 'document.pdf')
                ->post($this->baseUrl . '/verify/pdf');
                
            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Verifikasi gagal: ' . $response->body()
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function checkUserStatus($nik)
    {
         if (config('bsre.mock')) {
            return [
                'success' => true,
                'data' => ['status' => 'ACTIVE', 'nik' => $nik]
            ];
        }

        try {
            $response = Http::withBasicAuth($this->username, $this->password)
                ->get($this->baseUrl . '/user/status/' . $nik);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal mengecek status user.'
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
