<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * タスク詳細トラン
 *
 * trn_task_detail テーブルと対応します
 * タスクトランとのリレーションを定義します。
 */
class TaskDetail extends Model
{
    /**
     * trn_task_detail テーブルを参照するように設定。
     *
     * @var string
     */
    protected $table = 'trn_task_detail';

    /**
     *
     * @var array<int, string>
     */
    protected $fillable = ['procedure', 'comment'];
    /**
     * このタスク詳細情報が属するタスクを取得
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function task()
    {
        // trn_task_detailとの逆 1:1 リレーションを定義
        return $this->belongsTo(Task::class);
    }
}
