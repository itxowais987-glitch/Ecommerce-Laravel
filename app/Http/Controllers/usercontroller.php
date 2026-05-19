<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;


class usercontroller extends Controller
{
    public function signup(){
        return view('ecommerce.signup');
    }
     public function signupUser(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    try {
        Mail::to($user->email)->send(new WelcomeMail($user));
    } catch (\Exception $e) {
        logger("Mail failed to send: " . $e->getMessage());
    }

    return redirect('/login');
}    public function login(){
        return view('ecommerce.login');
    }
    
public function loginUser(Request $request){
       $credentials = $request->only('email','password');

       if(Auth::attempt($credentials)){
        return redirect('/dashboard');
       }
       return back()->with('Error :: invalid email or passowrd');
} 

    public function dashboard(){
        return view('ecommerce.dashboard');
    }


public function logout(){
    Auth::logout();

return redirect('/login');
}
}
