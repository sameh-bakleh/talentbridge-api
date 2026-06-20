<?php

namespace App\Interfaces\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SentryDemoController
{
    public function __invoke(Request $request): JsonResponse
    {
        if (! app()->environment('local', 'testing')) {
            return response()->json(['message' => 'Sentry demo disabled outside local/testing.'], 404);
        }

        if (! config('sentry.dsn')) {
            return response()->json([
                'message' => 'Sentry DSN not configured. Set SENTRY_LARAVEL_DSN in .env to enable.',
                'hint' => 'This endpoint intentionally throws only when DSN is present.',
            ]);
        }

        throw new \RuntimeException('TalentBridge Sentry demo exception — safe for local verification.');
    }
}
