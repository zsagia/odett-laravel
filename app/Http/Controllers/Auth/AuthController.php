<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Uj felhasznalo regisztracioja
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return $this->respondWithTokens($user);
    }

    /**
     * Felhasznalo bejelentkezese
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['A megadott adatok nem megfeleloek.'],
            ]);
        }

        return $this->respondWithTokens($user);
    }

    /**
     * Felhasznalo kijelentkezese
     */
    public function logout(Request $request): JsonResponse
    {
        // Toroljuk az aktualis access tokent
        $request->user()->currentAccessToken()->delete();

        // Toroljuk a refresh tokeneket is
        RefreshToken::where('user_id', $request->user()->id)->update(['revoked' => true]);

        return response()->json(['message' => 'Sikeres kijelentkezes.']);
    }

    /**
     * Token frissitese
     */
    public function refresh(Request $request): JsonResponse
    {
        $request->validate([
            'refresh_token' => ['required', 'string'],
        ]);

        $refreshToken = RefreshToken::where('token', hash('sha256', $request->refresh_token))
            ->where('revoked', false)
            ->first();

        if (!$refreshToken || $refreshToken->isExpired()) {
            return response()->json(['message' => 'Ervenytelen vagy lejart refresh token.'], 401);
        }

        // Revokaljuk a regi refresh tokent
        $refreshToken->update(['revoked' => true]);

        // Toroljuk a regi access tokeneket
        $refreshToken->user->tokens()->delete();

        return $this->respondWithTokens($refreshToken->user);
    }

    /**
     * Aktualis felhasznalo lekerese
     */
    public function user(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    /**
     * Tokenek generalasa es visszaadasa
     */
    private function respondWithTokens(User $user): JsonResponse
    {
        // Access token (Sanctum)
        $accessToken = $user->createToken('access_token')->plainTextToken;

        // Refresh token (egyedi)
        $refreshTokenPlain = Str::random(64);
        RefreshToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $refreshTokenPlain),
            'expires_at' => now()->addDays(7),
        ]);

        return response()->json([
            'user' => $user,
            'access_token' => $accessToken,
            'refresh_token' => $refreshTokenPlain,
            'token_type' => 'Bearer',
            'expires_in' => 60 * 60, // 60 perc masodpercben
        ]);
    }
}
