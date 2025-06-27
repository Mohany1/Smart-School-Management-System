<?php

namespace App\Http\Controllers;

use App\Mail\ForgetPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function login()
    {
        if (!empty(Auth::check())) {
            if (Auth::user()->user_type == 1) {
                return redirect('/admin/dashboard');
            } elseif (Auth::user()->user_type == 2) {
                return redirect('/teacher/dashboard');
            } elseif (Auth::user()->user_type == 3) {
                return redirect('/student/dashboard');
            } elseif (Auth::user()->user_type == 4) {
                return redirect('/parent/dashboard');
            }
        }
        return view('auth.login');
    }
    public function Authlogin(Request $request)
    {
        $remember = !empty($request->remember) ? true : false;

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            if (Auth::user()->user_type == 1) {
                return redirect('/admin/dashboard');
            } elseif (Auth::user()->user_type == 2) {
                return redirect('/teacher/dashboard');
            } elseif (Auth::user()->user_type == 3) {
                return redirect('/student/dashboard');
            } elseif (Auth::user()->user_type == 4) {
                return redirect('/parent/dashboard');
            }
        } else {
            return redirect()->back()->with('error', 'Please Enter Correct Email and Password');
        }
    }
    public function ForgetPassword()
    {
        return view('auth.forget');
    }
    public function PostForgetPassword(Request $request)
    {
        $user = User::getSingleEmail($request->email);
        if (!empty($user)) {
            $user->remember_token = Str::random(30);
            $user->save();
            mail::to($user->email)->send(new ForgetPasswordMail($user));
            return redirect()->back()->with('success', 'Please check email and reset your Password');
        } else {
            return redirect()->back()->with('error', 'Email not found');
        }
    }
    public function logout()
    {
        Auth::logout();
        return redirect(url('/'));
    }
}
