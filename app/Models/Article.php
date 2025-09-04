<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail', 'user_id', 'published'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->where('status', 'approved');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Sanitize before saving
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($article) {
            $article->content = clean($article->content); // requires "mewebstudio/purifier" package
        });
    }
}
