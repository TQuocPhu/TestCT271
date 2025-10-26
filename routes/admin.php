<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Middleware\DefaultAdminData;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::middleware(['check.auth.admin'])->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login-post');
    });


    Route::middleware(['auth.custom', DefaultAdminData::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');   

        // Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

        //Account Admin
        Route::get('/profile', [AccountController::class, 'index'])->name('admin.profile');
        Route::post('/profile/update', [AccountController::class, 'updateProfile'])->name('admin.profile.update');
        Route::get('/notification', [NotificationController::class, 'index'])->name('admin.notification.index');
        Route::post('/notification/read', [NotificationController::class, 'read'])->name('admin.notification.read');


        Route::middleware(['check.permission:manage_users'])->group(function () {
            //*************
            // User Management
            // ************* */
            Route::get('/users', [UsersController::class, 'index'])->name('admin.users.index');

            //user upgrade
            Route::post('/user/upgrade', [UsersController::class, 'upgradeToStaff'])->name('admin.user.upgrade');

            //update Status
            Route::post('/user/update-status', [UsersController::class, 'updateStatus'])->name('admin.user.update-status');
        });

        Route::middleware(['check.permission:manage_categories'])->group(function () {
            //*************
            // Categories Management
            // ************* */
            Route::get('/categories/add', [CategoryController::class, 'showFormAddCategory'])->name('admin.categories.add');
            // add category
            Route::post('/categories/add', [CategoryController::class, 'addCategory'])->name('admin.categories.add-post');
            //hiển thị danh sách category
            Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
            //update category
            Route::post('/category/update', [CategoryController::class, 'updateCategory'])->name('admin.categories.update');
            //delete category
            Route::post('/category/delete', [CategoryController::class, 'deleteCategory'])->name('admin.categories.delete');
        });

        Route::middleware(['check.permission:manage_products'])->group(function () {
            //*************
            // Product Management
            // ************* */
            Route::get('/product/add', [ProductController::class, 'showFormAddProduct'])->name('admin.product.add');
            // add product
            Route::post('/product/add', [ProductController::class, 'addProduct'])->name('admin.product.add-post');
            //hiển thị danh sách product
            Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
            //update product
            Route::post('/product/update', [ProductController::class, 'updateProduct'])->name('admin.product.update');
            //delete product
            Route::post('/product/delete', [ProductController::class, 'deleteProduct'])->name('admin.product.delete');
        });

        //*************
        // Order Management
        // ************* */
        Route::middleware(['check.permission:manage_orders'])->group(function () {

            //hiển thị danh sách order
            Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
            Route::post('/order/confirm', [OrderController::class, 'confirmStatusOrder'])->name('admin.order.confirm');
            Route::get('/order-detail/{id}', [OrderController::class, 'showOrderDetail'])->name('admin.order-detail');

            //Gửi hóa đơn qua email
            Route::post('/order-detail/send-invoice-email', [OrderController::class, 'sendInvoiceEmail'])->name('admin.order.sendInvoice');
            //admin hủy đơn hàng
            Route::post('/order-detail/cancel-order', [OrderController::class, 'cancelOrder'])->name('admin.order.cancel');
        });

        //*************
        // Contact Management
        // ************* */
        Route::middleware(['check.permission:manage_contacts'])->group(function () {

            //hiển thị Danh sach contact
            Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts.index');
            Route::post('/contact/reply', [ContactController::class, 'replyContact'])->name('admin.contact.reply');
        });
    });
});
