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

        // キーワード検索（名前・メール部分一致）
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhereRaw("CONCAT(last_name, ' ', first_name) LIKE ?", ["%{$keyword}%"]);
            });
        }

        // 性別検索（DBは1/2/3、全てなら検索なし）
        if ($request->filled('gender') && $request->gender !== '全て') {
            $genderMap = ['男性' => 1, '女性' => 2, 'その他' => 3];
            $gender = $genderMap[$request->gender] ?? null;
            if ($gender) {
                $query->where('gender', $gender);
            }
        }

        // お問い合わせ種類検索
        if ($request->filled('type')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('content', $request->type);
            });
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

        // キーワード検索
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhereRaw("CONCAT(last_name, ' ', first_name) LIKE ?", ["%{$keyword}%"]);
            });
        }

        // 性別検索
        if ($request->filled('gender') && $request->gender !== '全て') {
            $genderMap = ['男性' => 1, '女性' => 2, 'その他' => 3];
            $gender = $genderMap[$request->gender] ?? null;
            if ($gender) {
                $query->where('gender', $gender);
            }
        }

        // お問い合わせ種類
        if ($request->filled('type')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('content', $request->type);
            });
        }

        // 日付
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
