<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Laravel\Fortify\Contracts\LoginResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // ログイン画面のビュー指定
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // 登録画面のビュー指定
        Fortify::registerView(function () {
            return view('auth.register');
        });

        // 認証ロジック（メール & パスワードチェック）
        Fortify::authenticateUsing(function ($request) {
            $user = User::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }
        });

        app()->singleton(LoginResponse::class, function () {
            return new class implements LoginResponse {
        public function toResponse($request)
        {
            return redirect('/admin');
        }
    };
});

    }
}
