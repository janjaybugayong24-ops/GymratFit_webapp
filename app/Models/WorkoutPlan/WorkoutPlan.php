<?php

namespace App\Models\WorkoutPlan;

use App\Models\users\UserInfo;
use Illuminate\Database\Eloquent\Model;

class WorkoutPlan extends Model
{
    protected $table = 'workout_plan';

    protected $fillable = [
        'userInfo_id',
        'workout_day',
        'duration',
        'plan_name',
        'difficulty',
        'workout_location',
        'tips',
    ];

    public function user_information()
    {
        return $this->hasOne(UserInfo::class);
    }
}
