<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact; // ← ここを追加

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $inputs = $request->all();
        return view('contact.index', compact('inputs', 'categories'));
    }

    public function confirm(ContactRequest $request)
    {
        $inputs = $request->validated();
        return view('contact.confirm', compact('inputs'));
    }

    public function send(Request $request)
    {
        Contact::create([
        'last_name'       => $request->last_name,
        'first_name'      => $request->first_name,
        'gender'          => $request->gender,
        'email'           => $request->email,
        'phone'           => $request->phone1 . '-' . $request->phone2 . '-' . $request->phone3,
        'address'         => $request->address,
        'building'        => $request->building,
        'inquiry_type'    => $request->category_id, // ←ここを category_id に変更
        'inquiry_content' => $request->inquiry_content,
        ]);
        // サンクスページへリダイレクト
        return redirect()->route('contact.thanks');
    }

    public function thanks()
    {
        return view('contact.thanks');
    }
}
