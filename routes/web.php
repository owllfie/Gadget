<?php

use App\Http\Controllers\MainCont;
use App\Http\Controllers\UserCont;
use App\Http\Controllers\ProductCont;
use App\Http\Controllers\TransactionCont;

//home
Route::get('/home', [MainCont::class, 'home']);

//login and register
Route::get('/login', [MainCont::class, 'home'])->name('login');
Route::post('/login', [MainCont::class, 'loginform']);
Route::get('/logout', [MainCont::class, 'logout'])->name('logout');
Route::get('/register', [MainCont::class, 'register'])->name('register');
Route::post('/register', [MainCont::class, 'registeraction']);
Route::get('/email/verify/{id}/{hash}', [MainCont::class, 'verifyEmail'])->name('verification.verify');

//forgot password
use App\Http\Controllers\ForgotPasswordController;
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset'); 
Route::get('/verify-otp', [ForgotPasswordController::class, 'showOtpForm'])->name('password.verify.otp');
Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('password.verify.otp.post');
Route::get('/reset-password-otp', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.phone'); 
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

//product
Route::get('/produk', [ProductCont::class, 'produk'])->name('produk');
Route::get('/api/produk', [ProductCont::class, 'getProduct'])->name('produk.api');
Route::post('/api/produk', [ProductCont::class, 'insert'])->name('produk.insert.api');
Route::get('/produk-json/{id}', [ProductCont::class, 'update'])->name('api.updateproduct');
Route::post('/produk/update/{id}', [ProductCont::class, 'updatedata']);
Route::delete('/produk/{id}', [ProductCont::class, 'deleteproduct'])->name('api.deleteproduct');
Route::get('/api/deleted-products', [ProductCont::class, 'getDeletedProducts'])->name('api.deletedproducts');
Route::post('/produk/restore/{id}', [ProductCont::class, 'restoreProduct'])->name('api.restoreproduct');
Route::delete('/produk/permanent/{id}', [ProductCont::class, 'permanentDelete'])->name('api.permanentdelete');
Route::get('/api/product-history/{id}', [ProductCont::class, 'getProductHistory'])->name('api.producthistory');
Route::post('/api/product-revert/{id}', [ProductCont::class, 'revertProduct'])->name('api.productrevert');

//checkout
Route::get('/beli/{id}', [TransactionCont::class, 'checkout']);
Route::post('/beli/{id}', [TransactionCont::class, 'checkoutaction']);
Route::get('/struk', [TransactionCont::class, 'struk']);
Route::get('/strukmultiple', [TransactionCont::class, 'strukmultiple']);
Route::post('/upload-bukti/{id}', [TransactionCont::class, 'uploadbukti']);
Route::get('/beli/{id}', [TransactionCont::class, 'cartcheckout']);
Route::post('/beli/{id}', [TransactionCont::class, 'cartcheckoutaction']);
Route::post('/checkout/preview', [TransactionCont::class, 'checkoutPreview']);
Route::post('/checkout/process', [TransactionCont::class, 'processMultipleCheckout']);

//transaction
Route::get('/transaction', [TransactionCont::class, 'transaction']);
Route::get('/pesanan', [TransactionCont::class, 'pesanan']);
Route::post('/pesanan/approve/{id}', [TransactionCont::class, 'approve']);
Route::post('/transaction/complete/{id}', [TransactionCont::class, 'complete']);

//cart
Route::get('/cart', [ProductCont::class, 'cart']);
Route::post('/addcart', [ProductCont::class, 'addcart']);
Route::post('/cartupdate', [ProductCont::class, 'updatecart']);
Route::get('/delete/{id}', [ProductCont::class, 'deletecart']);

//report
Route::get('/laporan', [MainCont::class, 'laporan']);
Route::get('/exportpdf', [MainCont::class, 'exportPDF']);
Route::get('/exportexcel', [MainCont::class, 'exportExcel']);
Route::get('/timelaporan', [MainCont::class, 'timeReport']);
Route::get('/guide', [MainCont::class, 'guide']);

//user
Route::get('/user', [UserCont::class, 'user']);
Route::get('/api/user', [UserCont::class, 'getUser'])->name('api.user');
Route::get('/user/export', [UserCont::class, 'exportUsers'])->name('user.export');
Route::post('/user/import', [UserCont::class, 'importUsers'])->name('user.import');

//product export/import
Route::get('/product/export', [ProductCont::class, 'exportProducts'])->name('product.export');
Route::post('/product/import', [ProductCont::class, 'importProducts'])->name('product.import');
Route::get('/product/compare', [ProductCont::class, 'compare'])->name('product.compare');

//setting
Route::get('/setting/{id}', [MainCont::class, 'settingshow']);
Route::post('/setting/{id}', [MainCont::class, 'setting']);

//rating
Route::post('/api/store-review', [ProductCont::class, 'storeReview']);

//activity log
Route::get('/activitylog', [\App\Http\Controllers\ActivityLogCont::class, 'index']);

//database
Route::get('/database/backup', [\App\Http\Controllers\DatabaseCont::class, 'backup']);
Route::get('/database/import', [\App\Http\Controllers\DatabaseCont::class, 'importView']);
Route::post('/database/import', [\App\Http\Controllers\DatabaseCont::class, 'import']);

//access
Route::get('/manageaccess', [\App\Http\Controllers\AccessCont::class, 'index']);
Route::post('/manageaccess/update', [\App\Http\Controllers\AccessCont::class, 'update']);