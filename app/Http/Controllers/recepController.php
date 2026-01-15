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

    function apointapped($id){
        
    $data=appointment::find($id);

      $data->status= 'Confirmed';
      $data->save();

      return back()->with('success', 'Appointment approved successfully');
    }
    function apointcancel($id){
        
    $data=appointment::find($id);

      $data->status= 'cancelled';
      $data->save();

      return back()->with('success', 'Appointment cancelled successfully');
    }
    function apointedit($id){
        $data=appointment::find($id);
        return view('receptionist.reschedule' ,compact('data'));
    }

    function apointupdate(Request $req , $id){

    $data=appointment::find($id);
    $data->date=$req['date'];
    $data->time=$req['time'];
    $data->status= "Rescheduled";
    $data->save();

    if($data){
        return redirect()->route('apointpage')->with('success' , 'Your Appointment Has Been Rescheduled');
    }
    else{
        return back();
    }

    }

}
