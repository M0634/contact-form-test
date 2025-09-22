@extends('layouts.app')

@section('title', 'Confirm')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact/contact.css') }}">
@endpush

@section('content')
    <h2 class="page-title">Confirm</h2>
    <table class="confirm-table">
        <tr>
            <th>お名前</th>
            <td>{{ $inputs['last_name'] ?? '' }} {{ $inputs['first_name'] ?? '' }}</td>
        </tr>
        <tr>
            <th>性別</th>
            <td>{{ $inputs['gender_label'] ?? '' }}</td>
        </tr>
        <tr>
            <th>メールアドレス</th>
            <td>{{ $inputs['email'] ?? '' }}</td>
        </tr>
        <tr>
            <th>電話番号</th>
            <td>
                {{ $inputs['phone1'] ?? '' }}-{{ $inputs['phone2'] ?? '' }}-{{ $inputs['phone3'] ?? '' }}
            </td>
        </tr>
        <tr>
            <th>住所</th>
            <td>{{ $inputs['address'] ?? '' }}</td>
        </tr>
        <tr>
            <th>建物名</th>
            <td>{{ $inputs['building'] ?? '' }}</td>
        </tr>
        <tr>
            <th>お問い合わせの種類</th>
            <td>{{ $inputs['category_name'] ?? '' }}</td>
        </tr>
        <tr>
            <th>お問い合わせ内容</th>
            <td>{{ $inputs['inquiry_content'] ?? '' }}</td>
        </tr>
    </table>

    <div class="btn-area">
        {{-- 送信フォーム --}}
        <form action="{{ route('contact.send') }}" method="post">
            @csrf
            @foreach ($inputs as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value ?? '' }}">
            @endforeach
            <button type="submit" class="btn-submit">送信</button>
        </form>

        {{-- 修正フォーム --}}
        <form action="{{ route('contact.index') }}" method="get">
        @foreach ($inputs as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value ?? '' }}">
        @endforeach
        <button type="submit" class="btn-edit">修正</button>
        </form>
    </div>
@endsection
