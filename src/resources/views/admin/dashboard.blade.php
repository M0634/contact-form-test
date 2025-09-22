@extends('layouts.app')

@section('title', 'Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/style.css') }}"> {{-- 共通レイアウトのCSS --}}
<link rel="stylesheet" href="{{ asset('css/admin.css') }}"> {{-- 管理画面用のCSS --}}
@endpush

@section('content')

{{-- ログアウトボタン --}}
<form method="POST" action="{{ route('logout') }}" class="logout-form">
    @csrf
    <button type="submit" class="btn-logout">logout</button>
</form>

<h2 class="page-title">Admin</h2>

{{-- 検索フォーム --}}
<form method="GET" action="{{ route('admin.index') }}" class="search-form">
    <input type="text" name="keyword" placeholder="名前やメールアドレスを入力してください" value="{{ request('keyword') }}">
    <select name="gender">
        <option value="">性別</option>
        <option value="男性" {{ request('gender')=='男性' ? 'selected' : '' }}>男性</option>
        <option value="女性" {{ request('gender')=='女性' ? 'selected' : '' }}>女性</option>
        <option value="その他" {{ request('gender')=='その他' ? 'selected' : '' }}>その他</option>
    </select>
    <select name="type">
        <option value="">お問い合わせの種類</option>
        <option value="商品のお届けについて" {{ request('type')=='商品のお届けについて' ? 'selected' : '' }}>商品のお届けについて</option>
        <option value="商品の交換について" {{ request('type')=='商品の交換について' ? 'selected' : '' }}>商品の交換について</option>
        <option value="商品トラブル" {{ request('type')=='商品トラブル' ? 'selected' : '' }}>商品トラブル</option>
        <option value="ショップへのお問い合わせ" {{ request('type')=='ショップへのお問い合わせ' ? 'selected' : '' }}>ショップへのお問い合わせ</option>
        <option value="その他" {{ request('type')=='その他' ? 'selected' : '' }}>その他</option>
    </select>
    <input type="date" name="date" value="{{ request('date') }}">
    <button type="submit" class="btn search-btn">検索</button>
    <a href="{{ route('admin.index') }}" class="btn reset-btn">リセット</a>
</form>

{{-- エクスポート + ページネーション --}}
<div class="export-pagination-wrapper">
    <div class="left">
        <a href="{{ route('admin.export', request()->query()) }}" class="btn export-btn">エクスポート</a>
    </div>
    <div class="right">
        {{ $contacts->onEachSide(1)->links('vendor.pagination.custom') }}
    </div>
</div>


{{-- データ一覧 --}}
<table class="admin-table">
    <thead>
        <tr>
            <th>お名前</th>
            <th>性別</th>
            <th>メールアドレス</th>
            <th>お問い合わせの種類</th>
            <th>詳細</th>
        </tr>
    </thead>
    <tbody>
        @php $genderText = ['1'=>'男性','2'=>'女性','3'=>'その他']; @endphp
        @forelse($contacts as $c)
        <tr data-id="{{ $c->id }}">
            <td>{{ $c->last_name }} {{ $c->first_name }}</td>
            <td>{{ $genderText[$c->gender] ?? '不明' }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->category->content ?? '' }}</td>
            <td>
                <button class="btn-detail"
                    data-id="{{ $c->id }}"
                    data-name="{{ $c->last_name }} {{ $c->first_name }}"
                    data-gender="{{ $genderText[$c->gender] ?? '不明' }}"
                    data-email="{{ $c->email }}"
                    data-tel="{{ $c->phone }}"
                    data-address="{{ $c->address }}"
                    data-building="{{ $c->building ?? '' }}"
                    data-category="{{ $c->category->content ?? '' }}"
                    data-detail="{{ $c->inquiry_content }}"
                >詳細</button>
            </td>
        </tr>
        @empty
        <tr><td colspan="5">データがありません</td></tr>
        @endforelse
    </tbody>
</table>


{{-- モーダル --}}
<div id="detail-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <table>
            <tr><th>お名前</th><td id="modal-name"></td></tr>
            <tr><th>性別</th><td id="modal-gender"></td></tr>
            <tr><th>メールアドレス</th><td id="modal-email"></td></tr>
            <tr><th>電話</th><td id="modal-tel"></td></tr>
            <tr><th>住所</th><td id="modal-address"></td></tr>
            <tr><th>建物名</th><td id="modal-building"></td></tr>
            <tr><th>お問い合わせ種類</th><td id="modal-category"></td></tr>
            <tr><th>内容</th><td id="modal-detail"></td></tr>
        </table>

        <div class="modal-actions">
            <form id="delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete" onclick="return confirm('本当に削除しますか？')">削除</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('detail-modal');
    const modalFields = ['name','gender','email','tel','address','building','category','detail'];
    const deleteForm = document.getElementById('delete-form');

    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            modalFields.forEach(f => {
                document.getElementById('modal-'+f).textContent = this.dataset[f] || '';
            });
            deleteForm.action = '/admin/' + this.dataset.id;
            modal.style.display = 'block';
        });
    });

    modal.querySelector('.close').addEventListener('click', function() {
        modal.style.display = 'none';
    });

    window.addEventListener('click', function(e) {
        if(e.target === modal) modal.style.display = 'none';
    });
});
</script>
@endpush
