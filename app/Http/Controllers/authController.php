<?php

namespace App\Http\Controllers;

use App\Mail\welcomemail;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\newuserregister;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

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
            // 'role'=>'required',
        ]);


        $message='Your account has been successfully created. You can now log in and start using our services.
                  If you have any questions or need support, feel free to contact us anytime.
                  Thank you for registering with us.';
        $subject='Welcome to Our Website';
        Mail::to($req->mail)->send(new welcomemail($message, $subject , $req->mail, $req->password ,$req->name));

        $admin=User::where('role', 'admin')->get();
        Notification::send($admin, new newuserregister($data));

        $result=User::create($data);

        if($result){
            return redirect()->route('login')->with('success','User Register Successfully');
        }
        else{
            return back();
        }
    }
public function formlog(Request $req)
{
    $req->validate([
        'mail' => 'required',
        'password' => 'required'
    ]);

    if (Auth::attempt([
        'mail' => $req->mail,
        'password' => $req->password
    ])) {

        $role = Auth::user()->role;

        // Admin
        if ($role === 'admin') {
            return redirect()->route('admin');
        }

        // Stylist
        if ($role === 'stylish') {
            return redirect()->route('stylish');
        }

        // Receptionist
        if ($role === 'receptionist') {
            return redirect()->route('recep');
        }
        if($role==='user'){
            return redirect()->route('website');
        }

        // safety fallback
        Auth::logout();
        return back()->with('error', 'Role not assigned');
    }

    return back()->with('error', 'UserMail & Password Invalid');
}

}
