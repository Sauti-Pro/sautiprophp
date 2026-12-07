<?php

return [
    // Your API key from Developers > API keys
    'key' => env('SAUTIPRO_API_KEY'),

    // Leave empty for https://api.sautipro.co.ke. Resellers' clients use their provider's address.
    'url' => env('SAUTIPRO_URL'),

    'timeout' => env('SAUTIPRO_TIMEOUT', 30),
];
