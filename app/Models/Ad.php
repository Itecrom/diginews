<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- add this

class Ad extends Model
{
    use HasFactory;

    protected $fillable = ['location', 'image_url', 'link', 'script_code'];
}
