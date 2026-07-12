<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    //代入可能なカラムの設定
    protected $fillable = [
        'post_id',
        'body',
    ];
    //リレーションシップの定義
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
