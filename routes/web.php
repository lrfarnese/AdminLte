<?php

use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function(){

    Route::get('/', function () {
        return view('home');
    })->name('home');

    
    Route::get('/user',[userController::class,'index'])->name('user.index');

    Route::get('/user/create',[userController::class, 'create'])->name('user.create');
    Route::post('/user/create',[userController::class, 'store'])->name('user.store');

    Route::get('/user/{user}',[userController::class, 'edit'])->name('user.edit');
    Route::put('/user/{user}',[userController::class, 'update'])->name('user.update');
    Route::put('/user/{user}/profile',[userController::class, 'updateProfile'])->name('user.updateProfile');
    Route::put('/user/{user}/interrese',[userController::class, 'updateInterrese'])->name('user.updateInterreses');
    Route::put('/user/{user}/roles',[userController::class, 'updateRoles'])->name('user.updateRoles');

    Route::delete('/user/{user}', [userController::class,'destroy'])->name('user.destroy');
});

Route::fallback(function(){
    return 'Página Inexistente';
});


