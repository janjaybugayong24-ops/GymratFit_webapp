<?php

namespace App\Models\admins;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admins extends Authenticatable
{
    protected $table = 'admins';

    protected $fillable = [
        'admin_name',
        'email',
        'admin_profile',
        'password'
    ];
}
