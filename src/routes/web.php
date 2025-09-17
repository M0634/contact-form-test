<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| ここにアプリケーションのルートを定義します。
|
*/

//
// トップページ（お問い合わせフォームを表示）
//
Route::get('/', [ContactController::class, 'index'])->name('contact.index');

//
// お問い合わせ関連
//
Route::prefix('contact')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('contact.index');        // 入力画面
    Route::post('/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');  // 確認画面
    Route::post('/send', [ContactController::class, 'send'])->name('contact.send');         // DB保存 & サンクスへ
    Route::get('/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');    // サンクスページ
});

//
// 管理画面
//
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

//
// 認証関連
//

// ログイン
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 登録
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index']);

Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/export', [AdminController::class, 'export'])->name('admin.export');
    Route::delete('/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});
Route::delete('/admin/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

