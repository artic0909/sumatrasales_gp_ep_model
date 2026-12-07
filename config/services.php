<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'facebook' => [
        'page_access_token' => env('FB_PAGE_ACCESS_TOKEN'),
        'pixel_id' => env('FB_PIXEL_ID'),
        'capi_access_token' => env('FB_CAPI_ACCESS_TOKEN'),
        'webhook_verify_token' => env('FB_WEBHOOK_VERIFY_TOKEN', 'sumatra_sales_fb_verify_token_2026'),
        'ad_account_id' => env('FB_AD_ACCOUNT_ID'),
    ],

    'twilio' => [
        'account_sid' => env('TWILIO_ACCOUNT_SID'),
        'sid' => env('TWILIO_SID', env('TWILIO_ACCOUNT_SID')),
        'auth_token' => env('TWILIO_AUTH_TOKEN'),
        'whatsapp_number' => env('TWILIO_WHATSAPP_NUMBER'),
        'whatsapp_account_id' => env('TWILIO_WHATSAPP_ACCOUNT_ID'),
        'messaging_service_sid' => env('TWILIO_MESSAGING_SERVICE_SID'),
    ],

];
