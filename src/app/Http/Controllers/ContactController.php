<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest; // あれば
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;

class ContactController extends Controller
{
    // 入力画面
    public function index(Request $request)
    {
        $categories = Category::all();
        $inputs = $request->all(); // 入力の保持（戻る時用）
        return view('contact.index', compact('inputs', 'categories'));
    }

    // 確認画面
    public function confirm(ContactRequest $request)
    {
        // バリデーション済みのデータを取得
        $inputs = $request->validated(); // または $request->all();

        // --- カテゴリ名を追加 ---
        $categoryId = $inputs['category_id'] ?? null;
        $category = $categoryId ? Category::find($categoryId) : null;
        $inputs['category_name'] = $category ? $category->content : '';

        // --- 性別ラベルを追加 (フォームが "male"/"female"/"other" か 1/2/3 か両方に対応) ---
        $g = $inputs['gender'] ?? null;
        if ($g === 'male' || $g === 'female' || $g === 'other') {
            $inputs['gender_label'] = $g === 'male' ? '男性' : ($g === 'female' ? '女性' : 'その他');
        } else {
            // 数値で入っている場合(1/2/3)
            $inputs['gender_label'] = ($g == 1) ? '男性' : (($g == 2) ? '女性' : (($g == 3) ? 'その他' : ''));
        }

        // 確認画面へ（$inputs が必ずあること）
        return view('contact.confirm', compact('inputs'));
    }

    // 実際の送信（DB 登録）
    public function send(ContactRequest $request)
    {
        // フォームから送られてくる値をそのまま受け取る
        $data = $request->validated();

        // 電話番号を結合（phone1/2/3 がある前提）
        $phone = (isset($data['phone1']) ? $data['phone1'] : '')
               .'-'.(isset($data['phone2']) ? $data['phone2'] : '')
               .'-'.(isset($data['phone3']) ? $data['phone3'] : '');

        // 性別をDB用に数値へ正規化（contacts テーブルが tinyInteger を想定）
        $genderInput = $data['gender'] ?? null;
        if ($genderInput === 'male') $genderForDb = 1;
        elseif ($genderInput === 'female') $genderForDb = 2;
        elseif ($genderInput === 'other') $genderForDb = 3;
        else $genderForDb = intval($genderInput) ?: 0;

        // DB 登録（カラム名は環境に合わせて）
        Contact::create([
            'last_name'       => $data['last_name'] ?? '',
            'first_name'      => $data['first_name'] ?? '',
            'gender'          => $genderForDb,
            'email'           => $data['email'] ?? '',
            'phone'           => $phone,
            'address'         => $data['address'] ?? '',
            'building'        => $data['building'] ?? null,
            'category_id'     => $data['category_id'] ?? null,
            'inquiry_content' => $data['inquiry_content'] ?? '',
        ]);

        return redirect()->route('contact.thanks');
    }

    public function thanks()
    {
        return view('contact.thanks');
    }
}
