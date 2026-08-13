<?php

namespace App\Models\users;

use Illuminate\Database\Eloquent\Model;

class FitnessGoal extends Model
{
    protected $table = 'fitness_goal';
    protected $fillable = [
        'userInfo_id',
        'goal',
        'reason'
    ];
 public function userInfo()
    {
        return $this->belongsTo(UserInfo::class);
    }
    }