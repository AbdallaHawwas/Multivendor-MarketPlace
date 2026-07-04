<?php

namespace App\Http\Middleware;

use App\Models\ContactReveal;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RateLimitContactReveal
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $count = ContactReveal::where('user_id', $user->id)
                ->where('created_at', '>=', now()->subHour())
                ->count();

            if ($count >= 20) {
                return response()->json([
                    'message' => 'Contact reveal rate limit exceeded.',
                ], 429);
            }
        }

        return $next($request);
    }
}
