<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->dashboard() : abort(403))->name('admin.dashboard');
    Route::get('/users', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->FetchAllUsers() : abort(403))->name('admin.users');
    Route::get('/users/{id}/details', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showUserDetails($id) : abort(403))->name('admin.users.show');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');  
    Route::get('/items', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->FetchAllItems() : abort(403))->name('admin.items');
    Route::get('/items/{id}/details', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showItem($id) : abort(403))->name('admin.items.show');
    Route::delete('/details/{item}', [AdminController::class, 'deleteItem'])->name('admin.items.delete');
    Route::get('items/details/{item}/claims', fn($item) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showItemClaims($item) : abort(403))->name('admin.items.claims');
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
    Route::post('/reports/found/submit', [AdminController::class, 'submitReport'])->name('admin.reports.submit');
    Route::get('/reports/claim/items', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->displayItems() : abort(403))->name('admin.reports.items');
    Route::get('/reports/claim/items/{id}/report', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showItemReport($id) : abort(403))->name('admin.reports.items.show');
    Route::get('/report/claims/items/{id}/report/form', fn($id) => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->showClaimReport($id) : abort(403))->name('admin.claims.form');
    Route::post('/reports/claim/items/{id}/submit', [AdminController::class, 'submitClaimReport'])->name('admin.claims.submit');
    Route::get('/logout/admin', fn() => auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->logout() : abort(403))->name('admin.logout');
    Route::post('/users/{id}/toggle-type', [AdminController::class, 'toggleUserType'])->name('admin.users.toggleType');
});


Route::middleware('auth')->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/inbox', [UserController::class, 'inbox'])->name('user.inbox');
    Route::get('/claims', [UserController::class, 'claims'])->name('user.claims');
    Route::get('/dashboard/{id}/display', [UserController::class, 'showItemDisplay'])->name('user.dashboard.display');
    Route::post('/dashboard/{id}/display/submit', [UserController::class, 'submitClaim'])->name('user.claims.submit');
    Route::get('/aboutus', fn() => Inertia::render('User/AboutUs'))->name('user.aboutus');


    Route::get('/reports', [UserController::class, 'reports'])->name('user.listItems');
    Route::post('/reports/submit', [UserController::class, 'submitReport'])->name('user.list.submit');
    Route::get('/claims/{id}/details', [UserController::class, 'showClaimDetails'])->name('user.claims.details');
    Route::get('/logout/user', [UserController::class, 'logout'])->name('user.logout')->middleware('auth');
    Route::delete('/claims/{id}/delete', [UserController::class, 'deleteClaim'])->name('user.claims.delete');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/signup/step1', function () { return Inertia::render('Auth/SignUpStepOne'); })->name('signup.step1');
Route::post('/signup/step1', [AuthController::class, 'signupStepOne']);
Route::get('/signup/step2', function () { return Inertia::render('Auth/SignUpStepTwo'); })->name('signup.step2');
Route::post('/signup/step2', [AuthController::class, 'signupStepTwo']);