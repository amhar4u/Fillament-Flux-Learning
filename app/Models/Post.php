<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $fillable = ['title', 'content', 'published_at', 'slug'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
