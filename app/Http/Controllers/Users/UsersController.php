<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\PasswordRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use App\Mail\WebsiteMail;
use App\Models\User;
use App\Models\users\FitnessGoal;
use App\Models\users\UserInfo;
use App\Models\WorkoutPlan\WorkoutPlan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class UsersController extends Controller
{
   
  public function fetch($model) {

   $data = $model::get();
   
   return view('students.student_data', ["data" => $data]);

  }
    
    public function homepage()
    {
        $user_information = UserInfo::where('user_id', Auth::user()->id)->first();

        $workout = WorkoutPlan::where('userInfo_id', $user_information->id)->get();

        return view('homepage.homepage',compact('user_information', 'workout'));
    }

    public function register_create()
    {
        return view('users.register');
    }
    public function register_store(RegisterRequest $request)
    {

        $email_token = hash('sha256', time());
        $user = new User();
        $user->name = $request->name;

        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $user->email_token = $email_token;

        $user->save();

        $link = route('registration_verify', [$email_token, $request->email]);
        $subject = 'Registration Verification';
        $message = 'Click on the following link to verify your email: <br> <a href="' . $link . '">' . $link . '</a>';

        Mail::to($request->email)->send(new WebsiteMail($subject, $message));

        return response()->json([
            'status' => '200',
            'message' => 'Register Successfuly, check your email to verify it.',
            'data' => ['name' => $request->name, 'email' => $request->email, 'password' => 'Private. Only users can know.', 'email_token' => $email_token],
        ]);
    }

    public function registration_verify($email_token, $email)
    {
        $user = User::CheckEmailExist($email)->CheckTokenExist($email_token)->first();
        if (!$user) {
            return response()->json([
                'message' => 'Invalid token or email'
            ]);
        }

        $user->email_token = '';
        $user->update();

        return redirect()->route('login');
    }

    public function login_create()
    {

        return view('users.login');
    }

    public function login_store(LoginRequest $request)
    {
        $remember = $request->has('remember') ? true : false;
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {

            $request->session()->regenerate();
            return response()->json([
                'message' => 'Login Successfuly',
            ]);
        } else {
            return response()->json([
                'message' => 'Incorrect email or passoword.',
            ]);
        }
    }


    public function forgetPassword()
    {

        return view('users.forgetPassword');
    }

    public function forget_Password_Submit(EmailRequest $request)
    {
        $user =  User::CheckEmailExist($request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Email does not exist.'
            ]);
        }
        $email_token = hash('sha256', time());
        $user->email_token = $email_token;
        $user->update();

        $link = route('customer_reset_password', [$email_token, $request->email]);
        $subject = 'Reset Password';
        $message = 'Click on the following link to reset your password:<br> <a href="' . $link . '">' . $link . '</a>';

        Mail::to($request->email)->send(new WebsiteMail($subject, $message));

        return response()->json([
            'message' => 'Reset Password link sent to your email',
            'link' => $link
        ]);
    }

    public function user_reset_password($token, $email)
    {
        $user = User::CheckEmailExist($email)->CheckTokenExist($token)->first();

        if (!$user) {

            return response()->json([
                'message' => 'Invalid token or email'
            ]);
            //  return redirect()->route('show.login')->with('error', 'Invalid token or email');
        }
        return view('users.user_reset_password', compact('token', 'email'));
    }

    public function reset_password_submit(PasswordRequest $request, $email_token, $email)
    {

        $user = User::CheckEmailExist($email)->CheckTokenExist($email_token)->first();
        $user->password = Hash::make($request->password);
        $user->email_token = '';
        $user->update();

        return response()->json([
            'message' => 'Password reseted successfuly',
            'new_password' => $request->password
        ]);
    }

    public function logout(Request $request)
    {
        auth()->guard('web')->logout();
        $request->session()->invalidate();
        // $request->user()->currentAccessToken()->delete();
        $user = User::where('id', Auth::user()->id)->first();
        $user->remember_token = null;
        $user->save();

        return response()->json([
            'message' => 'Logged Out Successfuly'
        ]);
    }


}
