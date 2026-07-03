<?php

use App\Http\Controllers\BasketController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Корзина
Route::get('/basket', [BasketController::class, 'index'])->name('basket');

// Ресурсные CRUD маршруты для Продуктов и Категорий
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);

// Финал ДЗ: Добавили ресурсные CRUD маршруты для Брендов одной строкой
Route::resource('brands', BrandController::class);
