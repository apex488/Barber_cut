<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\appointment;
use App\Models\User;
use App\Notifications\noteappointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class stylishController extends Controller
{
    function stylish(){
        return view('stylish.stylish');
    }
    function apointrequest(){
    $appointments = Appointment::with(['service', 'employee'])
    ->where('status', 'Confirmed')
    ->orWhere('status', 'Rescheduled')
    ->get();

    return view('stylish.appointments', compact('appointments'));
    }
function complete($id){
    $find=appointment::find($id);

    $find->complete = true;
    $find->save();
    $admin = User::where('role', 'admin')->get();
    Notification::send($admin , new noteappointment($find));

    return back()->with('success' , 'Appointment successfully completed by the stylist. All services have been fulfilled as scheduled.');
}

function stylishlogout(){
     Auth::logout();

     return redirect()->route('login')->with('success' , 'Stylish Logout Successfully');
}
}
