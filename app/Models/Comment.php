<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Meeting;
use App\Models\Image;

class Comment extends Model
{
    protected $fillable = [
        'comment',
        'score',
        'user_id',
        'meeting_id',
        'status'
    ];

    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    public function images()
    {
        $foreignKey = Schema::hasColumn('images', 'comments_id') ? 'comments_id' : 'comment_id';

        return $this->hasMany(Image::class, $foreignKey);
    }
}
