<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;



class authController extends Controller
{
    function register(){
        return view('auth.register');
    }
    function login(){
        return view('auth.login');
    }
    function formreg(Request $req){
        
        $data=$req->validate([
            'name'=>'required',
            'mail'=>'required|email|unique:users,mail',
            'password'=>'required',
            'role'=>'required',
        ]);
        $result=User::create($data);

        if($result){
            return redirect()->route('login')->with('success','User Register Successfully');
        }
        else{
            return back();
        }
    }
    function formlog(Request $req){

        $data=$req->validate([
            'mail'=>'required',
            'password'=>'required'
        ]);
        $result=auth::attempt($data);

        if($result){
            return redirect()->route('admin')->with('success','User Login Successfully');
        }
        else{
            return back()->with('error' , 'UserMail & Password Invalid');
        }

    }
}
