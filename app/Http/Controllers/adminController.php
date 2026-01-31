<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\cetagory;
use App\Models\contact;
use App\Models\employee;
use App\Models\history;
use App\Models\inventory;
use App\Models\service;
use App\Models\stock;
use App\Models\supplier;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockAutoMail;
use App\Mail\stockalert;
use App\Models\appointment;
use App\Models\deal;
use App\Models\pivot;
use App\Notifications\noteappointment;
use App\Notifications\sendinventoryrecep;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class adminController extends Controller
{
    function admin(){
        $user=User::count();
        $service=service::count();
        $contact=contact::count();
        $category=cetagory::count();
        $employee=employee::count();
        $supplier=supplier::count();
        $stock=stock::count();
        $inventory=inventory::count();
        return view('admin.admin' , compact('user' ,'service' , 'contact' , 'category' , 'employee' , 'supplier' , 'stock' , 'inventory'));
    }
    function adminside(){
    return view('admin.sidebar');
    }
    function adminlogout(){
        Auth::logout();
        
            return redirect()->route('login')->with('success',"Admin Logout Successfully");
        
    }
    function fetchuser(){

        $result=user::all();
        return view('admin.alluser',compact('result'));
    }
    function userdelete($id){

        $user = User::findOrFail($id);

         if(in_array($user->role, ['admin', 'receptionist', 'stylish'])){
          return back()->with('error', 'This users cannot be deleted.');
    }
          $user->delete();
          return redirect()->route('fetchuser')->with('success','User deleted successfully');
    }
    function useredit($id){
        $result=user::findor($id);
        
        return view('admin.userupdate' , compact('result'));
    }
    function userupdate(Request $req , $id){
       
        $update=user::find($id);
        $update->name=$req['name'];
        $update->mail=$req['mail'];
        $update->password=$req['password'];
        $update->role=$req['role'];
        $update->save();
        if($update){
            return redirect()->route('fetchuser')->with("success","User Update Successfully");
        }
        else{
            return back();
        }
}
function cetagory(){
    $result=cetagory::all();
    return view('admin.allcetagory',compact('result'));
}
function insertcetagory(){
    return view('admin.insertcetagroy');
}
function cetagorysend(Request $req){
    $data=$req->validate([
        'name'=>'required',
        'image'=>"required|image|mimes:png,jpg,svg,jpeg",
        'description'=>'required',
    ]);

    $file=$req->file('image')->store('icon','public');
    $data=basename($file);
    $result=new cetagory();
    $result->name=$req['name'];
    $result->image=$data;
    $result->description=$req['description'];
    $result->save();
    if($result){
        return redirect()->route('cetagory')->with('success','Cetagory Add Successfully');
    }
    else{
        return back();
       
    }
}
function cetagorydelete($id){

    $result=cetagory::destroy($id);
if($result){
    return redirect()->route('cetagory')->with('success','Cetagory Delete Successfully');
}
else{
    return back();
}
}
function cetagoryedit($id){
    $result=cetagory::find($id);

    return view('admin.cetagoryupdate', compact('result'));
}
function updatecetagory(Request $req,$id){

    $result=cetagory::find($id);
    $result->name=$req['name'];
    $result->description=$req['description'];
       if($req->hasfile('image')){
        
        
        $oldpath=storage_path('app/public/icon' . $result->image);
        
        if(File::exists($oldpath)){
            File::delete($oldpath);
        }
        $newimg=$req->file('image')->store("icon" ,"public");
        $basename=basename($newimg);
        $result->image=$basename;
        $result->save();
        return redirect()->route('cetagory')->with('success' , 'Employee Update With Image');
    }
    else{
        $result->save();
        return redirect()->route('cetagory')->with('success' , 'Employee Update Without Image');
    }
}
function insertstaff(){
    $result=cetagory::all();
    return view('admin.insertstaff', compact('result'));
}
function staff(){

    $result=employee::with('cetagory')->get();
    return view('admin.allstaff', compact('result'));
}
function sendstaff(Request $req){
$data=$req->validate([
    "name"=>"required",
    "number"=>"required",
    "cnic"=>"required",
    "mail"=>"required|email|unique:employees,mail",
    "address"=>"required",
    "gender"=>"required",
    "designation"=>"required",
    "image"=>"required|image|mimes:png,jpg,svg,jpeg",
]);

$file=$req->file('image')->store("staff","public");
$new=basename($file);

$result=new employee();
$result->name=$data['name'];
$result->number=$data['number'];
$result->cnic=$data['cnic'];
$result->mail=$data['mail'];
$result->address=$data['address'];
$result->gender=$data['gender'];
$result->designation_id=$data['designation'];
$result->image=$new;
$result->save();
if($result ){
    return redirect()->route('staff')->with("success" ,"Employee Add Successfully");
}
else{
    return back();
}

}
function staffdelete($id){
    $result=employee::destroy($id);
    if($result){
        return redirect()->route('staff')->with("success","Employee Delete Successfully");
    }
    else{
        return back();
    }
}



function staffedit($id){
    $result=employee::find($id);
    $data=cetagory::all();

    return view('admin.staffupdate',compact('result','data'));
}
function staffupdate(Request $req ,$id){
    
    $result=employee::find($id);
    $result->name=$req['name'];
    $result->number=$req['number'];
    $result->cnic=$req['cnic'];
    $result->mail=$req['mail'];
    $result->address=$req['address'];
    $result->gender=$req['gender'];
    $result->designation_id=$req['designation'];
    if($req->hasfile('image')){
        
        
        $oldpath=storage_path('app/public/staff' . $result->image);
        
        if(File::exists($oldpath)){
            File::delete($oldpath);
        }
        $newimg=$req->file('image')->store("staff" ,"public");
        $basename=basename($newimg);
        $result->image=$basename;
        $result->save();
        return redirect()->route('staff')->with('success' , 'Employee Update With Image');
    }
    else{
        $result->save();
        return redirect()->route('staff')->with('success' , 'Employee Update Without Image');
    }
}




function insertservice(){
    $result=cetagory::all();
    $data=employee::all();
    return view('admin.insertservice',compact('result','data'));
}
function service(){
    $result=service::with(['cetagory', 'employee'])->get();
    return view('admin.services',compact('result'));
}
function servicesend(Request $req){
    $data=$req->validate([
        'name'=>'required',
        'cetagory'=>'required',
        'price'=>'required',
        'duration'=>'required',
        'stylish'=>'required',
        'description'=>'required',
    ]);

    $result=new service();
    $result->name=$data['name'];
    $result->cetagory_id=$data['cetagory'];
    $result->price=$data['price'];
    $result->duration=$data['duration'];
    $result->stylish_id=$data['stylish'];
    $result->description=$data['description'];
    $result->save();

    if($result){
        return redirect()->route('service')->with('success','Service Add Successfully');
    }
    else{
        return back();
    }
}
function servicedelete($id){
    $result=service::destroy($id);

    if($result){
        return redirect()->route('service')->with('success','Service Delete Successfully');
    }
    else{
        return back();
    }
}
function serviceedit($id){

    $data=service::findOrFail($id);
    $result=cetagory::all();
    $style=employee::all();
    return view('admin.serviceupdate' , compact('data' ,'result' ,'style'));
}
function serviceupdate(Request $req , $id){
    
    $result=service::find($id);
    $result->name=$req['name'];
    $result->cetagory_id=$req['cetagory'];
    $result->price=$req['price'];
    $result->duration=$req['duration'];
    $result->stylish_id=$req['stylish'];
    $result->description=$req['description'];
    $result->save();

    if($result){
        return redirect()->route('service')->with('success' ,'Service Update Successfully');
    }
    else{
        return back();
    }
}
function dealpage(){
    $dealname=deal::all();
    $service=service::all();
    return view('admin.dealform' , compact('dealname' , 'service'));
}
function dealname(){
    return view('admin.dealname');
}
function dealpageform(Request $req){
    $data=$req->validate([
        'name'=>'required',
        'service_deal'=>'required|array',
    ]);

  foreach ($data['service_deal'] as $serviceId) {
    $result = new Pivot();
    $result->deal_id = $data['name'];  
    $result->service_id = $serviceId;   
    $result->save();
}


    if($result){
        return redirect()->route('service')->with('success' , 'Services Add Successully Into Deal_Name');
    }
    else{
        return back(); 
    }
}
function dealnameform(Request $req){
    $data=$req->validate([
        'name'=>'required',
    ]);
    $result=new deal();
    $result->deal_name=$data['name'];
    $result->save();

    if($result){
        return redirect()->route('service')->with('success' , 'Deal_Name Add Successfully');

    }
    else{
        return back();
    }
}


function contactfetch(){

    $result=contact::all();
    return view('admin.contactreceive' , compact('result'));
}
function contactdelete($id){
    $result= contact::destroy($id);

    if($result){
        return redirect()->route('contactfetch')->with('success' ,'Message Delete Successfully');
    }
    else{
        return back();
    }
}
function contactedit($id){

    $result=contact::find($id);

    return view('admin.updatecontact' , compact('result'));
}
function contactupdate(Request $req ,$id){

    $result=contact::find($id);
    $result->name=$req['name'];
    $result->mail=$req['mail'];
    $result->message=$req['message'];
    $result->save();
    if($result){
        return redirect()->route('contactfetch')->with('success', 'Message Update Successfully');
    }
    else{
        return back();
    }
}

function supplier(){

    $result=supplier::all();
    return view('admin.allsupplier', compact('result'));
}
function insertsupplier(){
    return view('admin.insertsupplier');
}
function sendform(Request $req){
    $data=$req->validate([
        'name'=>'required',
        'number'=>'required',
        'mail'=>'required|email|unique:suppliers,mail',
        'address'=>'required',
    ]);
    $result= new supplier();
    $result->name=$data['name'];
    $result->number=$data['number'];
    $result->mail=$data['mail'];
    $result->address=$data['address'];
    $result->save();

    if($result){
        return redirect()->route('supplier')->with('success' ,'Supplier Add Successfully');
    }
    else{
        return back();
    }
}

function datadelete($id){

    $result=supplier::destroy($id);
    
    if($result){
        return redirect()->route('supplier')->with('success' ,'Supplier Delete Successfully');
    }
    else{
        return back();
    }
}
function dataedit($id){

    $data=supplier::find($id);
   
    return view('admin.updatesupplier' , compact('data'));
}
function dataupdate(Request $req,$id){
    
    $result= supplier::find($id);
    $result->name=$req['name'];
    $result->number=$req['number'];
    $result->mail=$req['mail'];
    $result->address=$req['address'];
    $result->save();

    if($result){
        return redirect()->route('supplier')->with('success' , "Supplier Update Successfully");
    }
    else{
        return back();
    }
}

function stock(){

    $result=stock::with('supplier')->get();
    return view('admin.stock' , compact('result'));
}
function insertstock(){
    $result=supplier::all();
    return view('admin.insertstock' , compact('result'));
}
function stockform(Request $req){
    
    $data=$req->validate([
        "supplier_id"=>'required',
        "name"=>'required',
        "quantity"=>'required',
        "price"=>'required',
    ]);
    $result=new stock();
    $result->supplier_id=$data['supplier_id'];
    $result->name=$data['name'];
    $result->quantity=$data['quantity'];
    $result->price=$data['price'];
    $result->save();

    if($result){
        return redirect()->route('stock')->with('success','Stock Add Successfully');
    }
    else{
        return back();
    }
}
function stockdelete($id){
   $result=stock::destroy($id);

   if($result){
    return redirect()->route('stock')->with('success','Stock Delete Successfully');
   }
   else{
    return back();
   }
}
function stockedit($id){

    $data=stock::find($id);
    $result=supplier::all();

    return view('admin.updatestock' , compact('data' , 'result'));
}
function stockupdate(Request $req,$id){
    
    $result=stock::find($id);
    $result->supplier_id=$req['supplier_id'];
    $result->name=$req['name'];
    $result->quantity=$req['quantity'];
    $result->price=$req['price'];
    $result->save();

    if($result){
        return redirect()->route('stock')->with('success' , 'Stock Update Successfully');
    }
    else{
        return back();
    }
}
function insertinventory($id){

  $data=stock::with('supplier')->get();
  $category=cetagory::all();
  $stock=stock::find($id);
    return view('admin.insertinventory' , compact('data' , 'category' , 'stock'));
}
public function inventoryform(Request $req ,$id){
    
    $result = stock::find($id);

    $lessquantity = $req->quantity;

    if ($lessquantity > $result->quantity) {
        return back()->with('error', 'The quantity is too much; I don’t have that much.');
    }

    $result->quantity = $result->quantity - $lessquantity;
    $result->save();

    if ($result->quantity < 3) {
        session()->flash('alert',"The {$result->name} quantity is low ({$result->quantity})");
    }

    $data=$req->validate([
        'category'=>'required',
    ]);

    $inventory = inventory::where('name', $req->name)->where('supplier_id', $req->supplier_id)->where('category_id', $data['category'])->first();

        if ($inventory) {
        $inventory->quantity += $lessquantity;
        $inventory->price = $req->price;
        $inventory->save();
    } else {
        $inventory = new inventory();
        $inventory->supplier_id = $req->supplier_id;
        $inventory->name = $req->name;
        $inventory->quantity = $lessquantity;
        $inventory->price = $req->price;
        $inventory->category_id = $data['category'];
        $inventory->save();
    }
    
    if($result){
        return redirect()->route('stock')->with('success' , ' Items Send To Inventory Successfully');
    }
    else{
        return back();
    }
   
}
function inventory(){

    $result=inventory::with('supplier','category')->get();
    return view('admin.allinventories' , compact('result'));
}
function inventorydelete($id){
     $result = inventory::destroy($id);
    if($result){
        return redirect()->route('inventory')->with('success' , 'Inventory Item Delete Successfully');
    }
    else{
        return back();
    }
}
function inventoryedit($id){

    $result=inventory::find($id);
    $data=supplier::all();
    $cat=cetagory::all();
    return view('admin.updateinventory' , compact('result' , 'data' ,'cat'));
}
function inventoryupdate(Request $req , $id){

    $result= inventory::find($id);
    $result->supplier_id=$req['supplier_id'];
    $result->name=$req['name'];
    $result->quantity=$req['quantity'];
    $result->price=$req['price'];
    $result->category_id=$req['category'];
    $result->save();
    if($result){
        return redirect()->route('inventory')->with('success' , 'Inventory Update Successfully');
    }
    else{
        return back();
    }
}
function inventorysend($id){

    $result=inventory::find($id);
    return view('admin.sendinventory', compact('result'));
}
public function formsend(Request $req, $id)
{
    $result = Inventory::find($id);

    $lessquantity = $req->quantity;


    if ($lessquantity > $result->quantity) {
        return back()->with('error', 'The quantity is too much; I don’t have that much.');
    }


    $result->quantity = $result->quantity - $lessquantity;
    $result->save();


    if ($result->quantity < 3) {
        session()->flash('alert',"The {$result->name} quantity is low ({$result->quantity})" );
    }

        $history = History::where('productname', $result->name)->first();

    if ($history) {
        $history->quantity += $lessquantity;
        $history->save();
    } else {
        // Agar record nahi hai → naya record banao
        $history = new History();
        $history->productname = $result->name;
        $history->quantity = $lessquantity;
        $history->save();
    }

    return redirect()->route('inventory')->with('success', 'Items Send Successfully');
}


function lowstockautomail(Request $req){
    $result=inventory::all();

      foreach($result as $item){

        if($item->quantity < 3){

            // Alert ke liye session flash
            session()->flash('alert', "The {$item->name} quantity is low. ({$item->quantity})");

        }

    }

    return back(); // page reload

}
function appointmenthistory(){
    return view('admin.appointmenthistory');
}
function apphistory(){
$data=appointment::with('service' , 'employee')->where('complete', true)->get();



return view('admin.appointmenthistory', compact('data'));
}
function sendinventoryrecep(){

$data=history::all();
    return view('admin.recepinventory' , compact('data'));
}

function requestdelete($id){
    $notification = DB::table('notifications')->where('id', $id)->first();

if ($notification) {
    DB::table('notifications')->where('id', $id)->delete();

    return back()->with('success' , 'Notification Remove Successfully');
}
}


function recephistorydelete($id){
    $data=history::destroy($id);

    if($data){
        return redirect()->route('sendinventoryrecep')->with('success', 'Reception History Delete Successfully');
    }
    else{
        return back();
    }
}
}
