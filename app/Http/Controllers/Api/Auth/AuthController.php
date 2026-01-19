<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // POST /api/auth/login
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'ok' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'ok' => false,
                'message' => 'User is inactive',
            ], 403);
        }

        $deviceName = $data['device_name'] ?? 'react-user-panel';

        // optional: revoke old tokens if you want single session
        // $user->tokens()->delete();

        $token = $user->createToken($deviceName)->plainTextToken;

        return response()->json([
            'ok' => true,
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'slug' => $user->slug,
                'is_active' => $user->is_active,
            ],
        ]);
    }

    // GET /api/auth/me
    public function me(Request $request)
    {
        return response()->json([
            'ok' => true,
            'user' => $request->user(),
        ]);
    }

    // POST /api/auth/logout
    public function logout(Request $request)
    {
        // revoke current token only
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Logged out',
        ]);
    }
}
