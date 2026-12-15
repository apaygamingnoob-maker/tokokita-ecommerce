<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Customer\StorefrontController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController;

// Halaman utama
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Login dan Register
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    // Lupa Password
    Route::get('/forgot-password',
    [PasswordResetController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password',
    [PasswordResetController::class, 'sendResetLink'])
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}',
    [PasswordResetController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password',
    [PasswordResetController::class, 'resetPassword'])
        ->name('password.update');

});

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Pengalihan dashboard berdasarkan role
    Route::get('/dashboard', function () {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('customer.dashboard');

    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// Halaman khusus admin
    Route::middleware(['auth', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {


        // Dashboard Admin
        Route::get('/dashboard', function () {

            // Statistik kategori dan produk
            $totalCategories = Category::count();
            $totalProducts = Product::count();
            $activeProducts = Product::where('is_active', true)->count();
            $totalCustomers = User::where('role', 'customer')->count();
            $totalStock = Product::sum('stock');

            // Statistik pesanan
            $totalOrders = Order::count();
            $pendingOrders = Order::where('status', 'pending')->count();
            $processingOrders = Order::where('status', 'processing')->count();
            $shippedOrders = Order::where('status', 'shipped')->count();
            $completedOrders = Order::where('status', 'completed')->count();
            $cancelledOrders = Order::where('status', 'cancelled')->count();

            // Statistik metode pembayaran
            $totalCodOrders = Order::where('payment_method', 'cod')->count();

            $totalDanaOrders = Order::where('payment_method', 'bank_transfer')->count();

            // Statistik status pembayaran
            $unpaidPayments = Order::where('payment_status', 'unpaid')->count();

            $waitingPayments = Order::where(
                'payment_status',
                'waiting_verification'
            )->count();

            $paidPayments = Order::where('payment_status', 'paid')->count();

            $rejectedPayments = Order::where('payment_status', 'rejected')->count();

            // Pendapatan dari seluruh pembayaran yang sudah lunas
            $totalRevenue = Order::where('payment_status', 'paid')
                ->sum('total_amount');

            // Pendapatan berdasarkan metode pembayaran
            $codRevenue = Order::where('payment_method', 'cod')
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $danaRevenue = Order::where('payment_method', 'bank_transfer')
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            // Lima pesanan terbaru
            $recentOrders = Order::with('user')
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact(
                'totalCategories',
                'totalProducts',
                'activeProducts',
                'totalCustomers',
                'totalStock',
                'totalOrders',
                'pendingOrders',
                'processingOrders',
                'shippedOrders',
                'completedOrders',
                'cancelledOrders',
                'totalCodOrders',
                'totalDanaOrders',
                'unpaidPayments',
                'waitingPayments',
                'paidPayments',
                'rejectedPayments',
                'totalRevenue',
                'codRevenue',
                'danaRevenue',
                'recentOrders'
            ));

        })->name('dashboard');



        // CRUD Kategori
        Route::resource('categories', CategoryController::class);

        // CRUD Produk
        Route::resource('products', ProductController::class);

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
        
        Route::patch('/orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])
            ->name('orders.verifyPayment');

        Route::patch('/orders/{order}/mark-cod-paid', [AdminOrderController::class, 'markCodAsPaid'])
            ->name('orders.markCodAsPaid');

        Route::get('/orders/{order}/payment-proof', [AdminOrderController::class, 'downloadPaymentProof'])
            ->name('orders.paymentProof');

        Route::get('/payments', [AdminOrderController::class, 'payments'])
            ->name('payments.index');

        Route::get('/payments/export', [AdminOrderController::class, 'exportPayments'])
            ->name('payments.export');

    });


// Halaman khusus customer

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        
Route::get('/dashboard', function () {

    $categories = Category::withCount([
        'products' => function ($query) {
            $query->where('is_active', true)
                  ->where('stock', '>', 0);
        }
    ])
    ->orderBy('name')
    ->take(6)
    ->get();

    $featuredProducts = Product::with('category')
        ->where('is_active', true)
        ->where('stock', '>', 0)
        ->latest()
        ->take(8)
        ->get();

    return view('customer.dashboard', compact(
        'categories',
        'featuredProducts'
    ));

})->name('dashboard');


        // Katalog Produk Customer
        Route::get('/products', [StorefrontController::class, 'index'])
            ->name('products.index');

        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart.index');

        Route::post('/cart/{product}', [CartController::class, 'store'])
            ->name('cart.store');

        Route::patch('/cart/{cartItem}', [CartController::class, 'update'])
            ->name('cart.update');

        Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
            ->name('cart.destroy');
        
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout.index');
        
        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');
        
        Route::post('/orders/{order}/payment-proof', [OrderController::class, 'uploadPaymentProof'])
            ->name('orders.payment-proof');

    });

