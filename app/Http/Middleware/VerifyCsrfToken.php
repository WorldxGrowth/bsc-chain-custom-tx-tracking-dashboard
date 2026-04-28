<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
     protected $except = [
       
       // create_payment api code
        'user/create_payment.php',
    'api/v1/payments/create',
    '/pwa/event',// (NEW) PWA tracking endpoint (sendBeacon/POST)
    '/raz-webhook',
    '/web/publicSupport',
    
    // Alchemy Webhook Routes - ADD THESE LINES
    'api/v2/webhooks/alchemy',
    'webhooks/alchemy',
    'webhooks/*',
    
    // RazCrypto Webhook Routes - ADD THESE
        'webhook/razcrypto',
        'webhook/*',
    
    '/support/ask',
    '/support/feedback',
    'support/*'
    ];
}
