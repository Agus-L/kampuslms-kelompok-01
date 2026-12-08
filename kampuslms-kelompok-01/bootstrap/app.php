<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(

        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ── 413 Post Too Large (ukuran request melewati post_max_size PHP) ──
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $isMaterialUpload = $request->is('dosen/courses/*/materials*', 'dosen/materials*');
            $maxLabel = $isMaterialUpload ? '20 MB' : '5 MB';
            $message = "Ukuran berkas terlalu besar untuk diproses server (maksimal {$maxLabel}).";

            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'errors' => [
                        'file' => [$message],
                    ],
                ], 413);
            }

            $referer = $request->headers->get('referer');
            $targetPath = null;

            if ($referer) {
                $parsed = parse_url($referer);
                $refererHost = $parsed['host'] ?? null;
                if ($refererHost === null || $refererHost === $request->getHost()) {
                    $path = $parsed['path'] ?? '/';
                    parse_str($parsed['query'] ?? '', $queryParams);
                    $queryParams['upload_error'] = 'too_large';
                    $targetPath = $path.'?'.http_build_query($queryParams);
                }
            }

            if (! $targetPath) {
                $reqPath = trim($request->path(), '/');
                if (preg_match('#^mahasiswa/assignments/(\d+)/submissions$#', $reqPath, $m)) {
                    $targetPath = "/mahasiswa/assignments/{$m[1]}/submissions/create?upload_error=too_large";
                } elseif (preg_match('#^mahasiswa/submissions/(\d+)$#', $reqPath, $m)) {
                    $targetPath = "/mahasiswa/submissions/{$m[1]}/edit?upload_error=too_large";
                } elseif (preg_match('#^dosen/courses/(\d+)/materials$#', $reqPath, $m)) {
                    $targetPath = "/dosen/courses/{$m[1]}/materials/create?upload_error=too_large";
                } elseif (preg_match('#^dosen/materials/(\d+)$#', $reqPath, $m)) {
                    $targetPath = "/dosen/materials/{$m[1]}/edit?upload_error=too_large";
                }
            }

            if ($targetPath) {
                return redirect($targetPath);
            }

            return response()->view('errors.413', [], 413);
        });

        // ── API: 401 Unauthenticated ──
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }
        });

        // ── API: 403 Forbidden — pesan sesuai kontrak ──
        $exceptions->render(function (HttpException $e, Request $request) {
            if (($request->is('api/*') || $request->expectsJson()) && $e->getStatusCode() === 403) {
                return response()->json([
                    'message' => 'Anda tidak memiliki akses ke sumber daya ini.',
                ], 403);
            }
        });

        // ── API: 422 Validation — pesan sesuai kontrak ──
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Data yang diberikan tidak valid.',
                    'errors' => $e->errors(),
                ], 422);
            }
        });
    })->create();
