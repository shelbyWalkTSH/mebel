<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscribeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Главная
Route::get('/', [HomeController::class, 'index'])->name('home');

// О компании
Route::view('/about', 'about')->name('about');

// Каталог
Route::get('/catalog', [ProductController::class, 'index'])->name('catalog');
Route::get('/catalog/{product:slug}', [ProductController::class, 'show'])->name('product.show');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Заказы (только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
});

// Статьи - доступны всем
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// Отзывы
Route::post('/reviews/{product}', [ReviewController::class, 'store'])->name('reviews.store')->middleware('auth');

// Контакты
Route::view('/contacts', 'contacts')->name('contacts');

// Подписка
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe.store');
Route::get('/unsubscribe/{email}', [SubscribeController::class, 'unsubscribe'])->name('unsubscribe');

// Аутентификация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Личный кабинет (только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/profile/order/{order}', [ProfileController::class, 'orderShow'])->name('profile.order.show');
    Route::post('/profile/order/{order}/repeat', [ProfileController::class, 'repeatOrder'])->name('profile.order.repeat');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

// Админ-панель (только для администраторов)
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Управление товарами
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::post('products/{product}/toggle-hit', [App\Http\Controllers\Admin\ProductController::class, 'toggleHit'])->name('admin.products.toggle-hit');
    
    // Управление категориями
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    
    // Управление заказами
    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.orders.show');
    Route::put('orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('admin.orders.status');
    
    // Управление отзывами
    Route::get('reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('admin.reviews.index');
    Route::post('reviews/{review}/approve', [App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::delete('reviews/{review}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('admin.reviews.destroy');
    
    // Управление статьями
    Route::get('articles', [App\Http\Controllers\Admin\ArticleController::class, 'index'])->name('admin.articles.index');
    Route::get('articles/create', [App\Http\Controllers\Admin\ArticleController::class, 'create'])->name('admin.articles.create');
    Route::post('articles', [App\Http\Controllers\Admin\ArticleController::class, 'store'])->name('admin.articles.store');
    Route::get('articles/{article}/edit', [App\Http\Controllers\Admin\ArticleController::class, 'edit'])->name('admin.articles.edit');
    Route::put('articles/{article}', [App\Http\Controllers\Admin\ArticleController::class, 'update'])->name('admin.articles.update');
    Route::delete('articles/{article}', [App\Http\Controllers\Admin\ArticleController::class, 'destroy'])->name('admin.articles.destroy');
    
    // Управление подписчиками
    Route::get('subscribers', [App\Http\Controllers\Admin\SubscriberController::class, 'index'])->name('admin.subscribers.index');
    Route::delete('subscribers/{subscriber}', [App\Http\Controllers\Admin\SubscriberController::class, 'destroy'])->name('admin.subscribers.destroy');
    
    // Настройки
    Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
});