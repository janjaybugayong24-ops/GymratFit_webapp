<?php

namespace App\Http\helpers\WorkoutPlanHelper;


use App\Models\WorkoutPlan\WorkoutPlan;

class WorkoutPlanHelper
{

    protected $request;

    public function __construct($request)
    {

        $this->request = $request;
    }

    public function workout_plan_data($id = null)
    {

        WorkoutPlan::updateOrCreate(
            ['id'  => $id],

            [
                'userInfo_id' => $this->request['userInfo_id'],

                'workout_day' => $this->request['workout_day'],

                'duration' => $this->request['duration'],

                'plan_name' => $this->request['plan_name'],

                'difficulty' => $this->request['difficulty'],

                'workout_location' => $this->request['workout_location'],

                'tips' => $this->request['tips'],
            ]
        );
    }
}
