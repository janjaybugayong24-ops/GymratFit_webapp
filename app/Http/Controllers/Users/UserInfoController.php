<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Http\helpers\UsersInformationHelper\UsersInformationHelper;
use App\Models\User;
use App\Models\users\FitnessGoal;
use App\Models\users\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class UserInfoController extends Controller
{
    private function user_Information_helper($request)
    {
        return new UsersInformationHelper($request);
    }
    public function create_info()
    {

        return view('users.user_information');
    }

    public function store_info(Request $request)
    {

        $validate = $request->validate(
            [
                'user_id' => 'required',
                'firstname' => 'required|max:50',
                'lastname' => 'required|max:50',
                'profile_photo' => 'required|image|mimes:jpeg,jpg,png,gif',
                'physique_photo' => 'required|image|mimes:jpeg,jpg,png,gif',
                'age' => 'required',
                'gender' => 'required',
                'phone_number' => 'required|regex:/^09\d{9}$/|unique:user_info,phone_number',
                'body_type' => 'required',
                'height' => 'required',
                'weight' => 'required',
                'body_fat' => 'required',
                'experience_type' => 'required',
                'activity_type' => 'required',
            ]
        );


        if ($request->hasFile('profile_photo')) {

            $file = $request->file('profile_photo');
            $extention = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('images/homepage', $filename);

            $validate['profile_photo'] = $filename;
        }

        if ($request->hasFile('physique_photo')) {

            $file = $request->file('physique_photo');
            $extention = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('images/homepage', $filename);

            $validate['physique_photo']  = $filename;
        }

        $user_info_helper = $this->user_Information_helper($validate);

        $user_info_helper->userInfoData();

        return response()->json([
            'message' => 'Created Successfuly'
        ]);
    }

     public function user_update_information(Request $request)
    {
        $validate = $request->validate(
            [
                'user_id' => 'required',
                'firstname' => 'required|max:50',
                'lastname' => 'required|max:50',
                'age' => 'required',
                'height' => 'required',
                'weight' => 'required',
                'body_fat' => 'required',
                'phone_number' => 'required|regex:/^09\d{9}$/|numeric',
                'gender' => 'required',
                'body_type' => 'required',
                'experience_type' => 'required',
                'activity_type' => 'required',
                 'profile_photo' => 'nullable|image|mimes:jpeg,jpg,png,gif',
                'physique_photo' => 'nullable|mimes:jpeg,jpg,png,gif',
            ]
        );

        $user_info = UserInfo::where('user_id', Auth::user()->id)->first();

        if ($request->hasFile('profile_photo')) {

         $destination = 'images/Homepage/'.$user_info->profile_photo;

          if (File::exists($destination)) {

             File::delete($destination);
        }

            $file = $request->file('profile_photo');
            $extention = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('images/homepage', $filename);

            $validate['profile_photo'] = $filename;
        }

         
        if ($request->hasFile('physique_photo')) {

         $destination = 'images/Homepage/'.$user_info->physique_photo;

          if (File::exists($destination)) {

             File::delete($destination);
        }

            $file = $request->file('physique_photo');
            $extention = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('images/Homepage', $filename);

            $validate['physique_photo'] = $filename;
        }

        $user_info_helper = $this->user_Information_helper($validate);

        $user_info_helper->userInfoData($user_info->id);

        return response()->json([
            'message' => 'Updated Successfuly'
        ]);
    }


    public function  get_started()
    {
        return view('users.get_started');
    }

    public function view_information_user() {

         $user_information = UserInfo::where('user_id', Auth::user()->id)->first();
         $userFitness_goal = FitnessGoal::where('userInfo_id', $user_information->id)->first();

         if ($user_information) {

         return view('users.view_information',compact('user_information', 'userFitness_goal'));

         }else{
           return redirect()->back()->with('status', 'Information does not exist yet. so please create now.');
         }
    }

    public function edit_user_information() {
        $user_information = UserInfo::where('user_id', Auth::user()->id)->first();

        if (!$user_information) {
            return redirect()->back()->with('status', 'Log in to continue.');

        }else{
            return view('users.update_information', compact('user_information'));
        }
    }
   public function show_bmi($userInfo_id) {

    $user_information = UserInfo::where('id', $userInfo_id)->first();

    if(Auth::user()->id == null && !$user_information) {
        
      return redirect()->back()->with('status', 'User Information Not found');

    }else{
        return view('users.calculate_bmi', compact('user_information'));
    }

   }

}
