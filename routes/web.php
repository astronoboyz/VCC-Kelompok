<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\OrderController;
use App\Models\Order;
use App\Models\Package;
use App\Http\Controllers\VPSController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	return Auth::check()
		? redirect()->route('dashboard')
		: view('landing', [
			'featuredPackages' => Package::query()->latest()->take(3)->get(),
		]);
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
	Route::get('/dashboard', function () {
		return Auth::user()?->role === 'admin'
			? redirect()->route('admin.dashboard')
			: view('dashboard', [
				'orders' => Order::query()
					->where('user_id', Auth::id())
					->with('package')
					->latest()
					->get(),
			]);
	})->name('dashboard');

	Route::get('/admin/dashboard', function () {
		abort_unless(Auth::user()?->role === 'admin', 403);

		return view('admin.dashboard');
	})->name('admin.dashboard');

	Route::prefix('admin')->name('admin.')->group(function () {
		Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
		Route::get('/packages/create', [PackageController::class, 'create'])->name('packages.create');
		Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
		Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('packages.edit');
		Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
		Route::delete('/packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');
	});

	Route::get('/vps', [VPSController::class, 'index'])->name('vps.index');
	Route::get('/vps/{package}', [VPSController::class, 'show'])->name('vps.show');
	Route::get('/orders/create/{package}', [OrderController::class, 'create'])->name('orders.create');
	Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
	Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
	Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

