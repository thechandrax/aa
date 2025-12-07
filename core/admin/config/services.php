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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID') ?: '183040144602-lgn4b0d950b90iedr5a9e4259ojafvmg.apps.googleusercontent.com',
        'client_secret' => env('GOOGLE_CLIENT_SECRET') ?: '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',
        'redirect' => 'http://localhost:3000/callback/google',
    ],

    'currencylayer' => [
        'access_key' => 'd6f1f5257c90c01f68536a1bee835843',
    ],

    'ai' => [
        'gemini' => [
            'api_url' => 'https://generativelanguage.googleapis.com/v1beta/models',
            'api_key' => 'AIzaSyDnITTLVaFNVpMkZ_5Xx3ezADRdwL7WfKQ',
            'model' => 'gemini-2.5-flash',
            'timeout' => 3, // in minutes
            'is_active' => true,
        ],
        'deepseek' => [
            'api_url' => 'https://api.deepseek.com/v1/chat/completions',
            'api_key' => 'sk-fe0007d37b4f4ef18e1bccdc2e619383',
            'model' => 'deepseek-chat',
            'timeout' => 3, // in minutes
            'is_active' => false,
        ],
        'openai' => [
            'api_url' => 'https://api.openai.com/v1/chat/completions',
            'api_key' => 'AIzaSyDnITTLVaFNVpMkZ_5Xx3ezADRdwL7WfKQ',
            'model' => 'openai-2.5-flash',
            'timeout' => 3, // in minutes
            'is_active' => false,
        ],
    ]

];
