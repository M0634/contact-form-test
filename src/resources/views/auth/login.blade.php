<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Login - FashionablyLate</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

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
                <label for="email" class="form-label">
                    <span class="form-label-text">メールアドレス</span>
                    <input type="text" id="email" name="email" placeholder="例: test@example.com" value="{{ old('email') }}">
                </label>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- パスワード --}}
                <label for="password" class="form-label">
                    <span class="form-label-text">パスワード</span>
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
