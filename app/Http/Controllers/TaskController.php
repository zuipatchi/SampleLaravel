<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * 一覧表示
     */
    public function index()
    {
        $tasks = Task::latest()->paginate(10);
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
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        Task::create($data);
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
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $task->update($data);
        return redirect()->route('tasks.show', $task)
                         ->with('success', '記事を更新しました。');
    }

    /**
     * 削除処理
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')
                         ->with('success', '記事を削除しました。');
    }
}
