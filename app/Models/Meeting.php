<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'user_id',
        'reference_number',
        'duration',
        'personnel',
        'meeting_date',
        'start_time',
        'end_time',
        'timezone',
        'timezone_display',
        'first_name',
        'last_name',
        'email',
        'country_code',
        'phone_number',
        'job_position',
        'agenda',
        'status'
    ];
}