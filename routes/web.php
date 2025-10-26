<?php

use App\Http\Controllers\Clients\CheckoutController;
use App\Http\Controllers\Clients\AccountController;
use App\Http\Controllers\Clients\HomeController;
use App\Http\Controllers\Clients\OrderController;
use App\Http\Controllers\Clients\ProductController;
use App\Http\Controllers\Clients\ReviewController;
use App\Http\Controllers\Clients\WishlistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Clients\AuthController;
use App\Http\Controllers\Clients\CartController;
use App\Http\Controllers\Clients\ContactController;
use App\Http\Controllers\Clients\ForgotPasswordController;
use App\Http\Controllers\Clients\ResetPasswordController;
use App\Http\Controllers\Clients\SearchController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('clients.pages.about');
})->name('about');

Route::get('/service', function () {
    return view('clients.pages.service');
})->name('service');

Route::get('/team', function () {
    return view('clients.pages.team');
})->name('team');

Route::get('/faq', function () {
    return view('clients.pages.faq');
})->name('faq');

//Kich hoat tai khoan
Route::get('/activate/{token}', [AuthController::class, 'activateAccount'])->name('activate');

//Guest
Route::middleware('guest')->group(
    function () {
        //Dang ky
        Route::get('/register', [AuthController::class, 'showRegisterForm'])
            ->name('register');

        Route::post('/register', [AuthController::class, 'register'])->name('register-post');

        //Dang nhap
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login-post');

        //quen mat khau
        Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

        Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');
    }
);


Route::middleware(['auth.custom'])->group(
    function () {
        //Dang xuat
        //su dung  get de test
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
        // Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        //account
        Route::prefix('account')->group(function () {
            Route::get('/', [AccountController::class, 'index'])->name('account');
            Route::put('/update', [AccountController::class, 'update'])->name('account.update');

            Route::post('/change-password', [AccountController::class, 'changePassword'])->name('account.change-password');

            Route::post('/address', [AccountController::class, 'addAddress'])->name('account.addresses.add');
            Route::put('/address/{id}', [AccountController::class, 'updatePrimaryAddress'])->name('account.addresses.update');
            Route::delete('/address/{id}', [AccountController::class, 'deleteAddress'])->name('account.addresses.delete');
        });

        //trang thanh toan
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
        Route::get('/checkout/get-address', [CheckoutController::class, 'getAddress'])->name('checkout.get-address');
            //thanh toan khi nhan hang
        Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
        
        //thanh toán với Paypal
        Route::post('/checkout/paypal', [CheckoutController::class, 'placeOrderPayPal'])->name('checkout.placeOrderPayPal');

        Route::post('/order/{id}/cancel', [OrderController::class, 'cancelOrder'])->name('order.cancel');
        Route::post('/order/{id}/completed', [OrderController::class, 'completedOrder'])->name('order.completed');
        Route::get('/order/{id}', [OrderController::class, 'showOrder'])->name('order.show');

        //Danh gia san pham
        Route::post('/review', [ReviewController::class, 'createReview'])->name('review.create');
        Route::get('/review/{product}', [ReviewController::class, 'loadReview'])->name('review.load');

        //wishlist
        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/add', [WishlistController::class, 'addToWishlist'])->name('wishlist.add');
        Route::post('/wishlist/remove', [WishlistController::class, 'removeWishlistItem'])->name('wishlist.remove');
    }
);

//sản phẩm
Route::get('/products', [ProductController::class, 'index'])->name('product.index');
Route::get('/products/filter', [ProductController::class, 'filter'])->name('product.filter');
//chi tiết sản phẩm
Route::get('/product/{slug}', [ProductController::class, 'detail'])->name('product.detail');

//add-to-cart
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
//remove cart
Route::post('/cart/remove', [CartController::class, 'removeFromMiniCart'])->name('cart.remove');

//mini-cart
Route::get('/mini-cart', [CartController::class, 'showMiniCart'])->name('cart.mini');

//handle page cart
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.index');

//update số lượng
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');

//remove trong trang giỏ hàng
Route::post('/cart/remove-cart', [CartController::class, 'removeCartItemFromDetailCart'])->name('cart.remove-cart');

//Trang lien he
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'sendContact'])->name('contact.sendContact');

//search
Route::get('/search', [SearchController::class, 'index'])->name('search.index');

require __DIR__ . '/admin.php';