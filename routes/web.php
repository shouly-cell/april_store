<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentReviewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/language', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:en,km'],
        'return_to' => ['nullable', 'string'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    $returnTo = $validated['return_to'] ?? '/';
    if (!str_starts_with($returnTo, '/') || str_starts_with($returnTo, '//')) {
        $returnTo = '/';
    }

    return redirect()->to($returnTo);
})->name('language.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product}/review', [ProductController::class, 'review'])->middleware('auth')->name('products.review');

Route::get('/quiz', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/quiz', [QuizController::class, 'result'])->name('quiz.result');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [CheckoutController::class, 'orders'])->name('orders.index');
    Route::get('/admin', [ReportController::class, 'index'])->name('admin.report');
    Route::get('/admin/payment-submissions/{paymentSubmission}/proof', [PaymentReviewController::class, 'proof'])->name('admin.payment-submissions.proof');
    Route::post('/admin/payment-submissions/{paymentSubmission}/approve', [PaymentReviewController::class, 'approve'])->name('admin.payment-submissions.approve');
    Route::post('/admin/payment-submissions/{paymentSubmission}/reject', [PaymentReviewController::class, 'reject'])->name('admin.payment-submissions.reject');
    Route::post('/admin/products', [ProductController::class, 'adminStore'])->name('admin.products.store');
    Route::put('/admin/products/{product}', [ProductController::class, 'adminUpdate'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [ProductController::class, 'adminDestroy'])->name('admin.products.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
