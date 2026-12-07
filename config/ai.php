<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Active AI Provider
    |--------------------------------------------------------------------------
    | Supported: "openai", "gemini", "simulated"
    | In production, "simulated" should NOT be used; if credentials are missing,
    | the UI will inform the analyst and manual registration remains available.
    */
    'provider' => env('AI_PROVIDER', 'simulated'),

    'timeout' => (int) env('AI_TIMEOUT', 15),

    'rate_limit_per_minute' => (int) env('AI_RATE_LIMIT_PER_MINUTE', 20),

    'providers' => [
        'openai' => [
            'api_key' => env('OPENAI_API_KEY'),
            'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
            'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        ],
        'gemini' => [
            'api_key' => env('GEMINI_API_KEY'),
            'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
            'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        ],
        'simulated' => [
            'model' => 'ardila-regex-simulator-v1',
        ],
    ],
];
