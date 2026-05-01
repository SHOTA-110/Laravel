<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
   use HasFactory; 
   //タイトル列の登録を許可する（ホワイトリスト）
//    protected $fillable = ['title'];
    public function books(): BelongsToMany{
        return $this->belongsToMany(Book::class)->withTimestamps();

    }
}
