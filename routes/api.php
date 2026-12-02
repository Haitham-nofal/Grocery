<?php

use App\Http\Controllers\Api\AccountDownloadController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\ResendMfaOtpController;
use App\Http\Controllers\Api\Auth\ResendPasswordResetOtpController;
use App\Http\Controllers\Api\Auth\ResendRegisterOtpController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\Auth\SendLoginOtpController;
use App\Http\Controllers\Api\Auth\SocialLoginController;
use App\Http\Controllers\Api\Auth\VerifyLoginOtpController;
use App\Http\Controllers\Api\Auth\VerifyMfaOtpController;
use App\Http\Controllers\Api\Auth\VerifyPasswordResetOtpController;
use App\Http\Controllers\Api\Auth\VerifyRegisterOtpController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController as ApiCategoryController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CheckoutController;




use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\PointsController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\SmartItemController;
use App\Http\Controllers\Api\SmartListController;

use App\Models\Category;


use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\FavoriteToggleController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PersonalApiController;
use App\Http\Controllers\Api\SecurityApiController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\WhatsAppWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('auth.')->group(function (): void {
    Route::post('/register', RegisterController::class)->middleware('throttle:register')->name('register');
    Route::post('/register/verify', VerifyRegisterOtpController::class)->middleware('throttle:register-verify')->name('register.verify');
    Route::post('/register/resend-otp', ResendRegisterOtpController::class)->middleware('throttle:register-resend')->name('register.resend');

    Route::post('/login', LoginController::class)->middleware('throttle:login')->name('login');
    Route::post('/login/send-otp', SendLoginOtpController::class)->middleware('throttle:login-otp-send')->name('login.otp.send');
    Route::post('/login/verify-otp', VerifyLoginOtpController::class)->middleware('throttle:login-otp-verify')->name('login.otp.verify');

    Route::post('/google', SocialLoginController::class)->middleware('throttle:login')
        ->name('google');

    Route::post('/social/{provider}', SocialLoginController::class)->middleware('throttle:login')
        ->name('social');

    Route::post('/mfa/verify', VerifyMfaOtpController::class)->middleware('throttle:mfa-otp')->name('mfa.verify');

    Route::post('/mfa/fallback', ResendMfaOtpController::class)->middleware('throttle:mfa-fallback')->name('mfa.fallback');

    Route::prefix('password')->name('password.')->group(function (): void {
        Route::post('/forgot', ForgotPasswordController::class)->middleware('throttle:password-forgot')->name('forgot');

        Route::post('/resend-otp', ResendPasswordResetOtpController::class)->middleware('throttle:password-resend')->name('resend-otp');

        Route::post('/verify-otp', VerifyPasswordResetOtpController::class)->middleware('throttle:password-verify')->name('verify-otp');

        Route::post('/reset', ResetPasswordController::class)->middleware('throttle:password-reset')->name('reset');
    });
});

Route::middleware('auth:sanctum')->prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'show']);
    Route::post('/items', [CartController::class, 'store']);
    Route::put('/items/{item}', [CartController::class, 'update']);
    Route::delete('/items/{item}', [CartController::class, 'destroy']);
    Route::delete('/', [CartController::class, 'clear']);

    // Route::apiSingleton("items", CartController::class)->only("show", 'store', 'update', 'destroy');
});

Route::middleware('auth:sanctum')->post('/checkout', [CheckoutController::class, 'store']);

 Route::middleware('auth:sanctum')->prefix('orders')->group(function () {
// Route::prefix('orders')->group(function () {
    Route::get('/', [OrderController::class, 'index']);
    Route::get('/history', [OrderController::class, 'orderHistory']);
    Route::post('/{order}/reorder', [OrderController::class, 'reorder']);
    Route::get('/{order}', [OrderController::class, 'show']);
});

Route::get('/user', [UserController::class, 'show'])->middleware('auth:sanctum');
Route::get('/user/dashboard', [UserDashboardController::class, 'show'])->middleware('auth:sanctum');

Route::get('/products', [ProductsController::class, 'index']);

Route::get('/products', [ProductsController::class, 'index']);

// Route::get('subCategories/{category}', [CategoryController::class, 'getSubCategories']);
// Route::get('search', [CategoryController::class, 'search']);
// Route::get('productCategories/{category}', [CategoryController::class, 'getProducts']);
Route::get('subCategories/{category}', [ApiCategoryController::class, 'getSubCategories']);
Route::get('search', [ApiCategoryController::class, 'search']);
Route::get('productCategories/{category}', [ApiCategoryController::class, 'getProducts']);
Route::get('/categories', [ApiCategoryController::class, 'index']);

Route::get('/products/{product}', [ProductsController::class, 'show'])->name('products.show');
Route::get('/products/{product}/bought-together', [ProductsController::class, 'boughtTogether']);
Route::get('subCategories/{category}', [CategoryController::class, 'getSubCategories']);
Route::get('search', [CategoryController::class, 'search']);
Route::get('productCategories/{category}', [CategoryController::class, 'getProducts']);
Route::get('/categories', [CategoryController::class, 'index']);




Route::get('/user/orders', [OrderHistoryController::class, 'show'])->middleware('auth:sanctum');
Route::get('/user/payment-methods', [PaymentMethodController::class, 'show'])->middleware('auth:sanctum');
Route::get('/support', [SupportController::class, 'index']);
Route::get('/faq', [FaqController::class, 'index']);
Route::prefix('user')->middleware('auth:sanctum')->group(function (): void {

    Route::apiSingleton('settings', SettingController::class)->only('show', 'update', 'destroy')->destroyable();
    Route::get('account/download', AccountDownloadController::class);
    Route::resource('/coupons', CouponController::class);
    Route::get('/points', [PointsController::class, 'calculate']);

    Route::resource('addresses', AddressController::class);
    Route::resource('smart-lists', SmartListController::class);
    Route::post('smart-lists/{smartList}/items', [SmartItemController::class, 'toggleSmartItemList']);
    Route::post('favorite/toggle', [FavoriteToggleController::class, 'toggle']);
    Route::get('favorite', [FavoriteController::class, 'index']);
    Route::get('profile-info', [DashboardApiController::class, 'index']);
    Route::get('personal-info', [PersonalApiController::class,'index']);

     Route::patch('/profile',[PersonalApiController::class, 'updateProfile']);
     Route::patch('/personal/settings',[SecurityApiController::class, 'updateSetting']);
     Route::delete('/personal/settings/delete',[SecurityApiController::class,'destroy']);



});








