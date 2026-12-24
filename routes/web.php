<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductBatchController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\OrderTrackingController;
use App\Http\Controllers\Front\ProductController as FrontProductController;
use App\Http\Controllers\ProfileController;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Route;

// Public Front Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/boutique', [FrontProductController::class, 'catalog'])->name('catalog');
Route::get('/categorie/{category:slug}', [FrontProductController::class, 'category'])->name('category.products');
Route::get('/produit/{product:slug}', [FrontProductController::class, 'show'])->name('product.show');
Route::get('/recherche', [FrontProductController::class, 'search'])->name('search');

// Contact rapide
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Cart & Checkout Routes (client connecté avec un profil complet obligatoire)
Route::middleware(['auth', 'profile.complete'])->group(function () {
    Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
    Route::post('/panier/ajouter', [CartController::class, 'add'])->name('cart.add');
    Route::post('/panier/modifier', [CartController::class, 'update'])->name('cart.update');
    Route::post('/panier/supprimer', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/panier/supprimer-tout', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/panier/nombre', [CartController::class, 'count'])->name('cart.count');

    Route::get('/commander', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/commander/traiter', [CheckoutController::class, 'process'])->name('checkout.process');
});

Route::middleware('auth')->get('/commande/{order:order_number}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

// Order Tracking
Route::get('/suivi-commande/{orderNumber}', [OrderTrackingController::class, 'track'])->name('orders.track');
Route::middleware('auth')->get('/mes-commandes', [OrderTrackingController::class, 'myOrders'])->name('orders.mine');

// Breeze Auth Routes (override dashboard redirect)
Route::get('/dashboard', function () {
    if (auth()->user()?->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Categories
    Route::resource('categories', CategoryController::class)->parameters([
        'categories' => 'category',
    ]);

    // Products
    Route::resource('products', ProductController::class)->parameters([
        'products' => 'product',
    ]);
    Route::delete('/products/{product}/image/{imageId}', [ProductController::class, 'deleteImage'])->name('products.image.delete');
    Route::post('/products/{product}/image/{imageId}/primary', [ProductController::class, 'setPrimaryImage'])->name('products.image.primary');

    // Inventory
    Route::get('/inventaire', [InventoryController::class, 'index'])->name('inventory.index');

    // Batches
    Route::resource('batches', ProductBatchController::class)->parameters([
        'batches' => 'batch',
    ])->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

    // Stocks
    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('/stocks/{product}', [StockController::class, 'show'])->name('stocks.show');
    Route::post('/stocks/{product}/adjust', [StockController::class, 'adjust'])->name('stocks.adjust');
    Route::get('/stock-mouvements', [StockController::class, 'movements'])->name('stocks.movements');

    // Orders
    Route::resource('orders', OrderController::class)->parameters([
        'orders' => 'order',
    ])->only(['index', 'show', 'destroy']);
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

    // Users
    Route::resource('users', UserController::class)->parameters([
        'users' => 'user',
    ]);

    // Settings
    Route::get('/parametres', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/parametres', [SettingController::class, 'update'])->name('settings.update');

    // Banners
    Route::resource('banners', BannerController::class)->parameters([
        'banners' => 'banner',
    ]);

    // Notifications
    Route::post('/notifications/read', function () {
        AdminNotification::where('read', false)->update(['read' => true]);

        return redirect()->back()->with('success', 'Notifications marquées comme lues.');
    })->name('notifications.read');
});
