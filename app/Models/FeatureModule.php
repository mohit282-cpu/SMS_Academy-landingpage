<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureModule extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'title',
        'subtitle',
        'description',
        'highlights',
        'icon',
        'badge',
        'sort_order',
        'is_featured',
    ];

    protected $casts = [
        'highlights' => 'array',
        'is_featured' => 'boolean',
    ];
}
