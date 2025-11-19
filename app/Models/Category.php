<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BlogPost; // Assuming BlogPost is in the same namespace or needs explicit import

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    public function posts()
    {
        return $this->hasMany(BlogPost::class);
    }
    //
}
