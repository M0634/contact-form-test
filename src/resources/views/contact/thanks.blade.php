<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>サンクスページ</title>
<link rel="stylesheet" href="{{ asset('css/contact/thanks.css') }}">
</head>
<body>
<div class="container">
    <p class="heading">お問い合わせありがとうございました</p>

    {{-- HOMEボタン --}}
    <form action="{{ route('contact.index') }}" method="get">
        <button type="submit" class="home-button">HOME</button>
    </form>
</div>
</body>
</html>
