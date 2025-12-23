<?php

return [
    'base_url' => env('BSRE_BASE_URL', 'https://esign-interop.bsr.e-gov.id/api/v2'),
    'username' => env('BSRE_USERNAME', ''),
    'password' => env('BSRE_PASSWORD', ''),
    'timeout' => env('BSRE_TIMEOUT', 60),
    'mock' => env('BSRE_MOCK', false),
    'logo_path' => env('BSRE_LOGO_PATH', public_path('assets/images/logo-bsre.png')),
];
