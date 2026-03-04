<?php

use App\Http\Controllers\Api\TrekController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\InterestingPlaceController;
use App\Http\Controllers\MeetingController;
use App\Models\Trek;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Password;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rutas para React/axios con JSON, login/register sin CSRF, y middleware.
|
*/


    // RESPONDER OPTIONS para CORS (preflight)
Route::options('{any}', function () {
    return response()->json([], 200);
})->where('any', '.*');

// Registro y login (públicos)
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);




// Obtener todos los meetings (GET) → devuelve JSON para React
Route::get('/meeting', [MeetingController::class, 'indexApi']); 
Route::get('/meeting/{meeting}', [MeetingController::class, 'showApi']);

//Obtenemos los comentarios
Route::get('/comments', [CommentController::class, 'indexApi']); 


//Obtenemos todos los places
Route::get('/places', [InterestingPlaceController::class, 'indexApi']);
Route::get('/places/{place}', [InterestingPlaceController::class, 'showApi']);

// Treks / excursions públiques per al frontend (llistat i detall)
Route::get('/treks', [TrekController::class, 'index']);
Route::get('/trek/{trekShow}', [TrekController::class, 'show']);
Route::bind('trekShow', function ($value) {
    return is_numeric($value)
        ? Trek::with(['interestingPlaces.placeType', 'municipality', 'meetings.users.comments'])->findOrFail($value)
        : Trek::with(['interestingPlaces.placeType', 'municipality', 'meetings.users.comments'])->where('regNumber', $value)->firstOrFail();
});

    // Middleware de autenticación para rutas privadas
Route::middleware('MULTI-AUTH')->group(function () {


    /* =========================
    PERFIL PROPIO USUARIO
    ========================= 
    */

    // Obtener usuario autenticado
    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    // Actualizar perfil propio
    Route::patch('/profile', function (Request $request) {

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = $request->user();

        $user->update([
            'name' => $request->nombre,
            'lastname' => $request->apellido,
            'email' => $request->email,
        ]);

        return response()->json(['message' => 'Perfil actualizado']);
    });

    // Cambiar contraseña
    Route::put('/user/password', function (Request $request) {

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'La contraseña actual no es correcta'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Contraseña actualizada']);
    });

    // Eliminar cuenta propia
    Route::delete('/profile', function (Request $request) {

        $request->validate([
            'password' => ['required'],
        ]);

        $user = $request->user();

        if (! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Contraseña incorrecta'
            ], 422);
        }

        $user->delete();

        return response()->json(['message' => 'Cuenta eliminada']);
    });
    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // Usuarios (solo admins)
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
    });

    // Mostrar usuario (por id o email)
    Route::get('/user/{userShow}', [UserController::class, 'show']);
    Route::bind('userShow', function ($value) {
        return is_numeric($value)
            ? User::with(['meeting', 'meetings', 'comments.images'])->findOrFail($value)
            : User::with(['meeting', 'meetings', 'comments.images'])->where('email', $value)->firstOrFail();
    });

    // Actualizar / eliminar usuario
    Route::put('/user/{userUpdateDestroy}', [UserController::class, 'update']);
    Route::patch('/user/{userUpdateDestroy}', [UserController::class, 'update']);
    Route::delete('/user/{userUpdateDestroy}', [UserController::class, 'destroy']);
    Route::bind('userUpdateDestroy', function ($value) {
        return is_numeric($value)
            ? User::findOrFail($value)
            : User::where('email', $value)->firstOrFail();
    });

    // Treks / excursiones (escriptura protegida)
    Route::post('/trek', [TrekController::class, 'store']);
});

