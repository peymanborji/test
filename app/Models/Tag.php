<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public function Posts()
    {
        return $this->morphedByMany(Post::class, 'taggable');
        // می‌تونی برای Video هم اضافه کنی
    }
    public function Videos()
{
    return $this->morphedByMany(Video::class, 'taggable');
    // می‌تونی برای Video هم اضافه کنی
}

}
