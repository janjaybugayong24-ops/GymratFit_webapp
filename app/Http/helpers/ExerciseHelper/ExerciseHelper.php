<?php

namespace App\Http\helpers\ExerciseHelper;

use App\Models\exercise\Exercise;



class ExerciseHelper
{

    protected $request;

    public function __construct($request)
    {

        $this->request = $request;
    }

    public function exercises_data($id = null)
    {

        Exercise::updateOrCreate(
            ['id'  => $id],

            [
                'workout_plan_id' => $this->request['workout_plan_id'],

                'exercise_name' => $this->request['exercise_name'],

                'target_muscle' => $this->request['target_muscle'],

                'basic_muscles' => $this->request['basic_muscles'],

                'sets' => $this->request['sets'],

                'reps' => $this->request['reps'],

                'rest_time' => $this->request['rest_time'],

                'weight' => $this->request['weight'],
            ]
        );
    }
}
