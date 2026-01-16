<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Game;
use App\Models\Shop;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\CartWishlistController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\AppealController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\BuyerOrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\AdminShopController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\AdminTaxController;
use App\Http\Controllers\AdminCouponController;
use App\Http\Controllers\RankController; // [BARU] Import RankController
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\ReportController; // [BARU]

/*
|--------------------------------------------------------------------------
| Web Routes (YunaPay)
|--------------------------------------------------------------------------
*/

// ====================================================
// 1. ROUTE PUBLIK (Bisa diakses Tamu & Member)
// ====================================================

// API Playlist Musik Latar
Route::get('/api/music/playlist', [MusicController::class, 'playlist'])->name('api.music.playlist');

// Halaman Depan (Welcome)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Detail Game
Route::get('/game/{slug}', [HomeController::class, 'show'])->name('game.detail');

// Proses Checkout / Beli
Route::post('/checkout', [TransactionController::class, 'store'])->name('checkout.process');

// Detail Produk
Route::get('/item/{slug}', [ProductDetailController::class, 'show'])->name('product.detail');

// Halaman Profil Publik
Route::get('/profile/{username}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/u/{user}', [UserProfileController::class, 'show'])->name('user.profile.show');

// Review Produk
Route::get('/product/{slug}/reviews', [ProductController::class, 'reviews'])->name('product.reviews');


// ====================================================
// 2. ROUTE KHUSUS MEMBER (Wajib Login)
// ====================================================
Route::middleware('auth')->group(function () {

    // === [BARU] RANK SYSTEM & INVENTORY ===
    Route::get('/rank-journey', [RankController::class, 'journey'])->name('rank.journey');
    Route::post('/rank/claim', [RankController::class, 'claimReward'])->name('rank.claim');
    Route::get('/inventory', [RankController::class, 'inventory'])->name('inventory.index');
    Route::delete('/inventory/coupon/{id}', [TransactionController::class, 'destroyCoupon'])->name('coupon.destroy');
    // ======================================

    // Route Existing (Form Submit Biasa)
    Route::post('/cart/add/{id}', [ProductDetailController::class, 'addToCart'])->name('cart.add');
    Route::post('/wishlist/toggle/{id}', [ProductDetailController::class, 'toggleWishlist'])->name('wishlist.toggle');

    // Route Penghapusan (Fallback)
    Route::delete('/cart/{id}', [ProductDetailController::class, 'destroyCart'])->name('cart.destroy');
    Route::delete('/wishlist/{id}', [ProductDetailController::class, 'destroyWishlist'])->name('wishlist.destroy');

    // Route Khusus API Navbar Realtime
    Route::get('/api/navbar-data', [ProductDetailController::class, 'getNavbarData'])->name('api.navbar');
    Route::delete('/api/cart/{id}', [ProductDetailController::class, 'apiDestroyCart']);
    Route::delete('/api/wishlist/{id}', [ProductDetailController::class, 'apiDestroyWishlist']);

    // My Bag
    Route::get('/my-bag', [CartWishlistController::class, 'index'])->name('cart.index');

    // Route untuk membatalkan pesanan (Restock otomatis)
    Route::post('/transaction/{id}/cancel', [TransactionController::class, 'cancel'])->name('transaction.cancel');

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Profile User (Edit & Update)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/shop', [ProfileController::class, 'updateShop'])->name('profile.shop.update');

    // Inbox
    Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
    Route::patch('/inbox/mark-all-read', [InboxController::class, 'markAllRead'])->name('inbox.markAllRead');
    Route::delete('/inbox/{id}', [InboxController::class, 'destroy'])->name('inbox.destroy');
    Route::post('/inbox/reply', [InboxController::class, 'reply'])->name('inbox.reply');

    // KLAIM KUPON DARI INBOX
    Route::post('/inbox/{id}/claim', [InboxController::class, 'claimCoupon'])->name('inbox.claim');

    // Route Banding (Appeal)
    Route::get('/appeal/create', [AppealController::class, 'create'])->name('appeal.create');
    Route::post('/appeal/store', [AppealController::class, 'store'])->name('appeal.store');

    // MANAJEMEN PESANAN (SELLER)
    Route::get('/seller/orders', [SellerOrderController::class, 'index'])->name('seller.orders.index');
    Route::patch('/seller/orders/{id}', [SellerOrderController::class, 'updateStatus'])->name('seller.order.update');
    Route::post('/seller/orders/{id}/apply-tax-voucher', [SellerOrderController::class, 'applyTaxVoucher'])->name('seller.order.apply_tax');

    // RIWAYAT BELANJA (PEMBELI)
    Route::get('/my-orders', [BuyerOrderController::class, 'index'])->name('buyer.orders');
    Route::patch('/my-orders/{id}/complete', [BuyerOrderController::class, 'completeOrder'])->name('buyer.order.complete');
    Route::post('/my-orders/auto-cancel', [BuyerOrderController::class, 'autoCancel'])->name('buyer.order.autoCancel');
    Route::delete('/my-orders/{id}', [BuyerOrderController::class, 'destroy'])->name('buyer.order.destroy');
    Route::post('/my-orders/{id}/refund', [BuyerOrderController::class, 'requestRefund'])->name('buyer.order.refund');
    Route::patch('/my-orders/{id}/cancel', [BuyerOrderController::class, 'cancelOrder'])->name('buyer.order.cancel');

    // == Rute Keuangan & Pencairan Seller ==
    Route::get('/seller/withdraw', [WithdrawController::class, 'index'])->name('seller.withdraw.index');
    Route::post('/seller/withdraw', [WithdrawController::class, 'process'])->name('seller.withdraw.store');

    // ROUTE PENDAFTARAN TOKO (BARU)
    Route::get('/shop/register', [ShopController::class, 'create'])->name('shop.register');
    Route::post('/shop/register', [ShopController::class, 'store'])->name('shop.store');

    // Review Produk
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Manajemen Produk
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    // Halaman Invoice
    Route::get('/transaction/{invoice_code}', [TransactionController::class, 'show'])->name('transaction.show');

    // Halaman & Proses Pembayaran
    Route::get('/transaction/{invoice_code}/payment', [TransactionController::class, 'payment'])->name('transaction.payment');
    Route::patch('/transaction/{id}/pay', [TransactionController::class, 'markAsPaid'])->name('transaction.markAsPaid');
    Route::post('/transaction/{id}/apply-coupon', [TransactionController::class, 'applyCoupon'])->name('transaction.applyCoupon');
    Route::post('/transaction/{id}/remove-coupon', [TransactionController::class, 'removeCoupon'])->name('transaction.removeCoupon');

    // ROUTE TOP UP DANA
    Route::get('/topup/saldo', [TopUpController::class, 'create'])->name('topup.create');
    Route::post('/topup/process', [TopUpController::class, 'store'])->name('topup.store');
    Route::get('/topup/payment', [TopUpController::class, 'payment'])->name('topup.payment');
    Route::post('/topup/success', [TopUpController::class, 'success'])->name('topup.success');

    // CHAT SYSTEM
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{id}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/start/{userId}', [ChatController::class, 'startChat'])->name('chat.start');
    Route::post('/chat/reply-inbox', [ChatController::class, 'replyFromInbox'])->name('chat.reply.inbox');
    Route::delete('/chat/{id}', [ChatController::class, 'destroy'])->name('chat.destroy');

    // API Endpoint untuk Chat Real-time (AJAX)
    Route::get('/api/chat/{id}/messages', [ChatController::class, 'getMessages'])->name('chat.api.messages');
    Route::post('/api/chat/{id}/send', [ChatController::class, 'store'])->name('chat.api.send');
    Route::post('/api/chat/{id}/read', [ChatController::class, 'markAsRead'])->name('chat.api.read');
    Route::patch('/api/message/{id}/edit', [ChatController::class, 'updateMessage']);
    Route::delete('/api/message/{id}/delete', [ChatController::class, 'deleteMessage']);

    // REPORT USER
    Route::post('/report/user', [ReportController::class, 'storeUserReport'])->name('report.user.store');
});


// ====================================================
// 3. ROUTE KHUSUS ADMIN (Pakai Middleware 'admin')
// ====================================================
Route::middleware(['auth', 'admin'])->group(function () {

    // Report Routes
    Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports/{id}', [AdminReportController::class, 'show'])->name('admin.reports.show');

    // Action Routes
    Route::post('/admin/reports/{id}/chat', [AdminReportController::class, 'chatUser'])->name('admin.reports.chat');
    Route::post('/admin/reports/{id}/refund', [AdminReportController::class, 'refund'])->name('admin.reports.refund');
    Route::get('/admin/reports/{id}/punish', [AdminReportController::class, 'punish'])->name('admin.reports.punish');
    Route::post('/admin/reports/{id}/reject', [AdminReportController::class, 'reject'])->name('admin.reports.reject');
    Route::delete('/admin/reports/{id}', [AdminReportController::class, 'destroy'])->name('admin.reports.destroy');

    // MANAJEMEN TAX & MODERATOR
    Route::get('/admin/tax', [AdminTaxController::class, 'index'])->name('admin.tax.index');

    // GIVEAWAY COUPON
    Route::get('/admin/giveaway', [AdminCouponController::class, 'create'])->name('admin.coupons.giveaway');
    Route::post('/admin/giveaway', [AdminCouponController::class, 'store'])->name('admin.coupons.send');

    // Khusus Admin Utama
    Route::post('/admin/tax/update', [AdminTaxController::class, 'updatePercent'])->name('admin.tax.update');
    Route::post('/admin/tax/withdraw', [AdminTaxController::class, 'withdrawTax'])->name('admin.tax.withdraw');
    Route::post('/admin/users/{id}/toggle-moderator', [AdminUserController::class, 'toggleModerator'])->name('admin.users.moderator');

    // Game Management
    Route::get('/admin/game/create', [AdminGameController::class, 'create'])->name('admin.game.create');
    Route::post('/admin/game/store', [AdminGameController::class, 'store'])->name('admin.game.store');
    Route::get('/admin/game/{game}/edit', [AdminGameController::class, 'edit'])->name('admin.game.edit');
    Route::put('/admin/game/{game}', [AdminGameController::class, 'update'])->name('admin.game.update');
    Route::delete('/admin/game/{game}', [AdminGameController::class, 'destroy'])->name('admin.game.destroy');

    // Shop Management
    Route::get('/admin/shops', [AdminShopController::class, 'index'])->name('admin.shops.index');
    Route::patch('/admin/shop/{id}/toggle', [AdminShopController::class, 'toggleStatus'])->name('admin.shop.toggle');
    Route::patch('/admin/shop/{id}/approve', [AdminShopController::class, 'approve'])->name('admin.shop.approve');
    Route::delete('/admin/shop/{id}/reject', [AdminShopController::class, 'reject'])->name('admin.shop.reject');
    Route::delete('/admin/product/{id}', [AdminShopController::class, 'destroyProduct'])->name('admin.product.destroy');

    // ADMIN KELOLA USER
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    Route::patch('/admin/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.role');

    // Music Management
    Route::get('/admin/music', [MusicController::class, 'index'])->name('admin.music.index');
    Route::post('/admin/music', [MusicController::class, 'store'])->name('admin.music.store');
    Route::delete('/admin/music/{id}', [MusicController::class, 'destroy'])->name('admin.music.destroy');
    Route::patch('/admin/music/{id}/default', [MusicController::class, 'setDefault'])->name('admin.music.default');
    Route::patch('/admin/music/{id}/unset-default', [MusicController::class, 'unsetDefault'])->name('admin.music.unset-default');
});

// Route Autentikasi (Login/Register bawaan Breeze)
require __DIR__.'/auth.php';
