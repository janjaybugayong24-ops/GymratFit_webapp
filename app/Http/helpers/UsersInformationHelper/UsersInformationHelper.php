<?php

namespace App\Http\helpers\UsersInformationHelper;

use App\Models\users\UserInfo;
use Illuminate\Support\Facades\Auth;

class UsersInformationHelper
{

    protected $request;

    public function __construct($request)
    {

        $this->request = $request;
    }

    public function userInfoData($id = null)
    {

    $userInformation = UserInfo::where('user_id', Auth::user()->id)->first();

        UserInfo::updateOrCreate(
            ['id'  => $id],

            [
                'user_id' => $this->request['user_id'],

                'firstname' => $this->request['firstname'],

                'lastname' => $this->request['lastname'],

                'age' => $this->request['age'],

                'height' => $this->request['height'],

                'weight' => $this->request['weight'],

                'body_fat' => $this->request['body_fat'],

                'phone_number' => $this->request['phone_number'],

                'gender' => $this->request['gender'],

                'body_type' => $this->request['body_type'],

                'experience_type' => $this->request['experience_type'],

                'activity_type' =>  $this->request['activity_type'],

                'profile_photo' => $this->request['profile_photo'] ?? $userInformation->profile_photo,

                'physique_photo' => $this->request['physique_photo'] ?? $userInformation->physique_photo,

            ]
        );
    }

}
