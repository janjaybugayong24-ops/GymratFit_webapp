<?php

namespace App\Http\Controllers\admins;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\admins\Admins;
use App\Models\User;
use App\Models\users\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminsController extends Controller
{
    public function admin_register()
    {
        return view('admins.register_admin');
    }

    public function admin_dashbord()
    {
        $users = User::all();
        return view('admins.adminDashbord', compact('users'));
    }

    public function adminRegister_store(AdminRegisterRequest $request)
    {
        $admin = new Admins();
        $admin->admin_name = $request->admin_name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);

        if ($request->hasFile('admin_profile')) {

            $file = $request->file('admin_profile');
            $extention = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('images/homepage', $filename);

            $admin->admin_profile = $filename;
        }

        $admin->save();

        return response()->json([
            'message' => 'Register Successfuly, you can now login',
        ]);
    }


    public function admin_login()
    {
        return view('admins.create_admin_login');
    }

    public function adminStore_login(LoginRequest $request)
    {
        $login_data = [
            "email" => $request->email,
            'password' => $request->password
        ];
        
        if (Auth::guard('admins')->attempt($login_data)) {

            return response()->json([
                'message' => 'Login Successfuly As Admin'
            ]);
        } else {
            return response()->json([
                'message' => 'Incorrect email or passoword.',
            ]);
        }
    }
    public function admin_logout()
    {

        Auth::guard('admins')->logout();

        return response()->json([
            'message' => 'Logged out succcessfully'
        ]);
    }

    public function view_user_information($user_id)
    {
        $user_information = UserInfo::where('user_id', $user_id)->first();

        if ($user_information) {

            return view('admins.user_information.user_information', compact('user_information'));
        } else {
            return response()->json([
                "message" => "Page not found"
            ]);
        }
    }

    public function deleteUser($id) {

    $user = User::where('id', $id)->first();

    if ($user)  
    $user->delete();
    return response()->json([
        'message' => 'User deleted'
    ]);

   }

   public function fetch() {
    $users = User::all();
    return view('admins.PartialPartsData.user_data', ["users" => $users]);
   }
}
