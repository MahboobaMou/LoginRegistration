<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerPage(){
        return view ('register');
    }
    public function loginPage(){
        return view ('login');
    }
    public function register(Request $request){
        $request->validate([
            "name" => "required|string|",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:8|confirmed"
        ]);

        User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password)
        ]);

        return redirect("/login-page")->with("success","Registration Successful. Please Login");
    }

    public function login(Request $request){
        $request->validate([

            "email" => "required|email",
            "password" => "required"
        ]);

        $user = User::where("email", $request->email)->first();
        if(!$user || Hash::check($request->password, $user->password)){
            return back()->withErrors(["email"=>"Invalid Credentials"])->withInput();
        }
        return redirect("/dashboard")
        ->withCookie(cookie("user_id", $user->id, 60))
        ->withCookie(cookie("user_name", $user->name, 60));
    }

}
