<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthenticatedSessionController extends Controller
{
    public function store(LoginRequest $request)
    {
        $credentials = $request->validated();
        $identifier = trim((string) $credentials['email']);

        $user = User::query()
            ->where('email', $identifier)
            ->orWhere('dni', $identifier)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas',
                'errors' => [
                    'email' => ['Credenciales inválidas'],
                ],
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'status' => 'Login OK successful',
        ], 200);
    }

    public function destroy(Request $request)
    {
        $token = $request->user()?->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return response()->json([
            'message' => 'Logout OK successful',
        ], 200);
    }

    public function create()
    {
        return response()->json([
            'message' => 'La vista de login está deshabilitada. Usa el frontend React.',
        ], 404);
    }
}
