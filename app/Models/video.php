<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class video extends Model
{
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
    public function photos()
    {
        return $this->morphMany(Photo::class, 'imageable');
    }
}
