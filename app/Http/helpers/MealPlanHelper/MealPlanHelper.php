<?php

namespace App\Http\helpers\MealPlanHelper;

use App\Models\mealPlan\MealPlan;

class MealPlanHelper
{

    protected $request;

    public function __construct($request)
    {

        $this->request = $request;
    }

    public function meal_plan_data($id = null)
    {

        MealPlan::updateOrCreate(
            ['id'  => $id],

            [
                'userInfo_id' => $this->request['userInfo_id'],

                'meal_type' => $this->request['meal_type'],

                'calories' => $this->request['calories'],

                'protein' => $this->request['protein'],

                'fats' => $this->request['fats'],

                'carbs' => $this->request['carbs'],
            ]
        );
    }
}
