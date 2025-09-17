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
    <button type="submit" class="btn-logout">ログアウト</button>
</form>

<h2 class="page-title">Admin</h2>

{{-- 検索フォーム --}}
<form method="GET" action="{{ route('admin.index') }}" class="search-area">
    <input type="text" name="name" value="{{ request('name') }}" placeholder="名前">
    <input type="text" name="email" value="{{ request('email') }}" placeholder="メールアドレス">
    <select name="gender">
        <option value="">性別</option>
        <option value="1" {{ request('gender')==='1' ? 'selected' : '' }}>男性</option>
        <option value="2" {{ request('gender')==='2' ? 'selected' : '' }}>女性</option>
        <option value="3" {{ request('gender')==='3' ? 'selected' : '' }}>その他</option>
    </select>
    <select name="category">
        <option value="">お問い合わせ種類</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category')==$cat->id ? 'selected' : '' }}>
                {{ $cat->content }}
            </option>
        @endforeach
    </select>
    <input type="date" name="date" value="{{ request('date') }}">

    <button type="submit" class="btn-search">検索</button>
    <a href="{{ route('admin.index') }}" class="btn-reset">リセット</a>
    <button type="button" class="btn-export">エクスポート</button>
</form>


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

{{-- ページネーション --}}
<div class="pagination-area">
    {{ $contacts->links() }}
</div>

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
