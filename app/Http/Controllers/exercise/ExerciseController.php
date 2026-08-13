<?php

namespace App\Http\Controllers\exercise;

use App\Http\Controllers\Controller;
use App\Http\helpers\ExerciseHelper\ExerciseHelper;
use App\Models\exercise\Exercise;
use App\Models\WorkoutPlan\WorkoutPlan;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    private function exerciseHelper($request)
    {
        return new ExerciseHelper($request);
    }

    public function create_exercise($workout_plan_id)
    {
        $workout_data = WorkoutPlan::where('id', $workout_plan_id)->first();

        if ($workout_data) {
            return view('admins.exercise.create_exercise', compact('workout_data'));
        }
    }

    public function store_exercise(Request $request)
    {
        $validate =  $request->validate([
            'workout_plan_id' => 'required',
            'exercise_name' => 'required',
            'target_muscle' => 'required',
            'basic_muscles' => 'required',
            'sets' => 'required|numeric',
            'reps' => 'required|numeric',
            'rest_time' => 'required|numeric',
            'weight' => 'required|numeric'
        ]);


        $exercise_helper = $this->exerciseHelper($validate);

        $exercise_helper->exercises_data();

        return response()->json([
            'message' => 'Exercise Created'
        ]);
    }

    public function view_exercise($workout_plan_id)
    {

        $exercise_data = Exercise::where('workout_plan_id', $workout_plan_id)->get();
        $userInfo = WorkoutPlan::where('id', $workout_plan_id)->first();

        if ($exercise_data->isEmpty()) {
             return redirect()->route('create.exercise', $workout_plan_id)->with('status', 'Exercise does not exist');
        } else {
             return view('admins.exercise.view_exercise', compact('exercise_data', 'userInfo'));
        }
    }

     public function user_view_exercise($workout_plan_id)
    {

        $exercise_data = Exercise::where('workout_plan_id', $workout_plan_id)->get();
        $userInfo = WorkoutPlan::where('id', $workout_plan_id)->first();

        if ($exercise_data->isEmpty()) {
            return redirect()->back()->with('status', 'Exercise does not exist');
        } else {
            return view('users.view_exercise', compact('exercise_data', 'userInfo'));
        }
    }

    public function edit_exercise($workout_plan_id) {
      $workout_plan = WorkoutPlan::where('id', $workout_plan_id)->first();
      $exercise_data = Exercise::where('workout_plan_id', $workout_plan_id)->first();

      if ($workout_plan == null) {
        return redirect()->back()->with('status', 'Workout Plan Not found');

      }else if($exercise_data == null) {
       return redirect()->back()->with('status', 'Exercise Not found');

      }else{
        return view('admins.exercise.update_exercise', compact('workout_plan', 'exercise_data'));

      }
    }

    public function update_exercise(Request $request) {

         $validate =  $request->validate([
            'workout_plan_id' => 'required',
            'exercise_name' => 'required',
            'target_muscle' => 'required',
            'basic_muscles' => 'required',
            'sets' => 'required|numeric',
            'reps' => 'required|numeric',
            'rest_time' => 'required|numeric',
            'weight' => 'required|numeric'
        ]);

         $workout_plan_id = $request->input('workout_plan_id');

         $exercise_data = Exercise::where('workout_plan_id', $workout_plan_id)->first();

         $exercise_helper = $this->exerciseHelper($validate);

        $exercise_helper->exercises_data($exercise_data->id);

        return response()->json([
            'message' => 'Exercise Updated'
        ]);

    }

    
}
