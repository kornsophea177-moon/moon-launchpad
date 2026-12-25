<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CommunityPostController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaunchPoolController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
Route::get('/launches', [LaunchPoolController::class, 'index'])->name('launches.index');
Route::get('/community', [CommunityPostController::class, 'index'])->name('community.index');

// Wallet endpoints (callable for MetaMask connection & nonce generation)
Route::post('/wallet/nonce', [WalletController::class, 'nonce'])->name('wallet.nonce');
Route::post('/wallet/connect', [WalletController::class, 'connect'])->name('wallet.connect');
Route::post('/wallet/disconnect', [WalletController::class, 'disconnect'])->name('wallet.disconnect');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// Authenticated creator & investor routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/tokens/create', [TokenController::class, 'create'])->name('tokens.create');
    Route::post('/tokens', [TokenController::class, 'store'])->name('tokens.store');
    Route::post('/tokens/{token}/deploy-simulated', [TokenController::class, 'simulateDeploy'])->name('tokens.deploy-simulated');
    Route::post('/tokens/{token}/record-deployment', [TokenController::class, 'recordDeployment'])->name('tokens.record-deployment');
    Route::post('/tokens/{token}/pools', [TokenController::class, 'storePool'])->name('tokens.pools.store');
    Route::delete('/tokens/{token}', [TokenController::class, 'destroy'])->name('tokens.destroy');

    Route::post('/pools/{pool}/finalize', [LaunchPoolController::class, 'finalize'])->name('pools.finalize');

    Route::post('/community', [CommunityPostController::class, 'store'])->name('community.store');
    Route::post('/community/{post}/like', [CommunityPostController::class, 'toggleLike'])->name('community.like');
    Route::post('/community/{post}/comments', [CommunityPostController::class, 'storeComment'])->name('community.comments.store');
    Route::delete('/community/{post}', [CommunityPostController::class, 'destroy'])->name('community.destroy');
    Route::delete('/community/comments/{comment}', [CommunityPostController::class, 'destroyComment'])->name('community.comments.destroy');
});

// Public token detail, Solidity download & pool contribution (wallet required)
Route::get('/tokens/{token}', [TokenController::class, 'show'])->name('tokens.show');
Route::get('/tokens/{token}/solidity', [TokenController::class, 'downloadSolidity'])->name('tokens.solidity');
Route::post('/pools/{pool}/contribute', [LaunchPoolController::class, 'contribute'])->name('pools.contribute');
