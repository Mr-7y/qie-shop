<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\User;
use Illuminate\Cache;

class EmailVerificationController extends Controller
{
    public function verify(Request $request)
    {
        //从url中获取 email ，token 俩参数
        $email = $request->input('email');

    }
}
