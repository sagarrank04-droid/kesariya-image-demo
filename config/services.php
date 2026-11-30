<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Kesariya AI — VTON Provider Configuration
    |--------------------------------------------------------------------------
    |
    | VTON_PROVIDER options:
    |   "modal"     — Modal.com deployed CatVTON/IDM-VTON worker
    |   "replicate" — Replicate.com hosted CatVTON API
    |   "local"     — Local PHP GD fallback (demo only)
    |
    */

    'vton' => [
        'provider' => env('VTON_PROVIDER', 'local'),
    ],

    // Modal.com — deploy your own CatVTON worker
    'modal' => [
        'vton_endpoint' => env('MODAL_VTON_ENDPOINT'),       // https://xyz--kesariya-vton.modal.run
        'secret'        => env('MODAL_WEBHOOK_SECRET', ''),  // optional signing secret
    ],

    // Replicate.com — hosted CatVTON (no deployment needed)
    'replicate' => [
        'api_token'  => env('REPLICATE_API_TOKEN'),
        'vton_model' => env('REPLICATE_VTON_MODEL', 'cuuupid/cat-vton'),
        'version'    => env('REPLICATE_VTON_VERSION', ''),
    ],

];
