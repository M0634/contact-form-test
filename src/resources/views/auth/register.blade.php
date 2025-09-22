<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Register | FashionablyLate</title>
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
            <a href="{{ route('login') }}" class="btn-login">login</a>
        </div>
    </header>

    {{-- メイン --}}
    <main class="content">
        <h2 class="page-title">Register</h2>
        <div class="auth-container">
            {{-- 成功メッセージ --}}
            @if(session('success'))
                <p class="success">{{ session('success') }}</p>
            @endif

            {{-- 登録フォーム --}}
            <form class="register-form" method="POST" action="{{ route('register') }}">
                @csrf

                {{-- お名前 --}}
                <label for="name">
                    <span class="form-label-text">お名前</span>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="例: 山田 太郎">
                </label>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- メールアドレス --}}
                <label for="email">
                    <span class="form-label-text">メールアドレス</span>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" placeholder="例: test@example.com">
                </label>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- パスワード --}}
                <label for="password">
                    <span class="form-label-text">パスワード</span>
                    <input type="password" id="password" name="password" placeholder="例: coachtech106">
                </label>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror

                {{-- パスワード確認 --}}
                <label for="password_confirmation">
                    <span class="form-label-text">パスワード確認</span>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="もう一度パスワードを入力">
                </label>

                <button type="submit" class="btn-submit">登録</button>
            </form>
        </div>
    </main>
</body>
</html>