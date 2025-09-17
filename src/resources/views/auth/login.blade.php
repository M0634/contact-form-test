<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Login - FashionablyLate</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    {{-- ヘッダー --}}
    <header class="auth-header">
        <div class="header-left">
            <h1 class="site-logo">FashionablyLate</h1>
        </div>
        <div class="header-right">
            <a href="{{ route('register') }}" class="btn-register">Register</a>
        </div>
    </header>

    {{-- メインコンテンツ --}}
    <main class="content">
        <div class="auth-container">
            <h2 class="page-title">Login</h2>

            {{-- 成功メッセージ --}}
            @if(session('success'))
                <p class="success">{{ session('success') }}</p>
            @endif

            {{-- ログインフォーム --}}
            <form class="login-form" method="POST" action="{{ route('login.post') }}">
                @csrf

                {{-- メールアドレス --}}
                <label for="email">
                    メールアドレス
                    <input type="email" id="email" name="email" placeholder="例: test@example.com" value="{{ old('email') }}">
                </label>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- パスワード --}}
                <label for="password">
                    パスワード
                    <input type="password" id="password" name="password" placeholder="例: password123">
                </label>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- 送信ボタン --}}
                <button type="submit" class="btn-submit">ログイン</button>
            </form>
        </div>
    </main>
</body>
</html>
