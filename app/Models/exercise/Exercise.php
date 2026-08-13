<?php

namespace App\Models\exercise;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $table = 'exercises';
    protected $fillable = [
        'workout_plan_id',
        'exercise_name',
        'target_muscle',
        'basic_muscles',
        'sets',
        'reps',
        'rest_time',
        'weight'
    ];
}
