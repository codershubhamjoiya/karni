<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Models\Category;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('user', UserController::class)->only(['create', 'store']);

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login', [UserController::class, 'checkLogin'])->name('login.check');
Route::get('/login/verify', [UserController::class, 'verifyForm'])->name('login.verify');
Route::post('/login/verify', [UserController::class, 'verifyOtp'])->name('login.verify.post');

Route::middleware('auth')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('user.index');

    Route::resource('user', UserController::class)->except(['create', 'store', 'index']);

    Route::middleware('role:customer,vendor,admin')->group(function () {
        Route::resource('category', CategoryController::class);
        Route::resource('product', ProductController::class)->only(['index', 'show']);

        Route::get('/vendor/products/view', function () {
            $products = \App\Models\Product::with('category')
                ->where('status', true)
                ->where('stock', '>', 0)
                ->get();

            return view('customer.products', compact('products'));
        })->name('vendor.products.view');

        Route::get('/customer/profile', function () {
            $user = Auth::user();
            return view('customer.profile', compact('user'));
        })->name('customer.profile');

        Route::get('/customer/products', function (Request $request) {
            $categories = Category::where('status', true)->get();

            $products = \App\Models\Product::with('category')
                ->where('status', true)
                ->where('stock', '>', 0);

            if ($request->filled('search')) {
                $products->where(function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->search . '%')
                          ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            }

            if ($request->filled('category_id')) {
                $products->where('category_id', $request->category_id);
            }

            if ($request->filled('min_price')) {
                $products->where('price', '>=', $request->min_price);
            }

            if ($request->filled('max_price')) {
                $products->where('price', '<=', $request->max_price);
            }

            $products = $products->get();

            return view('customer.products', compact('products', 'categories'));
        })->name('customer.products');
    });

    // Cart routes
    Route::middleware('role:customer')->group(function () {
        Route::get('/cart', [CartController::class, 'index'])->name('customer.cart');
        Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
        Route::post('/cart/item/{cartItem}/update', [CartController::class, 'updateQuantity'])->name('cart.update');
        Route::delete('/cart/item/{cartItem}', [CartController::class, 'removeFromCart'])->name('cart.remove');
        Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

        // Checkout routes
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])
            ->name('checkout.confirmation');

        // Customer orders
        Route::get('/orders', [OrderController::class, 'customerIndex'])->name('customer.orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'customerShow'])->name('customer.orders.show');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('customer.orders.cancel');
    });

    // Vendor orders
    Route::middleware('role:vendor,admin')->group(function () {
        Route::get('/vendor/orders', [OrderController::class, 'vendorIndex'])->name('vendor.orders.index');
        Route::get('/vendor/orders/{order}', [OrderController::class, 'vendorShow'])->name('vendor.orders.show');
        Route::post('/vendor/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('vendor.orders.update-status');
    });

    Route::middleware('role:vendor,admin')->group(function () {
        Route::get('/vendor/dashboard', [VendorController::class, 'dashboard'])->name('vendor.dashboard');
        Route::get('/vendor/profile', [VendorController::class, 'profile'])->name('vendor.profile');
        Route::post('/vendor/profile', [VendorController::class, 'storeProfile'])->name('vendor.profile.store');

        Route::resource('vendor/products', ProductController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->names([
                'index' => 'vendor.products.index',
                'create' => 'vendor.products.create',
                'store' => 'vendor.products.store',
                'edit' => 'vendor.products.edit',
                'update' => 'vendor.products.update',
                'destroy' => 'vendor.products.destroy',
            ]);
    });
});
Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');