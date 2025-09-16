@extends('layouts.app')

@section('title', 'Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
    <h2 class="page-title">Admin</h2>

    <div class="search-area">
        <input type="text" placeholder="名前やメールアドレスを入力してください">
        <select><option>性別</option></select>
        <select><option>お問い合わせの種類</option></select>
        <input type="date">
        <button class="btn-search">検索</button>
        <button class="btn-reset">リセット</button>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>お名前</th>
                <th>性別</th>
                <th>メールアドレス</th>
                <th>お問い合わせの種類</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>山田 太郎</td>
                <td>男性</td>
                <td>test@example.com</td>
                <td>商品の交換について</td>
                <td><button class="btn-detail">詳細</button></td>
            </tr>
        </tbody>
    </table>
@endsection
