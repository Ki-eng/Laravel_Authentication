<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        // this confirmed validation works only when we have confirm password field in our form
            'password' => 'required|confirmed',
        ]);

        $user = User::create($data);
        // created user id will return in user variable
        if($user){
            return redirect()->route('login');
        }
    }
     public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt(), use to match credentials with user info saved in table
        if(Auth::attempt($credentials)){
           return redirect()->route('dashboard');
        }
     }

     public function dashboardPage(){
        // to check user is login or not
        if(Auth::check()){
            return view('dashboard');
        }else{
            return redirect()->route('login');
        }
     }

     public function innerPage(){
        // user can see inner page even if logout
        // if(Auth::guest()){
        // user can see inner page only if login
        if(Auth::check()){
            return view('inner-page');
        }else{
            return redirect()->route('login');
        }
     }

     public function logout(){
        // it will destroy all sessions  
        Auth::logout();
        return view('login');
        // return redirect()->view('login');
     }
}
