<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HistoryController;

// Page d'accueil - Page de bienvenue
Route::get('/', function () {
    // Si l'utilisateur est déjà connecté, rediriger vers le dashboard
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    // Sinon, afficher la page de bienvenue
    return view('welcome');
})->name('home');

// Routes publiques
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/', [AuthController::class, 'login'])->name('home.login'); // Permettre la connexion depuis la page d'accueil
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/connect', function () {
    return view('auth.connect');
})->name('connect');

// Page de téléchargement
Route::get('/download', function () {
    return view('download');
})->name('download');

// Routes Clerk
Route::get('/clerk/login', [App\Http\Controllers\ClerkAuthController::class, 'showLogin'])->name('clerk.login');
Route::get('/clerk/register', [App\Http\Controllers\ClerkAuthController::class, 'showRegister'])->name('clerk.register');
Route::post('/api/clerk/session', [App\Http\Controllers\ClerkAuthController::class, 'syncSession'])->name('clerk.sync');
Route::get('/api/clerk/status', [App\Http\Controllers\ClerkAuthController::class, 'checkStatus'])->name('clerk.status');
Route::post('/api/clerk/logout', [App\Http\Controllers\ClerkAuthController::class, 'logout'])->name('clerk.logout');

// Routes protégées
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard développeur
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/approve/{user}', [AdminController::class, 'approve'])->name('admin.approve');
    Route::delete('/admin/reject/{user}', [AdminController::class, 'reject'])->name('admin.reject');
    Route::post('/admin/block/{user}', [AdminController::class, 'block'])->name('admin.block');
    Route::post('/admin/unblock/{user}', [AdminController::class, 'unblock'])->name('admin.unblock');
    
    // Gestion des versions (admin)
    Route::get('/admin/versions', [App\Http\Controllers\VersionController::class, 'index'])->name('admin.versions');
    Route::post('/admin/versions', [App\Http\Controllers\VersionController::class, 'store'])->name('admin.versions.store');
    Route::post('/admin/beta-tester/{user}', [App\Http\Controllers\VersionController::class, 'toggleBetaTester'])->name('admin.beta-tester.toggle');
    
    // Corbeille (admin)
    Route::get('/admin/trash', [App\Http\Controllers\TrashController::class, 'index'])->name('admin.trash');
    Route::post('/admin/trash/restore/{id}', [App\Http\Controllers\TrashController::class, 'restore'])->name('admin.trash.restore');
    Route::delete('/admin/trash/force-delete/{id}', [App\Http\Controllers\TrashController::class, 'forceDelete'])->name('admin.trash.forceDelete');
    Route::delete('/admin/trash/empty', [App\Http\Controllers\TrashController::class, 'empty'])->name('admin.trash.empty');
    
    // Routes application
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/movements', [MovementController::class, 'index'])->name('movements.index');
    Route::post('/movements', [MovementController::class, 'store'])->name('movements.store');
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/supplies', [SupplyController::class, 'index'])->name('supplies.index');
    Route::post('/supplies', [SupplyController::class, 'store'])->name('supplies.store');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    
    // Routes Historique
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/download/pdf', [HistoryController::class, 'downloadPdf'])->name('history.download.pdf');
    Route::get('/history/download/excel', [HistoryController::class, 'downloadExcel'])->name('history.download.excel');
});

// API pour rafraîchir le token CSRF
Route::get('/api/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});

// API pour rapport de bugs
Route::post('/api/bug-report', [App\Http\Controllers\BugReportController::class, 'report'])->name('bug.report');

// API pour vérification de version
Route::middleware('auth')->group(function () {
    Route::get('/api/version/check', [App\Http\Controllers\VersionController::class, 'checkUpdate'])->name('version.check');
    Route::post('/api/version/update', [App\Http\Controllers\VersionController::class, 'updateVersion'])->name('version.update');
});
