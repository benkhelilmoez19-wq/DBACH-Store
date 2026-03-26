<?php

use Illuminate\Support\Facades\Route;

// AUTHENTIFICATION CONTROLLERS
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AuthController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;

// USER/PUBLIC CONTROLLERS
use App\Http\Controllers\CartController; // <--- LE FIX EST ICI
use App\Http\Controllers\OrderController; 
use App\Models\Product;
use App\Models\Category;

/*
|--------------------------------------------------------------------------
| Web Routes - PROJECT MOEZ DBACH (PREMIUM EDITION)
|--------------------------------------------------------------------------
*/

// --- SECTION PUBLIQUE (VITRINE) ---
Route::get('/', function () {
    $categories = Category::all();
    $products = Product::with(['category', 'variants'])->latest()->get(); 
    return view('index', compact('categories', 'products')); 
})->name('home');

// Liste des catégories et produits par catégorie
Route::get('/categories', [CategoryController::class, 'publicIndex'])->name('categories.index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// Détails d'un produit spécifique
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// --- SECTION PANIER (CART MANAGEMENT) ---
// On utilise le CartController dédié (celui à la racine de /Controllers)
Route::controller(CartController::class)->group(function () {
    // Affiche la page complète du panier
    Route::get('/cart', 'index')->name('cart.index');
    
    // Actions sur le panier (AJAX & Form)
    Route::post('/cart/add/{id}', 'add')->name('cart.add');
    Route::post('/cart/remove/{id}', 'remove')->name('cart.remove');
    Route::post('/cart/clear', 'clear')->name('cart.clear');
});

// --- SECTION COMMANDE (CHECKOUT) ---
Route::middleware('auth')->group(function () {
    Route::post('/checkout/process', [OrderController::class, 'process'])->name('checkout.process');
    Route::get('/order/success', function() { 
        return view('orders.success'); 
    })->name('order.success');
});

// --- SECTION AUTHENTIFICATION ---
Route::middleware('guest')->group(function () {
    // Inscription
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Connexion
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- SECTION ADMINISTRATION (PREFIX ADMIN) ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // 1. DASHBOARD PRINCIPAL
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // 2. GESTION DES UTILISATEURS
    Route::resource('users', AdminUserController::class)->except(['create', 'store', 'show']);

    // 3. GESTION DES ARTICLES (PRODUITS)
    Route::resource('products', ProductController::class);

    // 4. GESTION DES CATÉGORIES
    Route::resource('categories', CategoryController::class);

    // 5. GESTION DES COMMANDES (Admin Side)
    Route::controller(AdminController::class)->group(function () {
        Route::get('/orders', 'orders')->name('orders.index');
        Route::get('/orders/{id}', 'orderShow')->name('orders.show');
        Route::put('/orders/{id}/status', 'orderUpdateStatus')->name('orders.updateStatus');
        Route::delete('/orders/{id}', 'orderDestroy')->name('orders.destroy');
    });

    // 6. AVIS ET REVIEWS
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews.index');
    Route::delete('/reviews/{id}', [AdminController::class, 'reviewDestroy'])->name('reviews.destroy');
});