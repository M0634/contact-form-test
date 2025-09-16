<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// トップページでもお問い合わせフォームを表示
Route::get('/', [ContactController::class, 'index'])->name('contact.index');

// お問い合わせ関連
Route::prefix('contact')->group(function () {
Route::get('/', [ContactController::class, 'index'])->name('contact.index'); // 入力画面
Route::post('/confirm', [ContactController::class, 'confirm'])->name('contact.confirm'); // 確認画面
Route::post('/send', [ContactController::class, 'send'])->name('contact.send'); // DB保存 & サンクスへ
Route::get('/thanks', [ContactController::class, 'thanks'])->name('contact.thanks'); // サンクスページ
});
// 管理画面
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
// 認証
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
