<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Meeting;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all(); 
        return view('users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        // Encriptar la contraseña
        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        return redirect()->route('users.index')
            ->with('status', "Usuario {$user->name} {$user->lastname} creado con éxito.");
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());

        return redirect()->route('users.index')
            ->with('status', "Usuario {$user->name} actualizado con éxito.");
    }

    public function destroy(User $user)
    {
        DB::transaction(function () use ($user) {
            // Borrar comentarios e imágenes del usuario
            $user->comments()->with('images')->each(function ($comment) {
                $comment->images()->delete();
                $comment->delete();
            });

            // Desvincular reuniones (pivot)
            if (method_exists($user, 'meetings')) {
                $user->meetings()->detach();
            }

            // Borrar reuniones creadas por el usuario
            Meeting::where('user_id', $user->id)->each(function ($meeting) {
                $meeting->comments()->with('images')->each(function ($c) {
                    $c->images()->delete();
                    $c->delete();
                });

                if (method_exists($meeting, 'users')) {
                    $meeting->users()->detach();
                }

                $meeting->delete();
            });

            $user->delete();
        });

        return redirect()->route('users.index')
            ->with('status', 'Usuario eliminado correctamente.');
    }
}