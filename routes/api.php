<?php

use App\Http\Controllers\admins\AdminsController;
use App\Http\Controllers\users\UserInfoController;
use App\Http\Controllers\Users\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(UsersController::class)->group(function () {
    Route::get('/register/create', 'register_create')->name('show.register');
    Route::post('/register/store', 'register_store');

    Route::get('/registration_verify/{token}/{email}', 'registration_verify')->name('registration_verify');

    Route::get('/login/create', 'login_create')->name('login');
    Route::post('/login/store', 'login_store');

    Route::get('/forgetPassword', 'forgetPassword')->name('user_forget_password');
    Route::post('/forget_Password_submit', 'forget_Password_Submit')->name('user_forget_password_submit');

    Route::get('/reset_password/{token}/{email}', 'user_reset_password')->name('customer_reset_password');
    Route::post('/reset_password/{token}/{email}', 'reset_password_submit')->name('user_reset_password_submit');

    Route::middleware('auth:sanctum')->group(function () {
        //   Route::get('/Homepage', 'Homepage');
        Route::post('/logout', 'logout')->name('logout');
    });
});

Route::controller(UserInfoController::class)->group(function () {
    Route::post('/update/user-information', 'user_update_information');
});


Route::controller(AdminsController::class)->group(function () {
    Route::get('/admin/create/register', 'admin_register')->name('admin.register');
    Route::post('/admin/store/register', 'adminRegister_store')->name('adminStore_register');
    Route::get('/admin/create/login', 'admin_login')->name('admin.login');
    Route::post('admin/store/login', 'adminStore_login')->name('adminStore.login');

      Route::middleware('auth:admins')->group(function () {
        Route::post('/admin/logout', 'admin_logout')->name('logout');
    });
});

