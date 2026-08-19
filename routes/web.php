<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::middleware('guest')->group(function(){
    Route::post('/login', [App\Http\Controllers\UserController::class, 'login'])->name('login_post');
    Route::post('/register', [App\Http\Controllers\Frontend\RegisterController::class, 'register'])->name('register');
});
Route::get('/request', [App\Http\Controllers\UserController::class, 'forgot'])->name('password.request');
Route::post('/email/verify/', [App\Http\Controllers\UserController::class, 'VerifyEmail'])->name('email.verify');
Route::get('/changePassword/{token}', [App\Http\Controllers\UserController::class, 'showChangePassword'])
    ->name('password.change.view');
Route::put('/changePassword/{token}', [App\Http\Controllers\UserController::class, 'ChangePassword'])->name('password.change');
Route::get('/logout', [App\Http\Controllers\UserController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\Admin\CountryController::class, 'list_country_register']);
Route::get('/blog/member', [App\Http\Controllers\Frontend\BlogController::class, 'list_member'])->name('blog_member');
Route::get('/blog/member/detail/{id}', [App\Http\Controllers\Frontend\BlogController::class, 'list_member_detail'])->name('blog.member.detail');
Route::get('/index', [App\Http\Controllers\Frontend\ProductController::class, 'index_list'])->name('index');
Route::post('/index', [App\Http\Controllers\Frontend\ProductController::class, 'addCart'])->name('index.addCart');
Route::get('/cart', [App\Http\Controllers\Frontend\ProductController::class, 'cart'])->name('cart');
Route::post('/cart', [App\Http\Controllers\Frontend\ProductController::class, 'calCart'])->name('cart.cal');
Route::get('/checkout', [App\Http\Controllers\Frontend\CheckoutController::class, 'index'])->name('checkout');
Route::get('/test', [App\Http\Controllers\MailController::class, 'index']);
Route::post('/checkout/register', [App\Http\Controllers\Frontend\CheckoutController::class, 'register_checkout'])->name('checkout.register');
Route::get('/search', [App\Http\Controllers\Frontend\ProductController::class, 'searchProduct'])->name('product.search');
Route::get('/searchAdvance', [App\Http\Controllers\Frontend\ProductController::class, 'index_searchAdvance'])->name('product.searchAdvance.view');
Route::get('/searchAdvance/search', [App\Http\Controllers\Frontend\ProductController::class, 'searchAdvance'])->name('product.searchAdvance');
Route::get('/searchPrice', [App\Http\Controllers\Frontend\ProductController::class, 'searchPrice'])->name('product.searchPrice');
Route::middleware(['auth', 'level:1'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/dashboard', function () {
        return view('admin/user/dashboard');
    })->name('dashboard');
    Route::get('/country', [App\Http\Controllers\Admin\CountryController::class, 'list'])->name('country');
    Route::get('/country/add', function () {
        return view('admin/country/countryAdd');
    })->name('country.add.view');
    Route::post('/country/add', [App\Http\Controllers\Admin\CountryController::class, 'add'])->name('country.add');
    Route::get('/country/{id}', [App\Http\Controllers\Admin\CountryController::class, 'remove'])->name('country.delete');
    //Category
    Route::get('/category', [App\Http\Controllers\Admin\CategoryController::class, 'list'])->name('category');
    Route::get('/category/add', function () {
        return view('admin/category/categoryAdd');
    })->name('category.add.view');
    Route::post('/category/add', [App\Http\Controllers\Admin\CategoryController::class, 'add'])->name('category.add');
    Route::get('/category/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'remove'])->name('category.delete');
    //Brand
    Route::get('/brand', [App\Http\Controllers\Admin\BrandController::class, 'list'])->name('brand');
    Route::get('/brand/add', function () {
        return view('admin/brand/brandAdd');
    })->name('brand.add.view');
    Route::post('/brand/add', [App\Http\Controllers\Admin\BrandController::class, 'add'])->name('brand.add');
    Route::get('/brand/{id}', [App\Http\Controllers\Admin\BrandController::class, 'remove'])->name('brand.delete');
    Route::get('/blog', [App\Http\Controllers\Admin\BlogController::class, 'list'])->name('blog');
    Route::get('/blog/add', function () {
        return view('admin/blog/blogAdd');
    })->name('blog.add.view');
    Route::get('/blog/edit/{id}', [App\Http\Controllers\Admin\BlogController::class, 'list_update'])
        ->name('blog.edit.view');
    Route::post('/blog/add', [App\Http\Controllers\Admin\BlogController::class, 'add'])->name('blog.add');
    Route::put('/blog/edit/{id}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('blog.edit');
    Route::get('/blog/delete/{id}', [App\Http\Controllers\Admin\BlogController::class, 'remove'])->name('blog.delete');
    Route::get('/admin/user', [App\Http\Controllers\Admin\UserController::class, 'list'])->name('user');
    Route::get('/admin/user/edit/{id}', [App\Http\Controllers\Admin\UserController::class, 'index_update'])->name('admin.user.edit.view');
    Route::get('/admin/user/delete/{id}', [App\Http\Controllers\Admin\UserController::class, 'remove'])->name('admin.user.delete');
    Route::put('/admin/user/edit/{id}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.user.edit');
    Route::get('/admin/product', [App\Http\Controllers\Admin\ProductController::class, 'list'])->name('admin.product');
    Route::get('/admin/product/edit/{id}', [App\Http\Controllers\Admin\ProductController::class, 'index_update'])->name('admin.product.edit.view');
    Route::put('/admin/product/edit/{id}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('admin.product.edit');
    Route::get('/admin/history', [App\Http\Controllers\Admin\HistoryController::class, 'list'])->name('admin.history');
});
Route::middleware(['auth', 'level:0'])->group(function () {
    Route::post('/blog/member/detail/rate', [App\Http\Controllers\Frontend\RateController::class, 'add'])->name('blog.member.detail.rate');
    Route::post('/blog/member/detail/cmt', [App\Http\Controllers\Frontend\CommentController::class, 'add'])->name('blog.member.detail.cmt');
    Route::get('/profile/member', [App\Http\Controllers\Frontend\ProfileController::class, 'index'])->name('profile.member');
    Route::put('/profile/member', [App\Http\Controllers\Frontend\ProfileController::class, 'update'])->name('profile.member.update');
    Route::get('/product/add', function () {
        return view('frontend/product/add-product');
    })->name('product.add');
    //PRODUCT
    Route::get('/product/add', [App\Http\Controllers\Frontend\ProductController::class, 'index_add'])->name('product.add.view');
    Route::post('/product/add', [App\Http\Controllers\Frontend\ProductController::class, 'add'])->name('product.add');
    Route::get('/product', [App\Http\Controllers\Frontend\ProductController::class, 'index'])->name('product');
    Route::get('/product/edit/{id}', [App\Http\Controllers\Frontend\ProductController::class, 'index_edit'])->name('product.edit.view');
    Route::put('/product/edit/{id}', [App\Http\Controllers\Frontend\ProductController::class, 'update'])->name('product.edit');
    Route::get('/product/delete/{id}', [App\Http\Controllers\Frontend\ProductController::class, 'delete'])->name('product.delete');
    Route::get('/product/detail/{id}', [App\Http\Controllers\Frontend\ProductController::class, 'index_detail'])->name('product.detail');
    //CHECKOUT
    Route::post('/checkout/sendMail', [App\Http\Controllers\Frontend\CheckoutController::class, 'SendEmail'])->name('checkout.mail');

});
