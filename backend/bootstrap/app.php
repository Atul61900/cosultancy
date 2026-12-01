<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AdminWebMiddleware;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Security headers apply to every response: the SPA, the API and the
        // server-rendered administration panel.
        $middleware->append(SecurityHeaders::class);

        $middleware->statefulApi();
        $middleware->throttleApi('api');
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'admin.web' => AdminWebMiddleware::class,
        ]);

        // API clients must receive a JSON 401, not a redirect to a named login
        // route. Browser requests are sent to the administrator sign-in page.
        $middleware->redirectGuestsTo(function (Request $request): ?string {
            if ($request->is('api/*') || $request->expectsJson()) {
                return null;
            }

            return route('site-management.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Render browser 404s with the React SPA shell so the site's official
        // "Page not found" screen is shown instead of Laravel's default page.
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }

            $frontend = rtrim((string) config('app.frontend_url'), '/');

            // Ask the dev server for its transformed HTML: the React plugin
            // injects a preamble that raw index.html does not contain.
            try {
                $spa = Http::timeout(3)->get($frontend);
            } catch (Throwable) {
                return null;
            }

            if (! $spa->ok()) {
                return null;
            }

            // Absolute asset URLs keep the SPA working when the backend is
            // reached directly rather than through the Vite proxy.
            $html = str_replace(
                ['src="/', 'href="/', 'from "/'],
                ['src="'.$frontend.'/', 'href="'.$frontend.'/', 'from "'.$frontend.'/'],
                $spa->body(),
            );

            return response($html, 404)->header('Content-Type', 'text/html; charset=utf-8');
        });
    })->create();
