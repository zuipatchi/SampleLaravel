<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * タスクトラン
 *
 * trn_task テーブルと対応します。
 * カテゴリーマスタとのリレーションおよびタスク詳細とのリレーションを定義します。
 */
class Task extends Model
{
    /**
     * trn_task テーブルを参照するように設定。
     *
     * @var string
     */
    protected $table = 'trn_task';

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'category_id'];
    
    /**
     * このタスクが所属するカテゴリを取得
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        // mst_Categoryとの逆 1:N リレーションを定義
        return $this->belongsTo(Category::class);
    }

    /**
     * このタスクに紐づく詳細情報を取得
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function detail()
    {
        // trn_task_detailとの 1:1 リレーションを定義
        return $this->hasOne(TaskDetail::class);
    }
}
