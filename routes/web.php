<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\userController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\recepController;
use App\Http\Controllers\stylishController;
use App\Http\Middleware\validuser;
use App\Http\Middleware\adminrole;
use App\Models\appointment;

Route::get('/', function () {
    return view('welcome');
});

//auth
//register page
route::get('/register',[authController::class,"register"])->name('register');
//login page
route::get('/login',[authController::class,"login"])->name('login');
//register form
route::post('formreg',[authController::class,"formreg"])->name('formreg');
//login form
route::post('formlog',[authController::class,"formlog"])->name('formlog');

//user interface=>website
//website page
route::get('/website',[userController::class,"website"])->name('website')->middleware(validuser::class);
//website=>sidebar
route::get('/websidebar',[userController::class,"websidebar"])->name('websidebar');
//feedback=>form
route::post('/feedbacksend',[userController::class,'feedbacksend'])->name('feedbacksend');
//website=>review
route::get('userreview',[userController::class,"userreview"])->name('userreview');

//admin interface=>dashboard
//dashboard page
route::get('/adminpage',[adminController::class,"admin"])->name('admin')->middleware(adminrole::class);

//admin=>side page
route::get('/admin.side',[adminController::class,"adminside"])->name('admin.side');

//receptionist interface=>dashboard
//dashboard page
route::get('/receppage',[recepController::class,"recep"])->name('recep');
//appointment page
route::get('/apointpage',[recepController::class,"apointpage"])->name('apointpage');
//appointment approved
route::get('/apointapped/{id}',[recepController::class,"apointapped"])->name('apointapped');
//appointment cancel
route::get('/apointcancel/{id}',[recepController::class,"apointcancel"])->name('apointcancel');
//appointment edit
route::get('/apointedit/{id}',[recepController::class,"apointedit"])->name('apointedit');
//appointment update
route::post('/apointupdate/{id}',[recepController::class,"apointupdate"])->name('apointupdate');

//stylish interface=>dashboard
//dashboard page
route::get('/stylishpage',[stylishController::class,"stylish"])->name('stylish')->middleware(adminrole::class) ;

//website logout
route::get("/weblogout",[userController::class,"weblogout"])->name('weblogout');

//admin logout
route::get("/adminlogout",[adminController::class,"adminlogout"])->name('adminlogout');

//receptionist logout
route::get("/receplogout",[recepController::class,"receplogout"])->name('receplogout');

//admin work
//all userfetch=>page
route::get('/fetchuser',[adminController::class,"fetchuser"])->name('fetchuser');

//userfetch=>delete
route::get("/userdelete/{id}",[adminController::class,"userdelete"])->name('userdelete');

//userfetch=>edit
route::get("/useredit/{id}",[adminController::class,"useredit"])->name('useredit');
//userfetch=>update
route::post("/userupdate/{id}",[adminController::class,"userupdate"])->name('userupdate');

//admin work
//all cetagory=>page
route::get("/cetagory",[adminController::class,"cetagory"])->name('cetagory');

//insert cetagory page
route::get("/insertcetagory",[adminController::class,"insertcetagory"])->name('insertcetagory');

//insert form=>send
route::post("/cetagorysend",[adminController::class,"cetagorysend"])->name('cetagorysend');

//cetagroy=>delete
route::get("/cetagorydelete/{id}",[adminController::class,'cetagorydelete'])->name('cetagorydelete');

//cetagroy=>edit
route::get("/cetagoryedit/{id}",[adminController::class,'cetagoryedit'])->name('cetagoryedit');
//cetagroyupdate
route::post("/updatecetagory/{id}",[adminController::class,"updatecetagory"])->name('updatecetagory');

//staff=>interface=>page
//insertstaff
route::get("/insertstaff",[adminController::class,"insertstaff"])->name('insertstaff');
//allstaff
route::get("/staff",[adminController::class,"staff"])->name('staff');
//insertstaff=>formsend
route::post("/sendstaff",[adminController::class,"sendstaff"])->name('sendstaff');
//insertstaff=>delete
route::get("/staffdelete/{id} ",[adminController::class,"staffdelete"])->name('staffdelete');
//insertstaff=>edit
route::get("/staffedit/{id} ",[adminController::class,"staffedit"])->name('staffedit');
//insertstaff=>update
route::post("/staffupdate/{id} ",[adminController::class,"staffupdate"])->name('staffupdate');


//services=>interface=>page

//insertservice =>page
route::get("/insertservice",[adminController::class,"insertservice"])->name('insertservice');
//service =>page
route::get("/service",[adminController::class,"service"])->name('service');
//serviceform =>send
route::post("/servicesend",[adminController::class,"servicesend"])->name('servicesend');
//serviceform =>delete
route::get("/servicedelete/{id}",[adminController::class,"servicedelete"])->name('servicedelete');
//serviceform =>edit
route::get("/serviceedit/{id}",[adminController::class,"serviceedit"])->name('serviceedit');
//serviceform =>update
route::post("/serviceupdate/{id}",[adminController::class,"serviceupdate"])->name('serviceupdate');
//serviceformdeal =>page
route::get("/dealpage",[adminController::class,"dealpage"])->name('dealpage');
//serviceformdeal =>page
route::post("/dealpageform",[adminController::class,"dealpageform"])->name('dealpageform');
//serviceformdealname =>page
route::get("/dealname",[adminController::class,"dealname"])->name('dealname');
//serviceformdealname =>page
route::post("/dealnameform",[adminController::class,"dealnameform"])->name('dealnameform');


//admincontact=>fetch
route::get('/contactfetch',[adminController::class, "contactfetch"])->name('contactfetch');
//admincontact=>delete
route::get('/contactdelete/{id}',[adminController::class ,"contactdelete"])->name('contactdelete');

//admincontact=>edit
route::get('/contactedit/{id}',[adminController::class ,"contactedit"])->name('contactedit');
//admincontact=>update
route::post('/contactupdate/{id}',[adminController::class ,"contactupdate"])->name('contactupdate');

//get=> Stylish & Price

route::get('/getstylish-price/{id}',[userController::class, "getstylishprice"]);

//website=>contact=>page
//coctact=>page
route::get('/contact' ,[userController::class,"contact"])->name('contact');
//sendforn=>contact
route::post("/contactform",[userController::class,"contactform"])->name('contactform');
//website=deal=>page
//deal=>page
route::get('/deal' ,[userController::class , 'deal'])->name('deal');
//deal=>pageget id
route::get('/offer/{id}' ,[userController::class , 'offer'])->name('offer');
//deal=>dealsenformid
route::post('/dealformsend/{id}' ,[userController::class , 'dealformsend'])->name('dealformsend');
//deal=>dealhistory
route::get('/dealhistory' ,[userController::class , 'dealhistory'])->name('dealhistory');
//about=>about=>page
route::get('/about' ,[userController::class , 'about'])->name('about');
//Appointment=>Appointment=>page
route::post('/appointment' ,[userController::class , 'appointment'])->name('appointment');



//supplier=>page
route::get('/supplier',[adminController::class , "supplier"])->name('supplier');
//supplier=>insertsupplierpage
route::get('/insertsupplier',[adminController::class , "insertsupplier"])->name('insertsupplier');
//supplier=>supplierformsend
route::post('/sendform',[adminController::class , "sendform"])->name('sendform');
//supplier=>supplierdatadelete
route::get('/datadelete/{id}',[adminController::class , "datadelete"])->name('datadelete');
//supplier=>supplierdataedit
route::get('/dataedit/{id}',[adminController::class , "dataedit"])->name('dataedit');
//supplier=>supplierdataupdate
route::post('/dataupdate/{id}',[adminController::class , "dataupdate"])->name('dataupdate');

//stock=>page
route::get('/stock',[adminController::class,"stock"])->name('stock');
//insertstock=>page
route::get('/insertstock',[adminController::class,"insertstock"])->name('insertstock');
//stockform=>page
route::post('/stockform',[adminController::class,"stockform"])->name('stockform');
//stockdelete=>page
route::get('/stockdelete/{id}',[adminController::class,"stockdelete"])->name('stockdelete');
//stockedit=>page
route::get('/stockedit/{id}',[adminController::class,"stockedit"])->name('stockedit');
//stockupdate=>page
route::post('/stockupdate/{id}',[adminController::class,"stockupdate"])->name('stockupdate');

//inventory=>page
route::get('/inventory',[adminController::class , "inventory"])->name('inventory');
//inventory=>insertinventorypage
route::get('/insertinventory/{id}',[adminController::class , "insertinventory"])->name('insertinventory');
//inventory=>insertinventoryform
route::post('/inventoryform/{id}',[adminController::class , "inventoryform"])->name('inventoryform');
//inventory=>insertinventorydelete
route::get('/inventorydelete/{id}',[adminController::class , "inventorydelete"])->name('inventorydelete');
//inventory=>insertinventoryedit
route::get('/inventoryedit/{id}',[adminController::class , "inventoryedit"])->name('inventoryedit');
//inventory=>insertinventoryupdate
route::post('/inventoryupdate/{id}',[adminController::class , "inventoryupdate"])->name('inventoryupdate');


//inventory items send =>receptionist
route::get('/inventorysend/{id}',[adminController::class,'inventorysend'])->name('inventorysend');
//inventory items sendform =>inventories
route::post('/formsend/{id}',[adminController::class,'formsend'])->name('formsend');


//low stock=>automailsen=>interface
route::get('/lowstockautomail',[adminController::class,"lowstockautomail"])->name('lowstockautomail');

//ics calender download

Route::get('/download-ics/{id}', function($id){
    $appointment = Appointment::find($id);
    $content = "BEGIN:VCALENDAR\nVERSION:2.0\nBEGIN:VEVENT\nSUMMARY:{$appointment->name}\nDTSTART:{$appointment->start_time}\nDTEND:{$appointment->end_time}\nEND:VEVENT\nEND:VCALENDAR";
    
    return response($content)
           ->header('Content-Type', 'text/calendar')
           ->header('Content-Disposition', 'attachment; filename="appointment.ics"');
});
