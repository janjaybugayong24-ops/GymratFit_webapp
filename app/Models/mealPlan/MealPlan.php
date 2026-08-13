<?php

namespace App\Models\mealPlan;

use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    protected $table = 'meal_plan';

    protected $fillable = [
        'userInfo_id',
        'meal_type',
        'calories',
        'protein',
        'fats',
        'carbs',
    ];
}
