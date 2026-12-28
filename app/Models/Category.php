<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'description', 'image', 'sort_order'];

    public function plans()
    {
        return $this->hasMany(Plan::class)->orderBy('sort_order');
    }
}
