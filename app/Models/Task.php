<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'trn_task';
    protected $fillable = ['name', 'category_id'];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function detail()
    {
        return $this->hasOne(TaskDetail::class);
    }

    /**
     * このタスクが所属するユーザーを取得
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        //usersとの逆 1:N リレーションを定義
        return $this->belongsTo(User::class);
    }

}
