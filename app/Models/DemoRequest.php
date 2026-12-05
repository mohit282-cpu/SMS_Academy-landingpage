<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'school_name',
        'province',
        'student_count_range',
        'interested_plan',
        'message',
        'status',
        'ip_address',
    ];
}
