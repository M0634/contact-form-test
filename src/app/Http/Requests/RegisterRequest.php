<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * このリクエストを認可するか
     */
    public function authorize(): bool
    {
        return true; // 全ユーザーが利用可能
    }

    /**
     * バリデーションルール
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'unique:users,email',
                'regex:/^[^@]+@[^@]+\.[^@]+$/'
            ],
            'password' => ['required', 'confirmed', 'min:6'],
        ];
    }

    /**
     * エラーメッセージ
     */
    public function messages(): array
    {
        return [
            'name.required' => 'お名前を入力してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスは「ユーザー名@ドメイン」形式で入力してください',
            'email.unique' => 'そのメールアドレスはすでに登録されています',
            'email.regex' => 'メールアドレスは「ユーザー名@ドメイン」形式で入力してください',
            'password.required' => 'パスワードを入力してください',
            'password.confirmed' => 'パスワード確認が一致しません',
            'password.min' => 'パスワードは6文字以上で入力してください',
        ];
    }
}
