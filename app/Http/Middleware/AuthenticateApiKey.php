<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-Key');

        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid API key'
            ], 401);
        }

        $keyRecord = DB::table('api_keys')->where('key', $apiKey)->first();

        if (!$keyRecord) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid API key'
            ], 401);
        }

        // Rate Limiting (60 requests per minute per key)
        $executed = \Illuminate\Support\Facades\RateLimiter::attempt(
            'api-key:'.$apiKey,
            $perMinute = 60,
            function() {
                // Do nothing
            }
        );

        if (!$executed) {
            return response()->json([
                'status' => 'error',
                'message' => 'Rate limit exceeded'
            ], 429);
        }

        // Update last used timestamp
        DB::table('api_keys')->where('id', $keyRecord->id)->update([
            'last_used_at' => now()
        ]);

        return $next($request);
    }
}
