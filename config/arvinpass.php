<?php

return [
    'api_key'        => env('ARVINPASS_API_KEY', ''),
    'base_url'       => env('ARVINPASS_BASE_URL', 'https://api.arvinpass.com'),
    'webhook_secret' => env('ARVINPASS_WEBHOOK_SECRET', ''),
    'verify_ssl'     => env('ARVINPASS_VERIFY_SSL', true),
];
