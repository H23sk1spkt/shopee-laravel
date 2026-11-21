<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/blog/member', [App\Http\Controllers\Api\BlogController::class, 'list_member'])->name('blog.member');
Route::get('/blog/member/detail/{id}', [App\Http\Controllers\Api\BlogController::class, 'list_member_detail'])->name('blog.member.detail');
Route::post('/register', [App\Http\Controllers\Api\MemberController::class, 'register'])->name('register');
Route::post('/login', [App\Http\Controllers\Api\MemberController::class, 'login'])->name('login_post');
Route::post('/email/verify/', [App\Http\Controllers\Api\MemberController::class, 'VerifyEmail'])->name('email.verify');
Route::put('/changePassword/{token}', [App\Http\Controllers\Api\MemberController::class, 'ChangePassword'])->name('password.change');
Route::get('/verify/{token}', [App\Http\Controllers\Api\MemberController::class, 'VerifyToken'])->name('password.verifyToken');
Route::get('/register', [App\Http\Controllers\Api\CountryController::class, 'list_country_register']);
Route::get('/index', [App\Http\Controllers\Api\ProductController::class, 'index_list'])->name('index');
Route::post('/addCart', [
    App\Http\Controllers\Api\ProductController::class,
    'addCart'
])->name('index.addCart');
// MUỐN DÙNG SESSION PHẢI DÙNG MIDDLE WEB
Route::middleware('web')->group(function () {
    Route::get('/index', [
        App\Http\Controllers\Api\ProductController::class,
        'index_list'
    ])->name('index');
});
Route::get('/product/detail/{id}', [App\Http\Controllers\Api\ProductController::class, 'index_detail'])->name('product.detail');

Route::get('/checkout', [App\Http\Controllers\Api\CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/register', [App\Http\Controllers\Api\CheckoutController::class, 'register_checkout'])->name('checkout.register');
Route::get('/search', [App\Http\Controllers\Api\ProductController::class, 'searchProduct'])->name('product.search');
Route::get('/searchAdvance', [App\Http\Controllers\Api\ProductController::class, 'index_searchAdvance'])->name('product.searchAdvance.view');
Route::get('/searchAdvance/search', [App\Http\Controllers\Api\ProductController::class, 'searchAdvance'])->name('product.searchAdvance');
Route::get('/searchPrice', [App\Http\Controllers\Api\ProductController::class, 'searchPrice'])->name('product.searchPrice');
Route::post('/refreshToken', [App\Http\Controllers\Api\MemberController::class, 'refresh_Token'])->name('refresh');
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\Api\MemberController::class, 'logout'])->name('logout');
    Route::post('/blog/member/detail/rate', [App\Http\Controllers\Api\RateController::class, 'add'])->name('blog.member.detail.rate');
    Route::post('/blog/member/detail/cmt', [App\Http\Controllers\Api\CommentController::class, 'add'])->name('blog.member.detail.cmt');
    Route::get('/profile/member', [App\Http\Controllers\Api\ProfileController::class, 'index'])->name('profile.member');
    Route::put('/profile/member', [App\Http\Controllers\Api\ProfileController::class, 'update'])->name('profile.member.update');
    //PRODUCT
    Route::get('/product/add', [App\Http\Controllers\Api\ProductController::class, 'index_add'])->name('product.add.view');
    Route::post('/product/add', [App\Http\Controllers\Api\ProductController::class, 'add'])->name('product.add');
    Route::get('/product', [App\Http\Controllers\Api\ProductController::class, 'index'])->name('product');
    Route::get('/product/member', [App\Http\Controllers\Api\ProductController::class, 'index_member'])->name('product.member');
    Route::get('/product/edit/{id}', [App\Http\Controllers\Api\ProductController::class, 'index_edit'])->name('product.edit.view');
    Route::put('/product/edit/{id}', [App\Http\Controllers\Api\ProductController::class, 'update'])->name('product.edit');
    Route::get('/product/delete/{id}', [App\Http\Controllers\Api\ProductController::class, 'delete'])->name('product.delete');
    Route::post(
        '/checkout/sendMail',
        [App\Http\Controllers\Api\CheckoutController::class, 'SendEmail']
    )->name('checkout.mail');
});
