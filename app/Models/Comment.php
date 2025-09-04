<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- add this

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id', 'user_name', 'user_email', 'content', 'status', 'parent_id'
    ];

    // Relationships
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }
}
