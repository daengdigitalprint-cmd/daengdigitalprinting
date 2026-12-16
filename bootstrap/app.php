<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AjaxAuthMiddleware;
use App\Http\Middleware\AssetServingMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // guest_session_id dibaca juga oleh JS (useCart.ts), jadi tidak dienkripsi
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state', 'guest_session_id']);

        $middleware->web(append: [
            AssetServingMiddleware::class,
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Tamu yang membuka panel admin diarahkan ke login admin, bukan login pembeli
        $middleware->redirectGuestsTo(fn (\Illuminate\Http\Request $request) => $request->is('admin', 'admin/*')
            ? '/admin/login'
            : route('login'));

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'ajax.auth' => AjaxAuthMiddleware::class,
        ]);

        // Exclude Midtrans notification webhook from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'midtrans/notification',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 404 dari route-model binding (mis. slug produk tidak ada) atau abort(404)
        // ditampilkan dengan halaman 404 toko, tetap berstatus 404.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || !$request->isMethod('GET') || $request->is('api/*', 'admin/*', 'build/*')) {
                return null;
            }

            // Exception binding bisa terjadi sebelum HandleInertiaRequests berjalan,
            // jadi jalankan middleware itu agar shared props (auth, name, ziggy) tersedia.
            return app(HandleInertiaRequests::class)->handle(
                $request,
                fn ($req) => app(\App\Http\Controllers\NotFoundController::class)->index($req)
            );
        });
    })->create();
