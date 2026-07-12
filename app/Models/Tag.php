<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    //代入可能なカラムの設定
    protected $fillable = [
        'name',
    ];
    //リレーションシップの定義
    public function posts()
    {
        return $this->belongToMany(Post::class);
    }
}
