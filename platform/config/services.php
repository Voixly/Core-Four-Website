<?php

return [
    'postmark' => ['token' => env('POSTMARK_TOKEN')],
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'resend' => [
        'key' => env('RESEND_API_KEY', env('RESEND_KEY')),
        'webhook_secret' => env('RESEND_WEBHOOK_SECRET'),
    ],
    'openai' => [
        'pixel_id' => env('OPENAI_PIXEL_ID', 'YBTSntYAJvAaEKGCCSpymM'),
        'conversions_key' => env('OPENAI_CONVERSIONS_API_KEY'),
    ],
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY', '0x4AAAAAAGf3-MDIzjG7tir7'),
        'secret' => env('TURNSTILE_SECRET_KEY'),
    ],
    'jobnimbus' => [
        'key' => env('JOBNIMBUS_API_KEY'),
        'actor' => env('JOBNIMBUS_ACTOR', 'bmedina@corefourroofing.com'),
        'sales_rep' => env('JOBNIMBUS_SALES_REP', 'Bryan Medina'),
        'location' => env('JOBNIMBUS_LOCATION', 'Core Four Roofing'),
        'record_type' => env('JOBNIMBUS_RECORD_TYPE', 'Customer'),
        'status' => env('JOBNIMBUS_STATUS', 'New'),
        'completed_status' => env('JOBNIMBUS_COMPLETED_STATUS', 'Completed'),
    ],
];
