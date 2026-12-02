<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\ProfileController;
use App\Models\Equipo;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::redirect('/dashboard', '/equipos')
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('equipos', [EquipoController::class, 'index'])
        ->middleware('can:viewAny,' . Equipo::class)
        ->name('equipos.index');

    Route::get('equipos/create', [EquipoController::class, 'create'])
        ->middleware('can:create,' . Equipo::class)
        ->name('equipos.create');

    Route::post('equipos', [EquipoController::class, 'store'])
        ->middleware('can:create,' . Equipo::class)
        ->name('equipos.store');

    Route::get('equipos/{equipo}/edit', [EquipoController::class, 'edit'])
        ->middleware('can:update,equipo')
        ->name('equipos.edit');

    Route::put('equipos/{equipo}', [EquipoController::class, 'update'])
        ->middleware('can:update,equipo')
        ->name('equipos.update');

    Route::delete('equipos/{equipo}', [EquipoController::class, 'destroy'])
        ->middleware('can:delete,equipo')
        ->name('equipos.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'can:manage-users'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class)
            ->except(['show']);
    });

require __DIR__ . '/auth.php';