<?php

use App\Http\Controllers\BasketController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Корзина покупателя
Route::get('/basket', [BasketController::class, 'index'])->name('basket');

// Новое ДЗ: Маршруты для софт-делайт (мягкого удаления продуктов)
// Обязательно идут ПЕРЕД Route::resource
Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
Route::post('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');

// Ресурсные CRUD маршруты для Продуктов и Категорий
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);

// Финал прошлого ДЗ: Ресурсные CRUD маршруты для Брендов
Route::resource('brands', BrandController::class);
