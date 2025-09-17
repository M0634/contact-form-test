@extends('layouts.app')

@section('title', 'Admin')

@push('styles')
<style>
/* モーダル簡易スタイル */
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5);}
.modal-content { background:#fff; margin:10% auto; padding:20px; width:80%; max-width:500px; border-radius:5px; position:relative;}
.close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer;}
</style>
@endpush

@section('content')
<h2>管理画面</h2>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>名前</th>
            <th>性別</th>
            <th>メール</th>
            <th>お問い合わせ種類</th>
            <th>詳細</th>
        </tr>
    </thead>
    <tbody>
        @php $genders = ['1'=>'男性','2'=>'女性','3'=>'その他']; @endphp
        @foreach($contacts as $c)
        <tr>
            <td>{{ $c->last_name }} {{ $c->first_name }}</td>
            <td>{{ $genders[(string)$c->gender] ?? '不明' }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->category->content ?? '' }}</td>
            <td>
                <button class="btn-detail"
                    data-name="{{ $c->last_name }} {{ $c->first_name }}"
                    data-gender="{{ $genders[(string)$c->gender] ?? '不明' }}"
                    data-email="{{ $c->email }}"
                    data-phone="{{ $c->phone }}"
                    data-address="{{ $c->address }}"
                    data-building="{{ $c->building }}"
                    data-category="{{ $c->category->content ?? '' }}"
                    data-detail="{{ $c->inquiry_content }}"
                    data-created="{{ $c->created_at->format('Y-m-d H:i') }}"
                >詳細</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $contacts->links() }}

<!-- モーダル -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <table>
            <tr><th>名前</th><td id="modal-name"></td></tr>
            <tr><th>性別</th><td id="modal-gender"></td></tr>
            <tr><th>メール</th><td id="modal-email"></td></tr>
            <tr><th>電話</th><td id="modal-phone"></td></tr>
            <tr><th>住所</th><td id="modal-address"></td></tr>
            <tr><th>建物</th><td id="modal-building"></td></tr>
            <tr><th>種類</th><td id="modal-category"></td></tr>
            <tr><th>内容</th><td id="modal-detail"></td></tr>
            <tr><th>登録日</th><td id="modal-created"></td></tr>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal');
    const modalFields = ['name','gender','email','phone','address','building','category','detail','created'];

    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function() {
            modalFields.forEach(f => {
                document.getElementById('modal-'+f).textContent = this.dataset[f] || '';
            });
            modal.style.display = 'block';
        });
    });

    modal.querySelector('.close').addEventListener('click', () => modal.style.display='none');
    window.addEventListener('click', e => { if(e.target==modal) modal.style.display='none'; });
});
</script>
@endpush
@endsection
