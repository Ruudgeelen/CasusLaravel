<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VerblijfController;
use App\Http\Controllers\DierenController;
use App\Http\Controllers\AuthController;


route::get('/perms', [AuthController::class, 'showPerms'])->name('user.role');
route::post('/perms', [AuthController::class, 'updateRole'])->name('user.role.update');

Route::get('/registreren', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/registreren', [AuthController::class, 'register'])
    ->name('register.store');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
    ->name('login.attempt');
    Route::post('/login/guest', [AuthController::class, 'loginAsGuest'])
    ->name('login.gast');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:admin,verzorger'])->group(function () {
    Route::patch('dierens/verplaats/geselecteerd', [DierenController::class, 'verplaatsGeselecteerd'])->name('dierens.verplaats.geselecteerd');
    Route::get('dieren/overzicht/ziek', [DierenController::class, 'ziekeDieren'])
        ->name('dieren.overzicht.ziek');
    Route::get('dieren/archief/overleden', [DierenController::class, 'overledenArchief'])
        ->name('dieren.archief.overleden');

    Route::resource('dierens', DierenController::class)
        ->except(['index', 'show'])
        ->parameters([
            'dierens' => 'dieren'
        ]);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('verblijven', VerblijfController::class)
        ->except(['index', 'show'])
        ->where(['verblijf' => '[0-9]+'])
        ->parameters([
            'verblijven' => 'verblijf'
        ]);
});

Route::middleware(['auth', 'role:admin,verzorger,bezoeker'])->group(function () {
    Route::get('dieren/lijst', [DierenController::class, 'index'])->name('dierens.index');

    Route::resource('verblijven', VerblijfController::class)
        ->only(['index', 'show'])
        ->where(['verblijf' => '[0-9]+'])
        ->parameters([
            'verblijven' => 'verblijf'
        ]);
});

Route::get('/', function () {
    return redirect()->route('verblijven.index');
});
