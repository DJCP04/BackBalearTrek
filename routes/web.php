<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TrekController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MunicipioController;
use App\Http\Controllers\InterestingPlaceController;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rutas web normales para vistas, perfil, backoffice, protegidas por auth
|
*/

// Landing page
Route::get('/', function () {
    return view('welcome'); // Landing Page profesional1
});

    // Ruta requerida por middleware auth (redirige al login del frontend)
    Route::get('/login', function () {
        $frontendUrl = rtrim((string) env('FRONTEND_URL', 'http://localhost:5173'), '/');
        $currentHost = request()->getSchemeAndHttpHost();

        if (str_starts_with($frontendUrl, $currentHost)) {
            $frontendUrl = 'http://localhost:5173';
        }

        return redirect()->away("{$frontendUrl}/login");
    })->name('login');
    //
    Route::put('/user/password', function (Request $request) {

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'password-updated');

    })->name('password.update');
// Puente SSO API token -> sesión web para backoffice (admin)
Route::get('/backoffice/sso', function () {
    $plainTextToken = (string) request()->query('token', '');

    if ($plainTextToken === '') {
        return redirect()->route('login');
    }

    $accessToken = PersonalAccessToken::findToken($plainTextToken);
    $user = $accessToken?->tokenable;

    if (! $user || (int) $user->role_id !== 1) {
        return redirect()->route('login');
    }

    Auth::login($user);
    request()->session()->regenerate();

    return redirect('/users');
})->name('backoffice.sso');


// Rutas accesibles solo con sesión iniciada
Route::middleware(['WEB-TOKEN-LOGIN', 'auth'])->group(function () {
    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Ruta para enviar el email de verificación
Route::post('/email/verification-notification', function (Request $request) {
    if ($request->user()) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'verification-link-sent');
    }
    abort(403); // o redirect al login
})->name('verification.send');

// Backoffice protegido para admins
Route::middleware(['WEB-TOKEN-LOGIN', 'auth'])->group(function () {

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}/update', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

    // Comments
    Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}/update', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('/comments/{comment}', [CommentController::class, 'show'])->name('comments.show');

    // InterestingPlaces
    Route::get('/InterestingPlaces', [InterestingPlaceController::class, 'index'])->name('InterestingPlaces.index');
    Route::get('/InterestingPlaces/create', [InterestingPlaceController::class, 'create'])->name('InterestingPlaces.create');
    Route::post('/InterestingPlaces', [InterestingPlaceController::class, 'store'])->name('InterestingPlaces.store');
    Route::get('/InterestingPlaces/{place}/edit', [InterestingPlaceController::class, 'edit'])->name('InterestingPlaces.edit');
    Route::put('/InterestingPlaces/{place}/update', [InterestingPlaceController::class, 'update'])->name('InterestingPlaces.update');
    Route::delete('/InterestingPlaces/{place}', [InterestingPlaceController::class, 'destroy'])->name('InterestingPlaces.destroy');
    Route::get('/InterestingPlaces/{place}', [InterestingPlaceController::class, 'show'])->name('InterestingPlaces.show');

    // Municipios
    Route::get('/Municipios', [MunicipioController::class, 'index'])->name('Municipios.index');
    Route::get('/Municipios/create', [MunicipioController::class, 'create'])->name('Municipios.create');
    Route::post('/Municipios', [MunicipioController::class, 'store'])->name('Municipios.store');
    Route::get('/Municipios/{municipio}/edit', [MunicipioController::class, 'edit'])->name('Municipios.edit');
    Route::put('/Municipios/{municipio}/update', [MunicipioController::class, 'update'])->name('Municipios.update');
    Route::delete('/Municipios/{municipio}', [MunicipioController::class, 'destroy'])->name('Municipios.destroy');
    Route::get('/Municipios/{municipio}', [MunicipioController::class, 'show'])->name('Municipios.show');

    // Treks / Excursiones
    Route::get('/Treks', [TrekController::class, 'index'])->name('Treks.index');
    Route::get('/Treks/create', [TrekController::class, 'create'])->name('Treks.create');
    Route::post('/Treks', [TrekController::class, 'store'])->name('Treks.store');
    Route::get('/Treks/{trek}/edit', [TrekController::class, 'edit'])->name('Treks.edit');
    Route::put('/Treks/{trek}/update', [TrekController::class, 'update'])->name('Treks.update');
    Route::delete('/Treks/{trek}', [TrekController::class, 'destroy'])->name('Treks.destroy');
    Route::get('/Treks/{trek}', [TrekController::class, 'show'])->name('Treks.show');

    // Meetings
    Route::get('/Meetings', [MeetingController::class, 'index'])->name('Meetings.index');
    Route::get('/Meetings/create', [MeetingController::class, 'create'])->name('Meetings.create');
    Route::post('/Meetings', [MeetingController::class, 'store'])->name('Meetings.store');
    Route::get('/Meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('Meetings.edit');
    Route::put('/Meetings/{meeting}/update', [MeetingController::class, 'update'])->name('Meetings.update');
    Route::delete('/Meetings/{meeting}', [MeetingController::class, 'destroy'])->name('Meetings.destroy');
    Route::get('/Meetings/{meeting}', [MeetingController::class, 'show'])->name('Meetings.show');

    //Logout
    Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    $frontend = rtrim(env('FRONTEND_URL', 'http://localhost:5173'), '/');

    return redirect()->away($frontend . '/login');
    })->name('logout');
});

