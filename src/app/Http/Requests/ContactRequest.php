<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'last_name'      => 'required|string',
            'first_name'     => 'required|string',
            'gender'         => 'required|in:male,female,other',
            'email'          => 'required|email',
            'phone1'         => 'required|digits_between:2,5',
            'phone2'         => 'required|digits_between:2,5',
            'phone3'         => 'required|digits_between:2,5',
            'address'        => 'required|string',
            'category_id'    => 'required|integer|exists:categories,id', // ←修正
            'inquiry_content'=> 'required|string|max:120',
        ];
    }

    /**
     * Custom error messages
     */
    public function messages(): array
    {
        return [
            'last_name.required'       => '姓を入力してください',
            'first_name.required'      => '名を入力してください',
            'gender.required'          => '性別を選択してください',
            'email.required'           => 'メールアドレスを入力してください',
            'email.email'              => 'メールアドレスはメール形式で入力してください',
            'phone1.required'          => '電話番号を入力してください',
            'phone2.required'          => '電話番号を入力してください',
            'phone3.required'          => '電話番号を入力してください',
            'address.required'         => '住所を入力してください',
            'category_id.required'     => 'お問い合わせの種類を選択してください',
            'category_id.integer'      => 'お問い合わせの種類が正しくありません',
            'category_id.exists'       => '選択されたお問い合わせの種類は存在しません',
            'inquiry_content.required' => 'お問い合わせ内容を入力してください',
            'inquiry_content.max'      => 'お問い合わせ内容は120文字以内で入力してください',
        ];
    }
}
