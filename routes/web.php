<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,ListingController,CategoryController,DashboardController};
Route::get('/',[ListingController::class,'index'])->name('home');
Route::get('/listings',[ListingController::class,'index'])->name('listings.index');
Route::get('/listing/{listing:slug}',[ListingController::class,'show'])->name('listings.show');
Route::get('/category/{category:slug}',[CategoryController::class,'show'])->name('categories.show');
Route::get('/city/{city}',[CategoryController::class,'city'])->name('cities.show');
Route::get('/city/{city}/category/{category:slug}',[CategoryController::class,'cityCategory'])->name('cities.categories.show');
Route::middleware('guest')->group(function(){Route::get('/register',[AuthController::class,'showRegister'])->name('register');Route::post('/register',[AuthController::class,'register'])->name('register.store');Route::get('/login',[AuthController::class,'showLogin'])->name('login');Route::post('/login',[AuthController::class,'login'])->name('login.store');});
Route::middleware('auth')->group(function(){Route::post('/logout',[AuthController::class,'logout'])->name('logout');Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');Route::get('/sell',[ListingController::class,'create'])->name('listings.create');Route::post('/sell',[ListingController::class,'store'])->name('listings.store');Route::get('/listing/{listing:slug}/edit',[ListingController::class,'edit'])->name('listings.edit');Route::put('/listing/{listing:slug}',[ListingController::class,'update'])->name('listings.update');Route::delete('/listing/{listing:slug}',[ListingController::class,'destroy'])->name('listings.destroy');});
