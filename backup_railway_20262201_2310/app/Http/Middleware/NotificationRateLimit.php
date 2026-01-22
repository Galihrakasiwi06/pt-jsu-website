<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NotificationRateLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Rate limit: 60 requests per minute per user for notification operations
        $key = 'notification_rate_limit:' . $user->id;
        $maxAttempts = 60;
        $decayMinutes = 1;

        if (cache()->has($key)) {
            $attempts = cache()->get($key);
            
            if ($attempts >= $maxAttempts) {
                \Log::warning('Notification rate limit exceeded', [
                    'user_id' => $user->id,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'attempts' => $attempts,
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Terlalu banyak permintaan. Silakan tunggu sebentar.'
                ], 429);
            }
            
            cache()->put($key, $attempts + 1, now()->addMinutes($decayMinutes));
        } else {
            cache()->put($key, 1, now()->addMinutes($decayMinutes));
        }

        return $next($request);
    }
}
