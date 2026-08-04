<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Token-based API only; do not treat browser requests as a Sanctum SPA.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function ($request, Throwable $throwable): bool {
            return $request->expectsJson() || $request->is('api/*');
        });

        $exceptions->render(function (Throwable $throwable, $request) {
            if ($request->is('api/*')) {
                if ($throwable instanceof \Illuminate\Auth\AuthenticationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized',
                    ], 401);
                }

                if ($throwable instanceof \Illuminate\Validation\ValidationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $throwable->errors(),
                    ], 422);
                }

                if ($throwable instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                    $modelName = class_basename($throwable->getModel());

                    return response()->json([
                        'success' => false,
                        'message' => $modelName ? "{$modelName} not found" : 'Resource not found',
                    ], 404);
                }

                if ($throwable instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Forbidden',
                    ], 403);
                }
            }

            return null;
        });
    })->create();
