<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    //授权登录
    public function __construct()
    {
        $this->middleware('auth',['except' => ['']]);
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)

    {
        $this->authorize('update',$user);

        return view('users.edit',compact('user'));
    }

    public function update(User $user,UserRequest $request)
    {
        $this->authorize('update',$user);
        $data = $request->all();
        $user->update($data);
        return redirect()->route('root')->with('success','更新资料成功');
    }
}
