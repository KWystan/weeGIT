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
    Route::get('/dashboard', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->dashboard() : abort(403))->name('admin.dashboard');
    Route::get('/users', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->FetchAllUsers() : abort(403))->name('admin.users');
    Route::get('/users/{id}/details', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showUserDetails($id) : abort(403))->name('admin.users.show');
    Route::delete('/users/{user}', fn($user) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->deleteUser($user) : abort(403))->name('admin.users.delete');
    Route::get('/items', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->FetchAllItems() : abort(403))->name('admin.items');
    Route::get('/items/{id}/details', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showItem($id) : abort(403))->name('admin.items.show');
    Route::delete('/details/{item}', fn($item) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->deleteItem($item) : abort(403))->name('admin.items.delete');
    Route::get('items/details/{item}/claims', fn($item) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showItemClaims($item) : abort(403))->name('admin.items.claims');
    Route::get('/items/{keyword}', fn($keyword) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->searchItems($keyword) : abort(403))->name('admin.items.search');
    Route::get('/claims', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->FetchAllClaims() : abort(403))->name('admin.claims');
    Route::get('/claims/{id}/details', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showClaim($id) : abort(403))->name('admin.claims.show');
    Route::get('/claims/new', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showNewClaims() : abort(403))->name('admin.claims.new');
    Route::get('/claims/inprocess', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showInProcessClaims() : abort(403))->name('admin.claims.inProcess');
    Route::get('/claims/claimed', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showClaimedClaims() : abort(403))->name('admin.claims.claimed');
    Route::get('/claims/rejected', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showRejectedClaims() : abort(403))->name('admin.claims.rejected');
    Route::put('/claims/{id}/details/inprocess', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->updateStatusInProcess($id) : abort(403))->name('admin.claims.updateStatusInProcess');
    Route::put('/claims/{id}/details/claimed', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->updateStatusClaimed($id) : abort(403))->name('admin.claims.updateStatusClaimed');
    Route::put('/claims/{id}/details/rejected', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->updateStatusRejected($id) : abort(403))->name('admin.claims.updateStatusRejected');
    Route::get('/reports', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->reports() : abort(403))->name('admin.reports');
    Route::get('report/found', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->reportFound() : abort(403))->name('admin.reports.found');
    Route::post('/reports/found/submit', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->submitReport() : abort(403))->name('admin.reports.submit');
    Route::get('/reports/claim/items', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->displayItems() : abort(403))->name('admin.reports.items');
    Route::get('/reports/claim/items/{id}/report', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showItemReport($id) : abort(403))->name('admin.reports.items.show');
    Route::post('/report/claims/items/{id}/report/form', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showClaimReport($id) : abort(403))->name('admin.claims.form');
    Route::post('/reports/claim/items/{id}/submit', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->submitClaimReport($id) : abort(403))->name('admin.claims.submit');
    Route::get('/logout/admin', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->logout() : abort(403))->name('admin.logout');
    Route::post('/admin/users/{id}/toggle-type', [AdminController::class, 'toggleUserType'])->name('admin.users.toggleType');
});


Route::middleware('auth')->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/inbox', [UserController::class, 'inbox'])->name('user.inbox');
    Route::get('/claims', [UserController::class, 'claims'])->name('user.claims');
    Route::get('/dashboard/{id}/display', [UserController::class, 'showItemDisplay'])->name('user.dashboard.display');
    Route::post('/dashboard/{id}/display/submit', [UserController::class, 'submitClaim'])->name('user.claims.submit');
    Route::get('/aboutus', [function () {return view('user.sections.aboutus');}])->name('user.aboutus');


    Route::get('/reports', [UserController::class, 'reports'])->name('user.listItems');
    Route::post('/reports/submit', [UserController::class, 'submitReport'])->name('user.list.submit');
    Route::get('/claims/{id}/details', [UserController::class, 'showClaimDetails'])->name('user.claims.details');
    Route::get('/logout/user', [UserController::class, 'logout'])->name('user.logout')->middleware('auth');
    Route::delete('/claims/{id}/delete', [UserController::class, 'deleteClaim'])->name('user.claims.delete');
    Route::get('/claims/search', [UserController::class, 'search']);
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