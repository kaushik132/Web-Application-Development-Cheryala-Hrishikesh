<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register()
    {
        return view('register');
    }

    public function registerPost(Request $request)
    {

         $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string',
        ]);
        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = 1;
        $user->password = Hash::make($request->password);

        $user->save();

        return back()->with('success', 'Register successfully');
    }

    public function loginOption()
    {
        return view('login-option');
    }


    public function studentlogin()
    {
        return view('student-login');
    }

    public function adminlogin()
    {
        return view('admin-login');
    }


   public function loginPost(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        if (Auth::user()->status == 1) {
            return redirect('/student-dashboard')->with('success', 'Login Success');
        }

        if (Auth::user()->status == 0) {
            return redirect('/admin-dashboard')->with('success', 'Login Success');
        }

        Auth::logout();
        return back()->with('error', 'Your account is deactivated');
    }

    return back()->with('error', 'Invalid Email or Password');
}


    public function logout()
    {
        Auth::logout();

        return redirect()->route('loginOption');
    }
}
