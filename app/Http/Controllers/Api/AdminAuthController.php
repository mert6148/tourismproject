<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends BaseController
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $adminEmail = config('admin.email');
        $user = User::where('email', $credentials['email'])->first();

        if (
            ! $user
            || ! is_string($adminEmail)
            || $adminEmail === ''
            || ! hash_equals(strtolower($adminEmail), strtolower($user->email))
            || ! Hash::check($credentials['password'], $user->password)
        ) {
            return response()->json(['message' => 'Invalid admin credentials.'], 401);
        }

        return response()->json([
            'token' => $user->createToken(
                'tourism-python-admin',
                ['admin:manage'],
                now()->addHours(2)
            )->plainTextToken,
            'user' => ['name' => $user->name, 'email' => $user->email],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Admin token revoked.']);
    }
}
