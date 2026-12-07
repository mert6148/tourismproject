<?php

namespace App\Http\Middleware;

use Closure;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $token = $user?->currentAccessToken();
        $adminEmail = config('admin.email');

        if (
            ! $user
            || ! $token instanceof PersonalAccessToken
            || ! is_string($adminEmail)
            || $adminEmail === ''
            || ! hash_equals(strtolower($adminEmail), strtolower($user->email))
            || ! $token->can('admin:manage')
        ) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return $next($request);
    }
}
