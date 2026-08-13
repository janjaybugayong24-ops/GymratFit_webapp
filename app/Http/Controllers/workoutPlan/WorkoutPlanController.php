<?php

namespace App\Http\Controllers\workoutPlan;

use App\Http\Controllers\Controller;
use App\Http\helpers\WorkoutPlanHelper\WorkoutPlanHelper;
use App\Models\users\UserInfo;
use App\Models\WorkoutPlan\WorkoutPlan;
use Illuminate\Http\Request;

class WorkoutPlanController extends Controller
{
    private function workout_plan_helper($request)
    {
        return new WorkoutPlanHelper($request);
    }

    public function create_workout_plan($userInfo_id)
    {
        $users = UserInfo::where('id', $userInfo_id)->first();

        if ($users) {
            return view('admins.workoutPlan.create_workout_plan', compact('users'));
        } else {
            redirect()->back()->with('Something went wrong, try again.');
        }
    }


    public function store_workout_plan(Request $request)
    {
        $validate = $request->validate([
            'userInfo_id' => 'required',
            'workout_day' => 'required',
            'duration' => 'required|numeric',
            'plan_name' => 'required',
            'difficulty' => 'required',
            'workout_location' => 'required',
            'tips' => 'nullable'
        ]);
        $workoutPlan_helper = $this->workout_plan_helper($validate);
        $workoutPlan_helper->workout_plan_data();

        return response()->json([
            'message' => 'Workout Plan Created'
        ]);
    }

    public function edit_workoutPlan($userInfo_id) {
        $workout_plan = WorkoutPlan::where('userInfo_id', $userInfo_id)->first();

        if (!$workout_plan) {
              return redirect()->back()->with('status', 'Workout Plan does not exist.');
        }else{
            return view('admins.workoutPlan.update_workoutPlan', compact('workout_plan'));
        }
    }

     public function update_workout_plan(Request $request)
    {
        $validate = $request->validate([
            'userInfo_id' => 'required',
            'workout_day' => 'required',
            'duration' => 'required|numeric',
            'plan_name' => 'required',
            'difficulty' => 'required',
            'workout_location' => 'required',
            'tips' => 'nullable'
        ]);
        $userInfo_id = $request->input('userInfo_id');

        $workout_plan = WorkoutPlan::where('userInfo_id', $userInfo_id)->first();
        $workoutPlan_helper = $this->workout_plan_helper($validate);
        $workoutPlan_helper->workout_plan_data($workout_plan->id);

        return response()->json([
            'message' => 'Workout Plan Updated'
        ]);
    }


    public function view_workout_plan($userInfo_id)
    {
        $user_workout_plan = WorkoutPlan::where('userInfo_id', $userInfo_id)->get();

        if ($user_workout_plan) {
            return view('admins.workoutPlan.view_workout_plan', compact('user_workout_plan'));
        }
    }

      public function user_workout_plan($userInfo_id)
    {
        $user_workout_plan = WorkoutPlan::where('userInfo_id', $userInfo_id)->get();

        if ($user_workout_plan) {
            return view('users.view_workout_plan', compact('user_workout_plan'));
        }else{
            return redirect()->back()->with('status', 'Workout plan does not exist');
        }
    }
}
