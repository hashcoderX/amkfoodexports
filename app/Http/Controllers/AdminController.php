<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function adminlogin(Request $request)
    {
        $request->validate([
            'emailx'                => 'required',
            'passwordx'             => 'required'
        ]);

        $userdatax = array(
            'email' => $request->emailx,
            'password' => $request->passwordx
        );

        if (Auth::attempt($userdatax)) {

            $user       = Auth::user();
            // $accesslevel  = $user['access_level'];

            return view('admin.admin_dashbord');


            //   return redirect()->back();
        }
    }
    public function register_admin()
    {
        return view('admin.createUser');
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'username'                => 'required',
            'email'             => 'required',
            'password'             => 'required',
            'access_level'             => 'required',
        ]);

        $user = new User();
        $user->name = $request->username;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->access_level = $request->access_level;

        $success = $user->save();
        return view('admin.admin_login');

        if ($success) {
            return response()->json([
                'status' => 200,
                'message' => "User Register Successful",
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => "User Registration Fail",
            ]);
        }
    }
}
