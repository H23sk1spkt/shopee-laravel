<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('auth/login');
})->name('login');
Route::post('/login',[App\Http\Controllers\Auth\LoginController::class,'login']);
Route::middleware('auth')->group(function() {
Route::get('/profile',[App\Http\Controllers\Admin\ProfileController::class,'index'])->name('profile');
Route::put('/profile',[App\Http\Controllers\Admin\ProfileController::class,'update'])->name('profile.update');
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
Route::get('/country',[App\Http\Controllers\Admin\CountryController::class,'list'])->name('country');
Route::get('/country/add', function () {
    return view('user/countryAdd');
})->name('country.add.view');
Route::post('/country',[App\Http\Controllers\Admin\CountryController::class,'add'])->name('country.add');
Route::get('/country/{id}',[App\Http\Controllers\Admin\CountryController::class,'remove'])->name('country.delete');
Route::get('/blog',[App\Http\Controllers\Admin\BlogController::class,'list'])->name('blog');
Route::get('/blog/add', function () {
    return view('user/blogAdd');
})->name('blog.add.view');
Route::get('/blog/edit/{id}', [App\Http\Controllers\Admin\BlogController::class,'list_update'])
    ->name('blog.edit.view');
Route::post('/blog/add',[App\Http\Controllers\Admin\BlogController::class,'add'])->name('blog.add');
Route::put('/blog/edit/{id}',[App\Http\Controllers\Admin\BlogController::class,'update'])->name('blog.edit');
Route::get('/blog/delete/{id}',[App\Http\Controllers\Admin\BlogController::class,'remove'])->name('blog.delete');
}
);
Route::get('/add',[App\Http\Controllers\Admin\UserController::class,'create']);
?>