@extends('layouts.app')

@section('title', 'Contact')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact/index.css') }}">
@endpush

@section('content')
<div class="contact-form-container">
    <h2 class="form-title">Contact</h2>
    <form action="{{ route('contact.confirm') }}" method="post" class="contact-form">
        @csrf

        {{-- お名前 --}}
        <div class="form-group">
            <label for="name">お名前 <span class="required-mark">※</span></label>
            <div class="name-fields">
                <input type="text" id="last-name" name="last_name" 
                       value="{{ old('last_name', $inputs['last_name'] ?? '') }}" 
                       placeholder="例：山田" class="form-control">
                <input type="text" id="first-name" name="first_name" 
                       value="{{ old('first_name', $inputs['first_name'] ?? '') }}" 
                       placeholder="例：太郎" class="form-control">
            </div>
            @error('last_name')<p class="error">{{ $message }}</p>@enderror
            @error('first_name')<p class="error">{{ $message }}</p>@enderror
        </div>

        {{-- 性別 --}}
        <div class="form-group">
            <label>性別 <span class="required-mark">※</span></label>
            <div class="gender-options">
                <label>
                    <input type="radio" name="gender" value="male" 
                           {{ old('gender', $inputs['gender'] ?? '') === 'male' ? 'checked' : '' }}> 男性
                </label>
                <label>
                    <input type="radio" name="gender" value="female" 
                           {{ old('gender', $inputs['gender'] ?? '') === 'female' ? 'checked' : '' }}> 女性
                </label>
                <label>
                    <input type="radio" name="gender" value="other" 
                           {{ old('gender', $inputs['gender'] ?? '') === 'other' ? 'checked' : '' }}> その他
                </label>
            </div>
            @error('gender')<p class="error">{{ $message }}</p>@enderror
        </div>

        {{-- メールアドレス --}}
        <div class="form-group">
            <label for="email">メールアドレス <span class="required-mark">※</span></label>
            <input type="email" id="email" name="email" 
                   value="{{ old('email', $inputs['email'] ?? '') }}" 
                   placeholder="例：test@example.com" class="form-control">
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>

        {{-- 電話番号 --}}
        <div class="form-group">
            <label for="phone">電話番号 <span class="required-mark">※</span></label>
            <div class="phone-fields">
                <input type="tel" name="phone1" class="form-control phone-part" 
                       value="{{ old('phone1', $inputs['phone1'] ?? '') }}"> -
                <input type="tel" name="phone2" class="form-control phone-part" 
                       value="{{ old('phone2', $inputs['phone2'] ?? '') }}"> -
                <input type="tel" name="phone3" class="form-control phone-part" 
                       value="{{ old('phone3', $inputs['phone3'] ?? '') }}">
            </div>
            @error('phone1')<p class="error">{{ $message }}</p>@enderror
        </div>

        {{-- 住所 --}}
        <div class="form-group">
            <label for="address">住所 <span class="required-mark">※</span></label>
            <input type="text" id="address" name="address" 
                   value="{{ old('address', $inputs['address'] ?? '') }}" 
                   placeholder="例：東京都渋谷区千駄ヶ谷1-2-3" class="form-control">
            @error('address')<p class="error">{{ $message }}</p>@enderror
        </div>

        {{-- 建物名 --}}
        <div class="form-group">
            <label for="building">建物名</label>
            <input type="text" id="building" name="building" 
                   value="{{ old('building', $inputs['building'] ?? '') }}" 
                   placeholder="例：千駄ヶ谷マンション101" class="form-control">
            @error('building')<p class="error">{{ $message }}</p>@enderror
        </div>

        {{-- お問い合わせの種類 --}}
        <div class="form-group">
            <label for="inquiry-type">お問い合わせの種類 <span class="required-mark">※</span></label>
            <select id="inquiry-type" name="category_id" class="form-control">
                <option value="">選択してください</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                {{ old('category_id', $inputs['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->content }}
                </option>
                @endforeach
            </select>
            @error('category_id')<p class="error">{{ $message }}</p>@enderror
        </div>


        {{-- お問い合わせ内容 --}}
        <div class="form-group">
            <label for="inquiry-content">お問い合わせ内容 <span class="required-mark">※</span></label>
            <textarea id="inquiry-content" name="inquiry_content" rows="6" 
                      placeholder="お問い合わせ内容をご記載ください" class="form-control">{{ old('inquiry_content', $inputs['inquiry_content'] ?? '') }}</textarea>
            @error('inquiry_content')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="submit-button">確認画面</button>
        </div>
    </form>
</div>
@endsection
