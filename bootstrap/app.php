<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/panel.php'));

        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias([
            'api.custom' => \App\Http\Middleware\ApiMiddleware::class,
            'panel' => \App\Http\Middleware\PanelMiddleware::class,
            'web' => \App\Http\Middleware\WebMiddleware::class,
            'nocache' => \App\Http\Middleware\NoCacheMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Intercept database query and connection exceptions (e.g. MySQL turned off or refused)
        $exceptions->render(function (\Illuminate\Database\QueryException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 500,
                    'error' => 'Database Connection Error',
                    'message' => 'Unable to establish connection to the database server.',
                ], 500);
            }

            return response()->view('error.db', [
                'exception' => $e,
            ], 500);
        });

        // Intercept low-level PDO exceptions
        $exceptions->render(function (\PDOException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 500,
                    'error' => 'Database Connection Error',
                    'message' => 'Unable to establish connection to the database server.',
                ], 500);
            }

            return response()->view('error.db', [
                'exception' => $e,
            ], 500);
        });

        // Render HTTP status exceptions (404, 500, 403, 419, 503, 429) using resources/views/error/{status}.blade.php
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return null;
            }

            $status = $e->getStatusCode();
            if (view()->exists("error.{$status}")) {
                return response()->view("error.{$status}", [
                    'exception' => $e,
                ], $status, $e->getHeaders());
            }
        });
    })->create();
