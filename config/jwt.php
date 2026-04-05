<?php

return [
    'secret' => env('JWT_SECRET'),
    'ttl' => (int) env('JWT_TTL', 3600),
    'algo' => env('JWT_ALGO', 'HS256'),
    'issuer'      => 'glam_identity',

    'private_key' => file_exists(env('JWT_PRIVATE_KEY')) ? file_get_contents(env('JWT_PRIVATE_KEY')) : null,
    'public_key'  => file_exists(env('JWT_PUBLIC_KEY')) ? file_get_contents(env('JWT_PUBLIC_KEY')) : null,
];
