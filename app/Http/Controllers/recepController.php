<?php

namespace App\Http\Controllers;

use App\Models\appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class recepController extends Controller
{
    function recep(){
        return view('receptionist.receptionist');
    }
    function receplogout(){
        auth::logout();
        return redirect()->route('login')->with('success','Receptionist Logout Successfully');
    }
    function apointpage(){

    $data=appointment::with('service' , 'employee')->get();
        return view('receptionist.allappointment' , compact('data'));
    }
}
