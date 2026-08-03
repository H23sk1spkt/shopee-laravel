<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::get('/index', function () {
    return view('frontend/index');
})->name('index');
Route::post('/login', [App\Http\Controllers\UserController::class, 'login'])->name('login_post');
Route::get('/logout', [App\Http\Controllers\UserController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\Admin\CountryController::class, 'list_country_register']);
Route::post('/register', [App\Http\Controllers\Frontend\RegisterController::class, 'register'])->name('register');
Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
Route::get('/dashboard', function () {
    return view('admin/user/dashboard');
})->name('dashboard');
Route::get('/country', [App\Http\Controllers\Admin\CountryController::class, 'list'])->name('country');
Route::get('/country/add', function () {
    return view('admin/country/countryAdd');
})->name('country.add.view');
Route::post('/country', [App\Http\Controllers\Admin\CountryController::class, 'add'])->name('country.add');
Route::get('/country/{id}', [App\Http\Controllers\Admin\CountryController::class, 'remove'])->name('country.delete');
Route::get('/blog', [App\Http\Controllers\Admin\BlogController::class, 'list'])->name('blog');
Route::get('/blog/add', function () {
    return view('admin/blog/blogAdd');
})->name('blog.add.view');
Route::get('/blog/edit/{id}', [App\Http\Controllers\Admin\BlogController::class, 'list_update'])
    ->name('blog.edit.view');
Route::post('/blog/add', [App\Http\Controllers\Admin\BlogController::class, 'add'])->name('blog.add');
Route::put('/blog/edit/{id}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('blog.edit');
Route::get('/blog/delete/{id}', [App\Http\Controllers\Admin\BlogController::class, 'remove'])->name('blog.delete');
Route::get('/blog/member', [App\Http\Controllers\Frontend\BlogController::class, 'list_member'])->name('blog_member');
Route::get('/blog/member/detail/{id}', [App\Http\Controllers\Frontend\BlogController::class, 'list_member_detail'])->name('blog.member.detail');
Route::post('/blog/member/detail/rate', [App\Http\Controllers\Frontend\RateController::class, 'add'])->name('blog.member.detail.rate');
Route::post('/blog/member/detail/cmt', [App\Http\Controllers\Frontend\CommentController::class, 'add'])->name('blog.member.detail.cmt');
Route::get('/profile/member', [App\Http\Controllers\Frontend\ProfileController::class, 'index'])->name('profile.member');
Route::put('/profile/member', [App\Http\Controllers\Frontend\ProfileController::class, 'update'])->name('profile.member.update');
