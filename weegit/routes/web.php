<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
// Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
// Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
// Route::get('/signup/step1', function () {return view('signup-step-one');})->name('signup.step1');
// Route::post('/signup/step1', [AuthController::class, 'handleStepOne']);
// Route::get('/signup/step2', function () {return view('signup-step-two');})->name('signup.step2');
// Route::post('/signup/step2', [AuthController::class, 'handleStepTwo']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    //users
    Route::get('/users', [AdminController::class, 'FetchAllUsers'])->name('admin.users');
    Route::get('/users/{id}/details', [AdminController::class, 'showUserDetails'])->name('admin.users.show');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/users/{id}/toggle-type', [AdminController::class, 'toggleUserType'])->name('admin.users.toggleType');

    //Items
    Route::get('/items', [AdminController::class, 'FetchAllItems'])->name('admin.items');
    Route::get('/items/{id}/details', [AdminController::class, 'showItem'])->name('admin.items.show');
    Route::delete('/details/{item}', [AdminController::class, 'deleteItem'])->name('admin.items.delete');
    Route::get('items/details/{item}/claims', [AdminController::class, 'showItemClaims'])->name('admin.items.claims');
    Route::get('/items/{keyword}', [AdminController::class, 'searchItems'])->name('admin.items.search');

    //claims
    Route::get('/claims', [AdminController::class, 'FetchAllClaims'])->name('admin.claims');
    Route::get('/claims/{id}/details', [AdminController::class, 'showClaim'])->name('admin.claims.show');
    Route::get('/claims/new', [AdminController::class, 'showNewClaims'])->name('admin.claims.new');
    Route::get('/claims/inprocess', [AdminController::class, 'showInProcessClaims'])->name('admin.claims.inProcess');
    Route::get('/claims/claimed', [AdminController::class, 'showClaimedClaims'])->name('admin.claims.claimed');
    Route::get('/claims/rejected', [AdminController::class, 'showRejectedClaims'])->name('admin.claims.rejected');
    Route::put('/claims/{id}/details/inprocess', [AdminController::class, 'updateStatusInProcess'])->name('admin.claims.updateStatusInProcess');
    Route::put('/claims/{id}/details/claimed', [AdminController::class, 'updateStatusClaimed'])->name('admin.claims.updateStatusClaimed');
    Route::put('/claims/{id}/details/rejected', [AdminController::class, 'updateStatusRejected'])->name('admin.claims.updateStatusRejected');

    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('report/found', [AdminController::class, 'reportFound'])->name('admin.reports.found');
    //Route::get('report/claims', [AdminController::class, 'displayClaims'])->name('admin.reports.found');
    Route::post('/reports/found/submit', [AdminController::class, 'submitReport'])->name('admin.reports.submit');
    Route::get('/reports/claim/items', [AdminController::class, 'displayItems'])->name('admin.reports.items');

    
    Route::get('/reports/claim/items/{id}/report', [AdminController::class, 'showItemReport'])->name('admin.reports.items.show');
    Route::post('/report/claims/items/{id}/report/form', [AdminController::class, 'showClaimReport'])->name('admin.claims.form');
    Route::post('/reports/claim/items/{id}/submit', [AdminController::class, 'submitClaimReport'])->name('admin.claims.submit');
    Route::get('/logout/admin', [AdminController::class, 'logout'])->name('admin.logout')->middleware('auth');

});


Route::middleware('auth')->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/inbox', [UserController::class, 'inbox'])->name('user.inbox');
    Route::get('/claims', [UserController::class, 'claims'])->name('user.claims');
    Route::get('/dashboard/{id}/display', [UserController::class, 'showItemDisplay'])->name('user.dashboard.display');
    Route::post('/dashboard/{id}/display/submit', [UserController::class, 'submitClaim'])->name('user.claims.submit');
    Route::get('/aboutus', [function () {return view('user.sections.aboutus');}])->name('user.aboutus');
    Route::get('/claims/search', [UserController::class, 'search']);


    Route::get('/reports', [UserController::class, 'reports'])->name('user.listItems');
    Route::post('/reports/submit', [UserController::class, 'submitReport'])->name('user.list.submit');
    Route::get('/claims/{id}/details', [UserController::class, 'showClaimDetails'])->name('user.claims.details');
    Route::delete('/claims/{id}/delete', [UserController::class, 'deleteClaim'])->name('user.claims.delete');
    Route::get('/logout/user', [UserController::class, 'logout'])->name('user.logout')->middleware('auth');
});

// Route::middleware('web')->group(function () {
//     Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
//     Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
//     Route::get('/signup/step1', function () { return view('auth.pages.signup_step_one'); })->name('signup.step1');
//     Route::post('/signup/step1', [AuthController::class, 'signupStepOne']);
//     Route::get('/signup/step2', function () { return view('auth.pages.signup_step_two'); })->name('signup.step2');
//     Route::post('/signup/step2', [AuthController::class, 'signupStepTwo']);
// });

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/signup/step1', function () { return view('auth.pages.signup_step_one'); })->name('signup.step1');
Route::post('/signup/step1', [AuthController::class, 'signupStepOne']);
Route::get('/signup/step2', function () { return view('auth.pages.signup_step_two'); })->name('signup.step2');
Route::post('/signup/step2', [AuthController::class, 'signupStepTwo']);