<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use App\Core\Shared\Kernel\BaseExceptions\BusinessRuleValidationException;
use App\Core\Shared\Kernel\BaseExceptions\DomainBoundaryExceededException;
use App\Core\Shared\Kernel\BaseExceptions\InvalidStateTransitionException;
use App\Core\Shared\Kernel\BaseExceptions\ResourceConflictException;
use App\Core\Shared\Kernel\BaseExceptions\ResourceNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (ResourceNotFoundException $e) {
            return response()->json([
                'status'  => 'error',
                'type'    => 'RESOURCE_NOT_FOUND',
                'message' => $e->getMessage()
            ], 404);
        });

        $exceptions->render(function (ResourceConflictException $e) {
            return response()->json([
                'status'  => 'error',
                'type'    => 'RESOURCE_CONFLICT',
                'message' => $e->getMessage()
            ], 409);
        });

        $exceptions->render(function (BusinessRuleValidationException $e) {
            return response()->json([
                'status'  => 'fail',
                'type'    => 'BUSINESS_RULE_VIOLATION',
                'message' => $e->getMessage()
            ], 422);
        });

        $exceptions->render(function (InvalidStateTransitionException $e) {
            return response()->json([
                'status'  => 'fail',
                'type'    => 'INVALID_STATE_TRANSITION',
                'message' => $e->getMessage()
            ], 422);
        });

        $exceptions->render(function (DomainBoundaryExceededException $e) {
            return response()->json([
                'status'  => 'fail',
                'type'    => 'DOMAIN_LIMIT_EXCEEDED',
                'message' => $e->getMessage()
            ], 400);
        });
    })
    ->create();
