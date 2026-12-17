<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Trusted reverse proxies
    |--------------------------------------------------------------------------
    |
    | Vercel terminates TLS before forwarding requests to the Laravel container.
    | Trust the immediate proxy only in Vercel so Laravel honors the original
    | HTTPS scheme and does not generate HTTP redirects behind the edge.
    |
    */
    'proxies' => env('TRUSTED_PROXIES', env('VERCEL') ? '*' : null),
];
