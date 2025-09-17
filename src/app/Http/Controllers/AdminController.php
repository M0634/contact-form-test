<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;

class AdminController extends Controller
{
    // 管理画面一覧
    public function index(Request $request)
    {
        $query = Contact::with('category');

        // 名前検索（姓・名・フルネーム）
        if ($request->filled('name')) {
            $name = $request->input('name');
            $query->where(function($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                  ->orWhere('last_name', 'like', "%{$name}%")
                  ->orWhereRaw("CONCAT(last_name, ' ', first_name) LIKE ?", ["%{$name}%"]);
            });
        }

        // メール検索
        if ($request->filled('email')) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        // 性別検索（DBは1/2/3）
        if ($request->filled('gender') && in_array($request->gender, ['1','2','3'])) {
            $query->where('gender', $request->gender);
        }

        // お問い合わせ種類検索
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 日付検索
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // ページネーション
        $contacts = $query->orderBy('created_at', 'desc')->paginate(7)->withQueryString();

        // カテゴリー一覧（検索用セレクトボックス）
        $categories = Category::all();

        return view('admin.dashboard', compact('contacts', 'categories'));
    }

    // CSVエクスポート
    public function export(Request $request)
    {
        $query = Contact::with('category');

        if ($request->filled('name')) {
            $name = $request->input('name');
            $query->where(function($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                  ->orWhere('last_name', 'like', "%{$name}%")
                  ->orWhereRaw("CONCAT(last_name, ' ', first_name) LIKE ?", ["%{$name}%"]);
            });
        }
        if ($request->filled('email')) {
            $query->where('email', 'like', "%{$request->email}%");
        }
        if ($request->filled('gender') && in_array($request->gender, ['1','2','3'])) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $contacts = $query->get();

        $csvData = [];
        $csvData[] = ['ID','カテゴリー','お名前','性別','メールアドレス','電話','住所','建物名','内容','登録日'];

        foreach ($contacts as $c) {
            $genderText = $c->gender == 1 ? '男性' : ($c->gender == 2 ? '女性' : 'その他');
            $csvData[] = [
                $c->id,
                $c->category->content ?? '',
                $c->last_name . ' ' . $c->first_name,
                $genderText,
                $c->email,
                $c->phone,
                $c->address,
                $c->building,
                $c->inquiry_content,
                $c->created_at->format('Y-m-d H:i'),
            ];
        }

        $filename = 'contacts_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function() use ($csvData) {
            $handle = fopen('php://output', 'w');
            foreach ($csvData as $line) {
                fputcsv($handle, $line);
            }
            fclose($handle);
        }, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$filename}"
        ]);
    }

    // 削除
    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();
        return redirect()->route('admin.index')->with('success', '削除しました');
    }
}
