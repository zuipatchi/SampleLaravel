<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * タスクの登録または更新で使われるバリデーション機能
 */
class StoreTaskRequest extends FormRequest
{
    /**
     * ユーザーがログイン済みの場合にこのリクエストを実行する権限があります。
     */
    public function authorize(): bool
    {
        // ログイン済みかチェック
        return auth()->check();
    }

    /**
     * バリデーションルールを定義します。
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:70',
            'category_id' => 'required|exists:mst_category,id',
            'procedure' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:255',
        ];
    }
    /**
     * 各バリデーションルールに対応するカスタムエラーメッセージを定義します。
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'タスク名は必須です。',
            'name.max' => 'タスク名は70文字以内で入力してください。',
            'category_id.required' => 'カテゴリを選択してください。',
            'category_id.exists' => '選択されたカテゴリが存在しません。',
            'procedure.max' => '手順は255文字以内で入力してください。',
            'comment.max' => 'コメントは255文字以内で入力してください。',
        ];
    }
}
