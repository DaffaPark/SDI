<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // 'keycloak' => [
    //     'client_id' => env('KEYCLOAK_CLIENT_ID'),
    //     'client_secret' => env('KEYCLOAK_CLIENT_SECRET'),
    //     'redirect' => env('KEYCLOAK_REDIRECT_URI'),
    //     'base_url' => env('KEYCLOAK_BASE_URL'),
    //     'realm' => env('KEYCLOAK_REALM'),
    // ],

    'keycloak' => [
        'base_url' => env('KEYCLOAK_BASE_URL'),
        'realm'    => env('KEYCLOAK_REALM'),
        'client_id' => env('KEYCLOAK_ADMIN_CLIENT_ID', 'sdi-admin-api'),
        'client_secret' => env('KEYCLOAK_ADMIN_CLIENT_SECRET'),
    ],

    'api' => [
        'base_url' => env('API_BASE_URL', 'http://localhost/api/v1'),
    ],

    'auth_service' => [
        'url' => env('AUTH_SERVICE_URL', 'http://localhost/auth'),
    ],
];
