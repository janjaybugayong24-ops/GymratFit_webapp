<?php

namespace App\Http\helpers\FitnessGoalHelper;

use App\Models\users\FitnessGoal;


class FitnessGoalHelper
{

    protected $request;

    public function __construct($request)
    {

        $this->request = $request;
    }

    public function fitness_goal_data($id = null)
    {

        FitnessGoal::updateOrCreate(
            ['id'  => $id],

            [
                'userInfo_id' => $this->request['userInfo_id'],

                'goal' => $this->request['goal'],

                'reason' => $this->request['reason'],
            ]
        );
    }
}
