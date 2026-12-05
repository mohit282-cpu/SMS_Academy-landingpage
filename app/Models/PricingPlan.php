<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'tagline',
        'monthly_npr',
        'annual_npr',
        'student_limit',
        'billing_note',
        'features',
        'is_popular',
        'cta_label',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'is_popular' => 'boolean',
    ];
}
