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
}
