<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users',
            'dni' => 'required|string|max:20|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            DB::beginTransaction();

            $role = Role::firstOrCreate(['name' => 'visitant']);

            $user = User::create([
                'name' => $validated['name'],
                'lastname' => $validated['lastname'],
                'email' => $validated['email'],
                'email_verified_at' => now(),
                'dni' => $validated['dni'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'status' => 'yes',
                'role_id' => $role->id,
            ]);

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();

            return response()->json([
                'message' => 'No se pudo completar el registro',
            ], 500);
        }

        event(new Registered($user));
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Usuario registrado con éxito',
            'token' => $token,
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 201);
    }

    public function create()
    {
        return response()->json([
            'message' => 'La vista de registro está deshabilitada. Usa el frontend React.',
        ], 404);
    }
}
