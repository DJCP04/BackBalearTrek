<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use App\Models\Comment;

class Image extends Model
{
    use HasFactory;
    
    public function comment()
    {
        $foreignKey = Schema::hasColumn('images', 'comments_id') ? 'comments_id' : 'comment_id';

        return $this->belongsTo(Comment::class, $foreignKey);
    }
}
