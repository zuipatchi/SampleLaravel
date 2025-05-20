<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * カテゴリーマスタ
 *
 * mst_categoryテーブルと対応します。
 * 複数のタスクトランを所有するリレーションを定義します。
 */
class Category extends Model
{
    /**
     * mst_category テーブルを参照するように設定。
     *
     * @var string
     */
    protected $table = 'mst_category';

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = ['name'];

    /**
     * このカテゴリに紐づくタスク一覧を取得
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tasks()
    {
        // Taskモデルと1:Nのリレーションを定義
        return $this->hasMany(Task::class);
    }
}
