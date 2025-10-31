<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    'paths' => ['*'], // aplica a todas as rotas
    'allowed_methods' => ['*'], // permite GET, POST, etc
    'allowed_origins' => ['http://127.0.0.1:8000'], // origem do frontend
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'], // permite todos os headers
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,

];
