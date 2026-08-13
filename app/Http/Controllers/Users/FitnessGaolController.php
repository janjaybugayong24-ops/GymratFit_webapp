<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Http\helpers\FitnessGoalHelper\FitnessGoalHelper;
use App\Models\users\FitnessGoal;
use App\Models\users\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FitnessGaolController extends Controller
{

    private function fitnessGoal_helper($request)
    {
        return new FitnessGoalHelper($request);
    }

    public function message_goal()
    {
        $user = UserInfo::where('user_id', Auth::user()->id)->first();
        return view('users.user_goal', compact('user'));
    }

    public function create_goal()
    {
        $user = UserInfo::where('user_id', Auth::user()->id)->first();

        return view('users.create_goal', compact('user'));
    }

    public function store_goal(Request $request)
    {

        $validate = $request->validate([
            'userInfo_id' => 'required',
            'goal' => 'required',
            'reason' => 'required'
        ]);

        $fitness_goal = $this->fitnessGoal_helper($validate);

        $fitness_goal->fitness_goal_data();

        return response()->json([
            'message' => 'Fitness Goal submitted..'
        ]);
    }

    public function edit_goal($userInfo_id) {

       $fitness_goal = FitnessGoal::where('userInfo_id', $userInfo_id)->first();

       if (!$fitness_goal) {
        return redirect()->back()->with('status', 'Fitness goal does not exists');   
       }else{
         return view('users.update_fitness_goal',compact('fitness_goal'));
       }

    }

    public function update_goal(Request $request) {

       $validate = $request->validate([
        'userInfo_id' => 'required',
        'goal' => 'required',
        'reason' => 'required'
       ]);

       $userInfo_id = $request->input('userInfo_id');

       $goal_data = FitnessGoal::where('userInfo_id', $userInfo_id)->first();

       if(!$goal_data) {

        return redirect()->back()->with('status', 'Goal data does not exist.');

       }else{

        $fitness_goal = $this->fitnessGoal_helper($validate);
        
        $fitness_goal->fitness_goal_data($goal_data->id);
      
       }
    }
}
