<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FashionablyLate')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @stack('styles')
</head>
<body>
    {{-- ヘッダー --}}
    <header class="auth-header">
        <div class="header-left">
            <h1 class="site-logo">FashionablyLate</h1>
        </div>
        <div class="header-right">
            <a href="{{ route('login') }}" class="btn-login">login</a>
        </div>
    </header>

    {{-- メインコンテンツ --}}
    <main class="content">
        <div class="auth-container">
            <h2 class="page-title">Register</h2>

            {{-- 成功メッセージ --}}
            @if(session('success'))
                <p class="success">{{ session('success') }}</p>
            @endif

            <form class="register-form" method="POST" action="{{ route('register') }}">
                @csrf

                {{-- お名前 --}}
                <label for="name">
                    お名前
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="例: 山田 太郎" required>
                </label>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- メールアドレス --}}
                <label for="email">
                    メールアドレス
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="例: test@example.com" required>
                </label>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- パスワード --}}
                <label for="password">
                    パスワード
                    <input type="password" id="password" name="password" placeholder="例: coachtech106" required>
                </label>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- パスワード確認 --}}
                <label for="password_confirmation">
                    パスワード確認
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="もう一度パスワードを入力" required>
                </label>

                <button type="submit" class="btn-submit">登録</button>
            </form>
        </div>
    </main>
</body>
</html>
