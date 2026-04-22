<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class parfum extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'category',
        'price',
        'stock',
        'description',
        'image_source',
        'image_path',
        'image_url',
        'link',
    ];
}
