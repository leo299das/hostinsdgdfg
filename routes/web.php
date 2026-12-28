<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KharchifyController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\XyleeController;
use Illuminate\Support\Facades\Route;

// Public Storefront, SEO Sitemap & Xylee AI
Route::get('/sitemap.xml', function () {
    $pages = [
        ['url' => url('/'), 'priority' => '1.0', 'freq' => 'daily'],
        ['url' => route('minecraft'), 'priority' => '0.9', 'freq' => 'weekly'],
        ['url' => route('vps'), 'priority' => '0.9', 'freq' => 'weekly'],
        ['url' => route('creators'), 'priority' => '0.8', 'freq' => 'weekly'],
        ['url' => route('infrastructure'), 'priority' => '0.7', 'freq' => 'monthly'],
        ['url' => route('about'), 'priority' => '0.6', 'freq' => 'monthly'],
        ['url' => route('refund'), 'priority' => '0.6', 'freq' => 'monthly'],
        ['url' => route('support'), 'priority' => '0.7', 'freq' => 'weekly'],
    ];
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($pages as $p) {
        $xml .= "  <url><loc>{$p['url']}</loc><lastmod>" . now()->toAtomString() . "</lastmod><changefreq>{$p['freq']}</changefreq><priority>{$p['priority']}</priority></url>\n";
    }
    $xml .= '</urlset>';
    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

Route::post('/xylee/chat', [XyleeController::class, 'chat'])->name('xylee.chat');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/minecraft', [HomeController::class, 'minecraft'])->name('minecraft');
Route::get('/vps', [HomeController::class, 'vps'])->name('vps');
Route::get('/infrastructure', [HomeController::class, 'infrastructure'])->name('infrastructure');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/refund-policy', [HomeController::class, 'refund'])->name('refund');
Route::get('/creators', [CreatorController::class, 'index'])->name('creators');
Route::post('/creators/apply', [CreatorController::class, 'apply'])->name('creators.apply');
Route::post('/waitlist', [CreatorController::class, 'joinWaitlist'])->name('waitlist.join');
Route::get('/support', [HomeController::class, 'support'])->name('support');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// E-Commerce Store & Cart
Route::get('/order/{plan:slug}', [StoreController::class, 'configure'])->name('store.configure');
Route::post('/order/{plan:slug}', [StoreController::class, 'addToCart'])->name('store.add');
Route::get('/cart', [StoreController::class, 'cart'])->name('cart.index');
Route::post('/cart/coupon', [StoreController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [StoreController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::delete('/cart/{key}', [StoreController::class, 'removeFromCart'])->name('cart.remove');

// Authenticated Client Portal
Route::middleware('auth')->group(function () {
    Route::post('/checkout', [StoreController::class, 'checkout'])->name('checkout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/services', [DashboardController::class, 'services'])->name('dashboard.services');
    Route::get('/dashboard/services/{service}', [DashboardController::class, 'showService'])->name('services.show');
    Route::get('/dashboard/invoices', [DashboardController::class, 'invoices'])->name('dashboard.invoices');
    Route::get('/dashboard/invoices/{invoice}', [DashboardController::class, 'showInvoice'])->name('invoices.show');
    Route::post('/dashboard/invoices/{invoice}/pay', [DashboardController::class, 'submitPayment'])->name('invoices.pay');
    Route::post('/dashboard/invoices/{invoice}/wallet-pay', [DashboardController::class, 'payWithWallet'])->name('invoices.wallet_pay');
    Route::get('/dashboard/wallet', [DashboardController::class, 'wallet'])->name('dashboard.wallet');
    Route::post('/dashboard/wallet/topup', [DashboardController::class, 'requestTopup'])->name('dashboard.wallet.topup');
    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::post('/dashboard/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');

    // Tickets
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
});

// Staff / Admin Portal (RBAC)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Finance + Super Admin
    Route::middleware('role:finance')->group(function () {
        Route::get('/invoices', [AdminController::class, 'invoices'])->name('invoices');
        Route::post('/invoices/{invoice}/approve', [AdminController::class, 'approveInvoice'])->name('invoices.approve');

        Route::get('/kharchify', [KharchifyController::class, 'index'])->name('kharchify');
        Route::post('/kharchify/expenses', [KharchifyController::class, 'storeExpense'])->name('kharchify.expenses.store');
        Route::delete('/kharchify/expenses/{expense}', [KharchifyController::class, 'deleteExpense'])->name('kharchify.expenses.delete');
        Route::post('/kharchify/budgets', [KharchifyController::class, 'saveBudget'])->name('kharchify.budgets.save');
        Route::get('/kharchify/export', [KharchifyController::class, 'exportCsv'])->name('kharchify.export');

        Route::get('/coupons', [AdminController::class, 'coupons'])->name('coupons');
        Route::post('/coupons', [AdminController::class, 'storeCoupon'])->name('coupons.store');
        Route::delete('/coupons/{coupon}', [AdminController::class, 'deleteCoupon'])->name('coupons.delete');
    });

    // Support + Super Admin
    Route::middleware('role:support')->group(function () {
        Route::get('/services', [AdminController::class, 'services'])->name('services');
        Route::post('/services/{service}', [AdminController::class, 'updateService'])->name('services.update');
        Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
        Route::get('/creators', [CreatorController::class, 'adminIndex'])->name('creators');
        Route::post('/creators/{application}/status', [CreatorController::class, 'updateStatus'])->name('creators.status');
    });

    // Super Admin only
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/plans', [AdminController::class, 'plans'])->name('plans');
        Route::post('/plans', [AdminController::class, 'storePlan'])->name('plans.store');
        Route::post('/plans/{plan}/toggle', [AdminController::class, 'togglePlan'])->name('plans.toggle');

        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');

        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit');
    });
});
