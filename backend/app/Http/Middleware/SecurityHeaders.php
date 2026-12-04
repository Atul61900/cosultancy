<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds defence-in-depth HTTP security headers to every response.
 *
 * The public site is a React SPA, so a strict Content-Security-Policy is not
 * applied here: Vite's development server and Tailwind's inline styles require
 * 'unsafe-inline' and would break the frontend. The remaining headers are safe
 * for both the SPA and the server-rendered administration panel.
 */
class SecurityHeaders
{
    /**
     * API paths that return personal or privileged data and must never be
     * cached by the browser or an intermediate proxy.
     *
     * @var list<string>
     */
    private const PRIVATE_API_PATHS = [
        'api/user',
        'api/me/*',
        'api/admin/*',
        'api/documents',
        'api/documents/*',
        'api/applications',
        'api/applications/*',
        'api/notifications',
        'api/chatbot',
        'api/login',
        'api/register',
        'api/logout',
        'api/forgot-password',
        'api/reset-password',
    ];

    /**
     * Server-rendered pages that contain personal data or privileged controls.
     * They must never be cached by the browser or a shared proxy.
     *
     * @var list<string>
     */
    private const PRIVATE_PAGES = [
        'admin',
        'admin/*',
        'site-management',
        'site-management/*',
    ];

    /**
     * Content-Security-Policy for the server-rendered administration panel.
     *
     * The panel uses inline <style> and <script> blocks, so 'unsafe-inline' is
     * required; everything else is locked to this origin. Image previews may
     * point at remote https URLs that administrators paste into content forms.
     * The React SPA is intentionally not covered: Vite's dev server and the
     * single-file build rely on inline scripts.
     */
    private const ADMIN_CONTENT_SECURITY_POLICY = "default-src 'self'; "
        ."base-uri 'self'; "
        ."form-action 'self'; "
        ."frame-ancestors 'self'; "
        ."object-src 'none'; "
        // blob: is required by the image crop/preview scripts, which build
        // object URLs from the file the administrator selected.
        ."img-src 'self' data: blob: https:; "
        ."style-src 'self' 'unsafe-inline'; "
        ."script-src 'self' 'unsafe-inline'; "
        ."font-src 'self' data:; "
        ."connect-src 'self'; "
        ."worker-src 'self' blob:";

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        // Stop content sniffing: a mislabelled upload must never be executed
        // as HTML or JavaScript by the browser.
        $headers->set('X-Content-Type-Options', 'nosniff');

        // The admin panel must not be framed by third-party sites.
        $headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Do not leak full URLs (which can contain reset tokens) to other
        // origins.
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Disable powerful browser features this application does not use.
        $headers->set(
            'Permissions-Policy',
            'accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()',
        );

        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        // Hide the PHP version banner.
        $headers->remove('X-Powered-By');

        // Only advertise HSTS over HTTPS outside of local development, so a
        // local HTTP setup is never pinned by the browser.
        if ($request->isSecure() && ! app()->environment(['local', 'testing'])) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($request->is(...self::PRIVATE_API_PATHS)) {
            $headers->set('Cache-Control', 'no-store, private');
        }

        if ($request->is(...self::PRIVATE_PAGES)) {
            // The administration panel renders personal data and privileged
            // controls, so a browser or shared proxy must never keep a copy and
            // the page may only load its own assets (stored-XSS defence).
            $headers->set('Cache-Control', 'no-store, private, max-age=0');
            $headers->set('Pragma', 'no-cache');
            $headers->set('Content-Security-Policy', self::ADMIN_CONTENT_SECURITY_POLICY);
        }

        return $response;
    }
}
