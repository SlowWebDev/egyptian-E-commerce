<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\Admin\UnifiedSeoController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

// Static Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Products 
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Product Details (merged with Buy page)
Route::get('/products/{slug}', [ProductController::class, 'buy'])->name('products.show');
Route::get('/products/{slug}/buy', [ProductController::class, 'buy'])->name('products.buy');

// Reviews
Route::post('/products/{slug}/reviews', [ReviewController::class, 'store'])->name('products.reviews.store');

// Orders: submit order and success page
Route::post('/products/{slug}/order', [OrderController::class, 'store'])
    ->name('orders.store'); // custom anti-spam inside controller

// Cart checkout
Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout.form');
Route::post('/checkout', [OrderController::class, 'checkout'])
    ->name('checkout.submit');


// Cart (session-based)
use App\Http\Controllers\CartController;
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('summary', [CartController::class, 'summary'])->name('summary');
    Route::post('add', [CartController::class, 'add'])->name('add');
    Route::patch('update', [CartController::class, 'update'])->name('update');
    Route::delete('remove', [CartController::class, 'remove'])->name('remove');
    Route::delete('clear', [CartController::class, 'clear'])->name('clear');
});

// Contact 
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store')
    ->middleware('throttle:10,1');

// Sitemap
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');

// Block directory listing for /storage by serving the app 404 page
Route::get('/storage', [HomeController::class, 'blockStorage']);
/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
// Redirect login to admin.login for backward compatibility
Route::get('login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::middleware(['web', 'guest'])->group(function () {
    Route::get('admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('admin/login', [LoginController::class, 'login'])
        ->name('admin.login.submit')
        ->middleware('throttle:5,1');
    Route::post('admin/register', [LoginController::class, 'register'])
        ->name('admin.register')
        ->middleware('throttle:3,1');
});

// 2FA Routes (require authentication but not full 2FA verification)
Route::prefix('admin')->name('admin.')->middleware(['web', 'auth'])->group(function () {
    Route::get('2fa/setup', [TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('2fa/verify', [TwoFactorController::class, 'verify'])
        ->name('2fa.verify')
        ->middleware('throttle:5,1');
    Route::get('2fa/verify', [TwoFactorController::class, 'showVerify'])->name('2fa.show-verify');
    Route::post('2fa/verify-code', [TwoFactorController::class, 'processVerify'])
        ->name('2fa.process-verify')
        ->middleware('throttle:10,1');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['web', 'auth', '2fa', 'security', 'track.activity'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Logout Route
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Settings Routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/logo', [SettingsController::class, 'updateLogo'])->name('settings.logo');
    Route::get('/settings/logos', [SettingsController::class, 'getLogos'])->name('settings.logos');
    Route::post('/settings/footer', [SettingsController::class, 'updateFooter'])->name('settings.footer');

    // Page Management Routes
    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('/home', [PagesController::class, 'home'])->name('home');
        Route::put('/home', [PagesController::class, 'updateHome'])->name('home.update');
        Route::get('/about', [PagesController::class, 'about'])->name('about');
        Route::put('/about', [PagesController::class, 'updateAbout'])->name('about.update');
        Route::get('/contact', [PagesController::class, 'contact'])->name('contact');
        Route::put('/contact', [PagesController::class, 'updateContact'])->name('contact.update');
    });

    // Products Management 
    Route::resource('products', AdminProductController::class)->parameters([
        'products' => 'product'
    ]);

    // Products bulk actions (assign category, delete multiple)
    Route::post('products/bulk', [AdminProductController::class, 'bulk'])
        ->name('products.bulk');

    // Bulk import/export (CSV)
    Route::get('products/bulk/export.csv', [\App\Http\Controllers\Admin\ProductBulkController::class, 'exportCsv'])
        ->name('products.bulk.export');
    Route::get('products/bulk/template.csv', [\App\Http\Controllers\Admin\ProductBulkController::class, 'templateCsv'])
        ->name('products.bulk.template');
    Route::post('products/bulk/import', [\App\Http\Controllers\Admin\ProductBulkController::class, 'import'])
        ->name('products.bulk.import');

    // Orders Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('index');
        Route::get('/new', [\App\Http\Controllers\Admin\OrderController::class, 'newOrders'])->name('new');
        Route::get('/processing', [\App\Http\Controllers\Admin\OrderController::class, 'processingOrders'])->name('processing');
        Route::get('/delivered', [\App\Http\Controllers\Admin\OrderController::class, 'deliveredOrders'])->name('delivered');
        Route::get('/canceled', [\App\Http\Controllers\Admin\OrderController::class, 'canceledOrders'])->name('canceled');
        Route::get('/archived', [\App\Http\Controllers\Admin\OrderController::class, 'archivedOrders'])->name('archived');
        Route::get('/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('show');
        Route::patch('/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'update'])->name('update');
        Route::delete('/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('destroy');
        Route::post('/{order}/accept', [\App\Http\Controllers\Admin\OrderController::class, 'accept'])->name('accept');
        Route::post('/{order}/reject', [\App\Http\Controllers\Admin\OrderController::class, 'reject'])->name('reject');
        Route::post('/{order}/delivered', [\App\Http\Controllers\Admin\OrderController::class, 'markDelivered'])->name('mark-delivered');
        Route::post('/{order}/whatsapp', [\App\Http\Controllers\Admin\OrderController::class, 'sendWhatsApp'])->name('whatsapp');
        Route::get('/{order}/whatsapp-link', [\App\Http\Controllers\Admin\OrderController::class, 'getWhatsAppLink'])->name('whatsapp-link');
    });


    // Contact Management
    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
    Route::patch('contacts/{contact}/status', [AdminContactController::class, 'updateStatus'])->name('contacts.status');
    Route::patch('contacts/mark-all-read', [AdminContactController::class, 'markAllAsRead'])->name('contacts.mark-all-read');

    // Reviews Management (per product)
    Route::prefix('products/{product}/reviews')->name('reviews.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('index');
        Route::patch('/{review}/status', [\App\Http\Controllers\Admin\ReviewController::class, 'updateStatus'])->name('status');
        Route::delete('/{review}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('destroy');
    });

    // Security Management Routes
    Route::prefix('security')->name('security.')->group(function () {
        Route::get('/', [SecurityController::class, 'overview'])->name('overview');
        Route::patch('/password', [SecurityController::class, 'updatePassword'])
            ->name('update-password')
            ->middleware('throttle:3,5');
        Route::patch('/email', [SecurityController::class, 'updateEmail'])
            ->name('update-email')
            ->middleware('throttle:2,10');
        Route::get('/activity-logs', [SecurityController::class, 'activityLogs'])->name('activity-logs');
        Route::get('/security-events', [SecurityController::class, 'securityEvents'])->name('security-events');
        Route::get('/device-management', [SecurityController::class, 'deviceManagement'])->name('device-management');
        Route::patch('/devices/{device}/block', [SecurityController::class, 'blockDevice'])->name('device-block');
        Route::patch('/devices/{device}/unblock', [SecurityController::class, 'unblockDevice'])->name('device-unblock');
        Route::get('/verify-2fa', [SecurityController::class, 'show2FAVerification'])->name('verify-2fa');
        Route::post('/verify-2fa', [SecurityController::class, 'process2FAVerification'])->name('process-2fa');
        Route::get('/settings', [SecurityController::class, 'settings'])->name('settings');
    });

    // Unified SEO Management Routes
    Route::prefix('seo')->name('seo.')->group(function () {
        Route::get('/', [UnifiedSeoController::class, 'index'])->name('unified');
        Route::post('/update', [UnifiedSeoController::class, 'update'])->name('update');
        Route::post('/reset', [UnifiedSeoController::class, 'reset'])->name('reset');
        Route::get('/preview/{page}', [UnifiedSeoController::class, 'preview'])->name('preview');
    });
});