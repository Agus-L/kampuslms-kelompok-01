<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * AuthController — Mengelola otentikasi API via Laravel Sanctum.
 *
 * Endpoint:
 *   POST /api/v1/auth/login  → Login & terbitkan Bearer token (rate limit: 5/menit)
 *   POST /api/v1/auth/logout → Revoke access token aktif
 *   GET  /api/v1/me          → Profil user yang sedang login + role
 */
class AuthController extends Controller
{
    /**
     * POST /api/v1/auth/login
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial yang diberikan tidak cocok dengan data kami.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',

                // MODEL MENTAH
                // 'user'       => $user,

                //  AMAN boskyu
                'user' => new UserResource($user),
            ],
        ]);
    }

    /**
     * POST /api/v1/auth/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();

        if ($token && ! ($token instanceof \Laravel\Sanctum\TransientToken) && method_exists($token, 'delete')) {
            $token->delete();
        }

        return response()->json([
            'message' => 'Berhasil logout.',
        ]);
    }

    /**
     * GET /api/v1/me
     */
    public function me(Request $request): mixed
    {

        // Raw Model
        // return response()->json($request->user()->makeVisible(['password', 'remember_token']));
        // return response()->json($request->user());

        // Secure (API Resource)
        return new UserResource($request->user());
    }
}
