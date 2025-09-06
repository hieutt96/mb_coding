<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends BaseModel
{
    use HasFactory;

    public const PRI = 1;

    public const GROUP = 2;

    public const PUB = 3;

    public function comments(){
        return $this->hasMany("App\Models\Comment", 'post_id', 'id');
    }

    public function tags(){
        return $this->hasMany("App\Models\PostTag", 'post_id', 'id');
    }
}
