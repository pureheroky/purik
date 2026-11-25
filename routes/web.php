<?php

use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\PetController as AdminPetController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PetProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('shop', [ShopController::class, 'index'])->name('shop');
Route::get('leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('pets/{pet}', [PetProfileController::class, 'show'])->name('pets.show');

Route::middleware(['auth'])->group(function () {
    Route::get('game', [PetController::class, 'show'])->name('game');

    Route::get('pet/create', [PetController::class, 'create'])->name('pet.create');
    Route::post('pet', [PetController::class, 'store'])->name('pet.store');
    Route::patch('pet', [PetController::class, 'update'])->name('pet.update');
    Route::post('pet/action', [PetController::class, 'action'])->name('pet.action');

    Route::post('shop/purchase', [ShopController::class, 'purchase'])->name('shop.purchase');

    Route::get('inventory', [InventoryController::class, 'index'])->name('inventory');
    Route::post('inventory/apply', [InventoryController::class, 'apply'])->name('inventory.apply');
});

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('items', ItemController::class);
    Route::resource('users', UserController::class);
    Route::resource('pets', AdminPetController::class);
});

require __DIR__.'/settings.php';
