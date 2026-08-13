<?php

namespace App\Http\Controllers\meal_plan;

use App\Http\Controllers\Controller;
use App\Http\helpers\MealPlanHelper\MealPlanHelper;
use App\Models\mealPlan\MealPlan;
use App\Models\User;
use App\Models\users\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealPlanController extends Controller
{
    private function meal_plan_helper($request)
    {
        return new MealPlanHelper($request);
    }

    public function create_meal_plan($userInfo_id)
    {
        $userInformation = UserInfo::where('id', $userInfo_id)->first();

        if ($userInformation) {
            return view('admins.meal.create_meal_plan', compact('userInformation'));
        }
    }

    public function store_meal_plan(Request $request)
    {
        $check_userInfo_id = $request->input('userInfo_id');

        $validate =  $request->validate([
            'userInfo_id' => 'required',
            'meal_type' => 'required',
            'calories' => 'required|numeric',
            'protein' => 'required|numeric',
            'carbs' => 'required|numeric',
            'fats' => 'required|numeric',
        ]);
        $meal_planHelper = $this->meal_plan_helper($validate);

        if ($check_userInfo_id) {
            $meal_planHelper->meal_plan_data();

            return response()->json([
                'message' => 'Meal Plan Created'
            ]);
        } else {
            return response()->json([
                'message' => 'Unsuccessful Meal Plan'
            ]);
        }
    }

    public function view_meal_plan($userInfo_id)
    {

        $meal_plan_data = MealPlan::where('userInfo_id', $userInfo_id)->get();

        $user = UserInfo::where('id', $userInfo_id)->first();

        if ($meal_plan_data) {

            return view('admins.meal.view_meal_plan', compact('meal_plan_data', 'user'));
        }else{
            return redirect()->back()->with('status', 'Meal Plan does not exist.');
        }
    }

      public function user_view_meal_plan($userInfo_id)
    {
        $meal_plan_data = MealPlan::where('userInfo_id', $userInfo_id)->get();

        $user = UserInfo::where('id', $userInfo_id)->first();

        if ($meal_plan_data) {

            return view('admins.meal.view_meal_plan', compact('meal_plan_data', 'user'));
        }else{
            return redirect()->back()->with('status', 'Meal Plan does not exist.');
        }
    }

    public function edit_meal_plan($userInfo_id) {
        $user_information = UserInfo::where('user_id', Auth::user()->id)->first();
        $meal_plan = MealPlan::where('userInfo_id', $userInfo_id)->first();

       if ($user_information == null) {
        return redirect()->back()->with('status', 'User Information Not found');

      }else if($meal_plan == null) {
       return redirect()->back()->with('status', 'Meal Plan Not found');

      }else{
        return view('admins.exercise.update_mealPlan', compact('user_information', 'meal_plan'));
    }

 }
  public function update_meal_plan(Request $request) {

     $validate =  $request->validate([
            'userInfo_id' => 'required',
            'meal_type' => 'required',
            'calories' => 'required|numeric',
            'protein' => 'required|numeric',
            'carbs' => 'required|numeric',
            'fats' => 'required|numeric',
        ]);

          $userInfo_id = $request->input('userInfo_id');

          $meal_plan = MealPlan::where('userInfo_id', $userInfo_id)->first();

          $meal_planHelper = $this->meal_plan_helper($validate);

          $meal_planHelper->meal_plan_data($meal_plan->id);

          return response()->json([
            'message' => 'Meal Plan Updated'
          ]);

  }
}
