<?php

return [
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false) === true || env('MIDTRANS_IS_PRODUCTION', false) === 'true',
    'server_key'    => env('MIDTRANS_SERVER_KEY'),
    'client_key'    => env('MIDTRANS_CLIENT_KEY'),
    'is_sanitized'  => env('MIDTRANS_IS_SANITIZED', true) === true || env('MIDTRANS_IS_SANITIZED', true) === 'true',
    'is_3ds'        => env('MIDTRANS_IS_3DS', true) === true || env('MIDTRANS_IS_3DS', true) === 'true',
];

