<?php

namespace App\Http\Controllers\meals;

use App\Http\Controllers\Controller;
use App\Http\helpers\MealsHelper\MealSHelper;
use App\Models\mealPlan\MealPlan;
use App\Models\meals\Meals;
use Illuminate\Http\Request;

class MealsController extends Controller
{
    private function meal_helper($request)
    {
        return new MealSHelper($request);
    }

    public function create_meals($meal_plan_id)
    {

        $meal_plan_data = MealPlan::where('id', $meal_plan_id)->first();

        if ($meal_plan_data) {
            return view('admins.meal.create_meals', compact('meal_plan_data'));
        }
    }

    public function store_meals(Request $request)
    {
        $meal_plan_id = $request->input('meal_plan_id');

       $validate =  $request->validate([
            'meal_plan_id' => 'required',
            'meal_name' => 'required',
            'serving' => 'required|numeric',
            'calories' => 'required|numeric',
            'protein' => 'required|numeric',
            'carbs' => 'required|numeric',
            'fats' => 'required|numeric',
        ]);
        $meal_helper = $this->meal_helper($validate);

        if ($meal_plan_id) {
            $meal_helper->meals_data();

            return response()->json([
                'message' => 'Meal Created'
            ]);
        } else {
            return response()->json([
                'message' => 'Meal Failed to create.'
            ]);
        }
    }

    public function view_meals($meal_plan_id)
    {

        $meal_data = Meals::where('meal_plan_id', $meal_plan_id)->get();

        if ($meal_data->isEmpty()) {

        return redirect()->back()->with('status', 'Meal does not exist');
        }else{

          return view('admins.meal.view_meals', compact('meal_data'));

        }
    }

      public function user_view_meals($meal_plan_id)
    {
        $meal_data = Meals::where('meal_plan_id', $meal_plan_id)->get();
        if ($meal_data->isEmpty()) {

        return redirect()->back()->with('status', 'Meal does not exist');
        }else{
          return view('users.view_meals', compact('meal_data'));

        }
    }

    public function edit_meals($meal_plan_id) {
        $meal_plan = MealPlan::where('id', $meal_plan_id)->first();
        $meals = Meals::where('meal_plan_id', $meal_plan_id)->first();

       if ($meal_plan == null) {
        return redirect()->back()->with('status', 'Meal Plan Not found');

      }else if($meals == null) {
       return redirect()->back()->with('status', 'Meals Not found');

      }else{
        return view('admins.meal.update_meals', compact('meal_plan', 'meals'));
    }
    }

      public function update_meals(Request $request)
    {
        $validate =  $request->validate([
            'meal_plan_id' => 'required',
            'meal_name' => 'required',
            'serving' => 'required|numeric',
            'calories' => 'required|numeric',
            'protein' => 'required|numeric',
            'carbs' => 'required|numeric',
            'fats' => 'required|numeric',
        ]);
        $meal_plan_id = $request->input('meal_plan_id');
        $meals  = Meals::where('meal_plan_id', $meal_plan_id)->first();

        $meal_helper = $this->meal_helper($validate);
        $meal_helper->meals_data($meals->id);

            return response()->json([
                'message' => 'Meal Updated'
            ]);
        }
    }
