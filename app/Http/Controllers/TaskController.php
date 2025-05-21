<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\TaskDetail;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * 一覧表示
     */
    public function index()
    {
        // TODO: ページネーション機能を実装する。1つの画面に表示されるタスクは新しくされたものから順に10個まで
        $tasks = auth()->user()->tasks()->with('category')->orderBy('created_at', 'desc')->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    /**
     * 新規作成フォーム
     */
    public function create()
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    /**
     * 新規保存
     * 保存先テーブルはタスク、タスク詳細
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:mst_category,id',
            'procedure' => 'nullable|string',
            'comment' => 'nullable|string',
        ]);

        // ユーザーIDとタスクを紐づけて保存
        $task = auth()->user()->tasks()->create($data);

        if ($data['procedure'] || $data['comment']) {
            $task->detail()->create([
                'procedure' => $data['procedure'],
                'comment'   => $data['comment'],
            ]);
        }

        return redirect()->route('tasks.index')
                         ->with('success', '記事を作成しました。');
    }

    /**
     * 詳細表示画面
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * 編集フォーム
     */
    public function edit(Task $task)
    {
        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * 更新処理
     * 更新対象テーブルはタスク、タスク詳細
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:mst_category,id',
            'procedure' => 'nullable|string',
            'comment' => 'nullable|string',
        ]);

        $task->update($data);
        if ($data['procedure'] || $data['comment']) {
            $task->detail()->update([
                'procedure' => $data['procedure'],
                'comment'   => $data['comment'],
            ]);
        }
        return redirect()->route('tasks.show', $task)
                         ->with('success', '記事を更新しました。');
    }

    /**
     * 削除処理
     * 削除対象テーブルはタスク、タスク詳細
     */
    public function destroy(Task $task)
    {
        $task->delete();
        $task->detail()->delete();
        return redirect()->route('tasks.index')
                         ->with('success', '記事を削除しました。');
    }
}
