<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskDetail extends Model
{
    protected $table = 'trn_task_detail';
    protected $fillable = ['procedure', 'comment'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
