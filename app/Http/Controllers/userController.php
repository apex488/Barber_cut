<?php

namespace App\Http\Controllers;

use App\Models\appointment;
use App\Models\cetagory;
use App\Models\contact;
use App\Models\deal;
use App\Models\deal_history;
use App\Models\employee;
use App\Models\opinion;
use App\Models\service;
use App\Models\User;
use App\Notifications\contact as NotificationsContact;
use App\Notifications\notecontact;
use App\Notifications\notefeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class userController extends Controller
{
    function website(){
        $result=cetagory::all();
        $service=service::all();
        $services=service::all();
        $secserve=service::all();
        $data=employee::all();
        $worker=employee::all();
        $employee=employee::with('cetagory')->get();
        $deal = deal::with('services')->limit(4)->get();
        return view('user.website' , compact('result' , 'data' ,'service','services', 'worker', 'secserve','employee'  , 'deal'));
    }
    function deal(){
        
    $deal = deal::with('services')->get();
        return view('user.deals' ,compact('deal'));
    }

    function offer($id){
        
     $deal = deal::with('services')->find($id);

    return view('user.dealdesc' , compact('deal'));
    }
    function weblogout(){
        $data=Auth::logout();

       
  return redirect()->route('login')->with('success','User Logout Succesfully');

    }

public function getstylishprice($id)
{
    $service = Service::findOrFail($id);

    $stylish = employee::find($service->stylish_id);

    return response()->json([
        'stylish' => $stylish,
        'price'   => $service->price
    ]);
}


function contact(){
    return view('user.contact');
}
function contactform(Request $req){
   $data=$req->validate([
    'name'=>'required',
    'mail'=>'required|email|unique:contacts,mail',
    'message'=>'required',
   ]);

   $admin=User::where('role' , 'admin')->get();
   Notification::send($admin , new notecontact($data));
   $result=new contact();
   $result->name=$data['name'];
   $result->mail=$data['mail'];
   $result->message=$data['message'];
   $result->save();
   if($result){
    return redirect()->route('contact')->with('success' ,'Thank you for contacting us! Your message has been sent successfully. We will get back to you soon.');
   }
   else{
    return back();
   }
}
function feedbacksend(Request $req){
    $data=$req->validate([
        'name'=>'required',
        'stylish'=>'required',
        'service'=>'required',
        'rating'=>'required',
        'message'=>'required',
    ]);

    $admin=User::where('role' , 'admin')->get();
    Notification::send($admin , new notefeedback($data));

    $result= new opinion();
    $result->name=$data['name'];
    $result->stylish_id=$data['stylish'];
    $result->service_id=$data['service'];
    $result->rating=$data['rating'];
    $result->message=$data['message'];
    $result->save();

    if($result){
        return redirect()->back()->with('success' , 'Your feedback has been recorded. Thank you for helping us improve.');
    }
    else{
        return back();
    }
}


function userreview(){

    $review=opinion::with('stylish', 'service')->get();
    return view('user.reviews' , compact('review'));
}
function dealformsend(Request $req ,$id){

    $deal = deal::with('services')->findOrFail($id);


    $amount = $deal->services->sum('price');

    $data=new deal_history();
    $data->deal_id=$deal->id;
    $data->totalamount=$amount;
    $data->user_id=Auth::id();
    $data->save();
    
    if($data){
        return redirect()->route('dealhistory')->with('success' , 'The deal has been successfully processed and the invoice is available in PDF format.');
    }
    else{
        return back();
    }

}
function dealhistory(){
    $data=deal_history::with('deal')->where('user_id', Auth::id())->get();
    return view('user.dealhistory' , compact('data'));
}
function about(){
    $data=employee::with('cetagory')->get();
    return view('user.about' , compact('data'));
}
function appointment(Request $req){
    $data=$req->validate([
        'name'=>'required',
        'mail'=>'required',
        'date'=>'required',
        'time'=>'required',
        'service_name'=>'required',
        'stylish_name'=>'required',
        'price'=>'required',
        'number'=>'required',
        'message'=>'required',
    ]);

    $result= new appointment();
    $result->name=$data['name'];
    $result->mail=$data['mail'];
    $result->date = date('Y-m-d', strtotime($data['date']));
    $result->time = date('H:i:s', strtotime($data['time']));
    $result->service_id=$data['service_name'];
    $result->stylish_id=$data['stylish_name'];
    $result->price=$data['price'];
    $result->number=$data['number'];
    $result->message=$data['message'];
    $result->status= 'pending';
    // $appointmentDate = Carbon::parse($data['date'] . ' ' . $data['time']);
    // $result->reminder_at = $appointmentDate->copy()->subHour();
    $result->save();


      $start = date('Ymd\THis', strtotime($result->date.' '.$result->time));
    $end   = date('Ymd\THis', strtotime($result->date.' '.$result->time.' +1 hour'));

    $icalContent = "BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Salon Appointment//EN
BEGIN:VEVENT
UID:{$result->id}@salon.com
DTSTAMP:".gmdate('Ymd\THis\Z')."
DTSTART:$start
DTEND:$end
SUMMARY:Salon Appointment
DESCRIPTION:Your salon appointment has been scheduled.
END:VEVENT
END:VCALENDAR";

    // iCal file save
    $fileName = 'appointment_'.$result->id.'.ics';
    Storage::disk('public')->put('ical/'.$fileName, $icalContent);

    // iCal file path save (optional but recommended)
    $result->ical_file = $fileName;
    $result->save();

    if($result){
        return redirect()->route('website')->with('success' , 'Your appointment request has been successfully submitted. You will receive a confirmation shortly. ');
    }
    else{
        return back();
    }
}
}
