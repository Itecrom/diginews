<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail', 'user_id', 'published'
    ];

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
}

protected $fillable = ['title','content','category_id','thumbnail'];

// Sanitize before saving
public static function boot()
{
    parent::boot();

    static::saving(function ($article) {
        $article->content = clean($article->content); // needs "mewebstudio/purifier" package
    });
}

