<?php

namespace App\Http\Controllers;

use App\Mail\appointment as MailAppointment;
use App\Mail\cancel;
use App\Mail\reschedule;
use App\Models\appointment;
use App\Models\history;
use App\Models\shophistory;
use App\Models\User;
use App\Notifications\lowstock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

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
        
    $data=appointment::with('service' ,'employee')->find($id);

      $data->status= 'Confirmed';
      $data->save();
      if($data->status=='Confirmed'){
        $message='We’re excited to welcome you! Please arrive a few minutes early to ensure everything goes smoothly.  
         If you have any questions or need to make changes, feel free to contact us anytime.  
         Thank you for choosing  Us. We look forward to seeing you';
         $subject='🌟 Great news! Your appointment has been successfully confirmed. ';
      }
      Mail::to($data->mail)->send(new MailAppointment($message, $subject, $data->date, $data->time, $data->name,$data->service->name,$data->employee->name));
      return back()->with('success', 'Appointment approved successfully');
    }
    function apointcancel($id){
        
    $data=appointment::find($id);

      $data->status= 'cancelled';
      $data->save();
      If($data->status=='cancelled'){
        $message='If you wish to book a new appointment or need any assistance, please feel free to contact us.
        We apologize for any inconvenience and appreciate your understanding.';
        $subject='We would like to inform you that your scheduled appointment has been cancelled';
      }
      Mail::to($data->mail)->send(new cancel($message, $subject ,$data->name));

      return back()->with('success', 'Appointment cancelled successfully');
    }
    function apointedit($id){
        $data=appointment::find($id);
        return view('receptionist.reschedule' ,compact('data'));
    }

    function apointupdate(Request $req , $id){

    $data=appointment::with('service' , 'employee')->find($id);
    $data->date=$req['date'];
    $data->time=$req['time'];
    $data->status= "Rescheduled";
    $data->save();
    if($data->status=="Rescheduled"){
        $message='If the new schedule works for you, no further action is required.<br/>If you need any changes or assistance, please feel free to contact our support team. <br/>Thank you for your understanding and cooperation';
        $subject='We would like to inform you that your appointment has been rescheduled.';
    }
    Mail::to($data->mail)->send(new reschedule($message, $subject ,$req->date, $req->time, $data->name ,$data->service->name,$data->employee->name));
    if($data){
        return redirect()->route('apointpage')->with('success' , 'Your Appointment Has Been Rescheduled');
    }
    else{
        return back();
    }

    }

function itemhistory(){
    $data=history::all();
    return view('receptionist.itemhistory', compact('data'));
}
function itemform($id){

$result=history::find($id);
    return view('receptionist.webinventory' , compact('result'));
}
function sendshop(Request $req, $id){
    $result=history::find($id);
    $lessquantity = $req->quantity;


    if ($lessquantity > $result->quantity) {
        return back()->with('error', 'The quantity is too much; I don’t have that much.');
    }


    $result->quantity = $result->quantity - $lessquantity;
    $result->save();


    if ($result->quantity < 3) {
        session()->flash('alert',"The {$result->name} quantity is low ({$result->quantity})");

        $admin=User::where('role','admin')->get();
        Notification::send($admin , new lowstock($result));

    }

    $shopHistory = ShopHistory::where('productname', $result->productname)->first();

    if ($shopHistory) {
        $shopHistory->quantity += $lessquantity;
        $shopHistory->save();
    } else {
        $shopHistory = new ShopHistory();
        $shopHistory->productname = $result->productname;
        $shopHistory->quantity = $lessquantity;
        $shopHistory->save();
    }

    return redirect()->route('itemhistory')
        ->with('success', 'Items Send Successfully Into The Shop');
}
function shophistory(){
    $data=shophistory::all();
    return view('receptionist.shophistory' , compact('data'));
}

function shophistorydelete($id){
    $data=shophistory::destroy($id);

    if($data){
        return redirect()->route('shophistory')->with('success', 'Shop History Delete Successfully');
    }
    else{
        return back();
    }
}

}
