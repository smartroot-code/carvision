<?php
return [
    'ai_engine_url' => env('AI_ENGINE_URL', 'http://localhost:8000'),
    'shared_secret' => env('CARVISION_SHARED_SECRET', 'troque-este-segredo'),
    'callback_base_url' => env('CARVISION_CALLBACK_URL', 'http://laravel:8000'),
    'code_version' => env('CARVISION_CODE_VERSION', 'dev'),
];
