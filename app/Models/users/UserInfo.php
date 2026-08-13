<?php

namespace App\Models\users;

use App\Models\User;
use App\Models\WorkoutPlan\WorkoutPlan;
use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    protected $table = 'user_info';

    protected $fillable = [
        'user_id',
        'firstname',
        'lastname',
        'profile_photo',
        'physique_photo',
        'age',
        'gender',
        'phone_number',
        'body_type',
        'height',
        'weight',
        'body_fat',
        'body_type',
        'experience_type',
        'activity_type',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workout_plan()
    {
        return $this->hasMany(WorkoutPlan::class, 'userInfo_id', 'id');
    }

    public function fitness_goal() {
        return $this->hasOne(FitnessGoal::class, 'userInfo_id', 'id');
    }
}
