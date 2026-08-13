<?php

namespace App\Models\meals;

use Illuminate\Database\Eloquent\Model;

class Meals extends Model
{
    protected $table = 'meals';

    protected $fillable = [
        'meal_plan_id',
        'meal_name',
        'serving',
        'calories',
        'protein',
        'fats',
        'carbs',
        //  'meal_photo'
    ];
}
