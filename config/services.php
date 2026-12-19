<?php

$orcidHost = env('ORCID_SANDBOX', false) ? 'https://sandbox.orcid.org' : 'https://orcid.org';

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

    'google' => [
        'client_id'=>env('GOOGLE_CLIENT_ID'), 'client_secret'=>env('GOOGLE_CLIENT_SECRET'),
        'authorize'=>'https://accounts.google.com/o/oauth2/v2/auth', 'token'=>'https://oauth2.googleapis.com/token',
        'scope'=>'openid email profile',
    ],
    'orcid' => [
        'client_id'=>env('ORCID_CLIENT_ID'), 'client_secret'=>env('ORCID_CLIENT_SECRET'),
        'authorize'=>$orcidHost.'/oauth/authorize', 'token'=>$orcidHost.'/oauth/token',
        'scope'=>'/authenticate',
    ],
    'paper_sheet' => [
        'id' => env('AAMAS_PAPER_SHEET_ID'),
        'range' => env('AAMAS_PAPER_SHEET_RANGE', 'A:Z'),
        'client_id' => env('AAMAS_PAPER_SHEET_CLIENT_ID'),
        'client_secret' => env('AAMAS_PAPER_SHEET_CLIENT_SECRET'),
        'refresh_token' => env('AAMAS_PAPER_SHEET_REFRESH_TOKEN'),
    ],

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

];
