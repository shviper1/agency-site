<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = ['title', 'slug', 'client_name', 'technologies', 'image', 'description', 'link'];
}
