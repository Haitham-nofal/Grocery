<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\DeliveryPartnerController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromotionBannerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupportAgentController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// Admin Dashboard & Operations Routes
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // 1. Dashboard Overview
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Catalog & Inventory
    Route::prefix('catalog')->name('catalog.')->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('inventory', [ProductController::class, 'inventory'])->name('inventory.index');
        Route::get('inventory/low-stock', [ProductController::class, 'lowStock'])->name('inventory.low-stock');
        Route::post('inventory/{product}/stock', [ProductController::class, 'updateStock'])->name('inventory.stock.update');

        Route::get('pricing', [ProductController::class, 'pricingOffers'])->name('pricing.index');
        Route::post('pricing/{product}', [ProductController::class, 'updatePricing'])->name('pricing.update');
    });

    // 3. Categories
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('subcategories', [CategoryController::class, 'subcategories'])->name('subcategories');
        Route::get('{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // 4. Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('{order}', [OrderController::class, 'show'])->name('show');
        Route::patch('{order}/status', [OrderController::class, 'updateStatus'])->name('status.update');
    });

    // 5. Deliveries & Fleet
    Route::prefix('deliveries')->name('deliveries.')->group(function () {
        Route::get('/', [DeliveryController::class, 'overview'])->name('overview');
        Route::get('partners', [DeliveryController::class, 'partners'])->name('partners');
        Route::get('partners/{partner}', [DeliveryController::class, 'partnerDetails'])->name('partners.show');
        Route::get('assignments', [DeliveryController::class, 'assignments'])->name('assignments');
        Route::post('assign', [DeliveryController::class, 'assignDriver'])->name('assign');
        Route::get('sla-performance', [DeliveryController::class, 'slaPerformance'])->name('sla-performance');
        Route::get('history', [DeliveryController::class, 'history'])->name('history');
    });

    // 6. Coupons & Promotions
    Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', [CouponController::class, 'index'])->name('index');
        Route::get('create', [CouponController::class, 'create'])->name('create');
        Route::post('/', [CouponController::class, 'store'])->name('store');
        Route::get('promotions', [PromotionBannerController::class, 'index'])->name('promotions');
        Route::get('{id}', [CouponController::class, 'show'])->name('show');
        Route::delete('{id}', [CouponController::class, 'destroy'])->name('destroy');
    });

    // 6.1 Promotional Banners CRUD
    Route::prefix('promotions')->name('promotions.')->group(function () {
        Route::get('/', [PromotionBannerController::class, 'index'])->name('index');
        Route::get('create', [PromotionBannerController::class, 'create'])->name('create');
        Route::post('/', [PromotionBannerController::class, 'store'])->name('store');
        Route::get('{id}/edit', [PromotionBannerController::class, 'edit'])->name('edit');
        Route::put('{id}', [PromotionBannerController::class, 'update'])->name('update');
        Route::delete('{id}', [PromotionBannerController::class, 'destroy'])->name('destroy');
    });

    // 7. Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('customers', [UserController::class, 'customers'])->name('customers');
        Route::get('admins', [UserController::class, 'admins'])->name('admins');

        // Delivery Partners (Fleet Couriers)
        Route::get('delivery-partners', [DeliveryPartnerController::class, 'index'])->name('delivery-partners');
        Route::post('delivery-partners', [DeliveryPartnerController::class, 'store'])->name('delivery-partners.store');

        // Customer Support Agents
        Route::get('support-agents', [SupportAgentController::class, 'index'])->name('support-agents');
        Route::post('support-agents', [SupportAgentController::class, 'store'])->name('support-agents.store');

        Route::get('{id}', [UserController::class, 'show'])->name('show');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('{id}', [UserController::class, 'update'])->name('update');
    });

    // 8. Roles & Access Control
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'roles'])->name('index');
        Route::get('create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'storeRole'])->name('store');
        Route::get('{role}', [RoleController::class, 'roleDetails'])->name('show');
        Route::get('{role}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('{role}', [RoleController::class, 'update'])->name('update');
        Route::delete('{role}', [RoleController::class, 'destroy'])->name('destroy');
    });

    // 9. Support & AI
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [SupportController::class, 'overview'])->name('overview');
        Route::get('overview', [SupportController::class, 'overview']);
        Route::get('ai-conversations', [SupportController::class, 'aiConversations'])->name('ai-conversations');
        Route::get('ai', [SupportController::class, 'aiConversations'])->name('ai');
        Route::get('human-handoffs', [SupportController::class, 'humanHandoffs'])->name('human-handoffs');
        Route::get('handoffs', [SupportController::class, 'humanHandoffs'])->name('handoffs');
        Route::get('tickets', [SupportController::class, 'tickets'])->name('tickets');
        Route::get('tickets/{id}', [SupportController::class, 'showTicket'])->name('tickets.show');
        Route::patch('tickets/{id}/status', [SupportController::class, 'updateTicketStatus'])->name('tickets.status.update');
        Route::get('refunds', [SupportController::class, 'refundsCompensation'])->name('refunds');
        Route::post('refunds/process', [SupportController::class, 'processRefund'])->name('refunds.process');
    });

    // 10. Frequently Asked Questions (FAQs)
    Route::resource('faqs', FaqController::class);

    // 11. Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('orders', [ReportController::class, 'orders'])->name('orders');
        Route::get('inventory', [ReportController::class, 'inventory'])->name('inventory');
        Route::get('delivery-sla', [ReportCode::class, 'deliverySla'] ?? [ReportController::class, 'deliverySla'])->name('delivery-sla');
        Route::get('customers', [ReportController::class, 'customers'])->name('customers');
    });

    // 12. Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('general', [SettingController::class, 'general'])->name('general');
        Route::get('notifications', [SettingController::class, 'notifications'])->name('notifications');
        Route::post('general', [SettingController::class, 'updateGeneral'])->name('general.update');
        Route::post('notifications', [SettingController::class, 'updateNotifications'])->name('notifications.update');
    });

});


require __DIR__.'/auth.php';