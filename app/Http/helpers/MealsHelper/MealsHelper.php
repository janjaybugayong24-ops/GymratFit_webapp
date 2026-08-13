<?php

namespace App\Http\helpers\MealsHelper;

use App\Models\meals\Meals;

class MealSHelper
{

    protected $request;

    public function __construct($request)
    {

        $this->request = $request;
    }

    public function meals_data($id = null)
    {

        Meals::updateOrCreate(
            ['id'  => $id],

            [
                'meal_plan_id' => $this->request['meal_plan_id'],

                'meal_name' => $this->request['meal_name'],

                'serving' => $this->request['serving'],

                'protein' => $this->request['protein'],

                'calories' => $this->request['calories'],

                'fats' => $this->request['fats'],

                'carbs' => $this->request['carbs'],

                //'meal_photo' => $this->request['meal_photo'],
            ]
        );
    }
}
