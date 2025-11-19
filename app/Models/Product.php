<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'overview', 'pricing', 'image', 'demo_link', 'is_active'];

    public function features()
    {
        return $this->hasMany(ProductFeature::class);
    }
}
