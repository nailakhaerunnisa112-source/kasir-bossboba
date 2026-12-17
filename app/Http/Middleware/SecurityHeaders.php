<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $r = $next($request);
        $r->headers->add([
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
        ]);
        // Halaman internal tidak boleh muncul di Google atau tersimpan di cache browser.
        if (! $request->routeIs('beranda', 'sitemap', 'robots')) {
            $r->headers->set('X-Robots-Tag', 'noindex, nofollow');
            $r->headers->set('Cache-Control', 'no-store, private');
        }

        return $r;
    }
}
