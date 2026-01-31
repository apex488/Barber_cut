<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\userController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\recepController;
use App\Http\Controllers\stylishController;
use App\Http\Controllers\pdfController;
use App\Http\Middleware\validuser;
use App\Http\Middleware\adminrole;
use App\Http\Middleware\receprole;
use App\Http\Middleware\stylishrole;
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
route::get('/websidebar',[userController::class,"websidebar"])->name('websidebar')->middleware(validuser::class);
//feedback=>form
route::post('/feedbacksend',[userController::class,'feedbacksend'])->name('feedbacksend')->middleware(validuser::class);
//website=>review
route::get('userreview',[userController::class,"userreview"])->name('userreview')->middleware(validuser::class);
//website=>Bill Genrate=>pdf
route::get('pdf/{id}',[pdfController::class,"pdf"])->name('pdf')->middleware(validuser::class);
//website=>Bill Genrate=>pdf
route::get('cancel/{id}',[pdfController::class,"cancel"])->name('cancel')->middleware(validuser::class);

//admin interface=>dashboard
//dashboard page
route::get('/adminpage',[adminController::class,"admin"])->name('admin')->middleware(adminrole::class);

//admin=>side page
route::get('/admin.side',[adminController::class,"adminside"])->name('admin.side')->middleware(adminrole::class);

//receptionist interface=>dashboard
//dashboard page
route::get('/receppage',[recepController::class,"recep"])->name('recep')->middleware(receprole::class);
//appointment page
route::get('/apointpage',[recepController::class,"apointpage"])->name('apointpage')->middleware(receprole::class);
//appointment approved
route::get('/apointapped/{id}',[recepController::class,"apointapped"])->name('apointapped')->middleware(receprole::class);
//appointment cancel
route::get('/apointcancel/{id}',[recepController::class,"apointcancel"])->name('apointcancel')->middleware(receprole::class);
//appointment edit
route::get('/apointedit/{id}',[recepController::class,"apointedit"])->name('apointedit')->middleware(receprole::class);
//appointment update
route::post('/apointupdate/{id}',[recepController::class,"apointupdate"])->name('apointupdate')->middleware(receprole::class);
//appointment request
route::get('/apointrequest',[stylishController::class,"apointrequest"])->name('apointrequest')->middleware(stylishrole::class);

//stylish interface=>dashboard
//dashboard page
route::get('/stylishpage',[stylishController::class,"stylish"])->name('stylish')->middleware(stylishrole::class) ;

//website logout
route::get("/weblogout",[userController::class,"weblogout"])->name('weblogout');

//admin logout
route::get("/adminlogout",[adminController::class,"adminlogout"])->name('adminlogout');

//receptionist logout
route::get("/receplogout",[recepController::class,"receplogout"])->name('receplogout');
//stylish logout
route::get("/stylishlogout",[stylishController::class,"stylishlogout"])->name('stylishlogout');

//admin work
//all userfetch=>page
route::get('/fetchuser',[adminController::class,"fetchuser"])->name('fetchuser')->middleware(adminrole::class);

//userfetch=>delete
route::get("/userdelete/{id}",[adminController::class,"userdelete"])->name('userdelete')->middleware(adminrole::class);

//userfetch=>edit
route::get("/useredit/{id}",[adminController::class,"useredit"])->name('useredit')->middleware(adminrole::class);
//userfetch=>update
route::post("/userupdate/{id}",[adminController::class,"userupdate"])->name('userupdate')->middleware(adminrole::class);

//admin work
//all cetagory=>page
route::get("/cetagory",[adminController::class,"cetagory"])->name('cetagory')->middleware(adminrole::class);

//insert cetagory page
route::get("/insertcetagory",[adminController::class,"insertcetagory"])->name('insertcetagory')->middleware(adminrole::class);

//insert form=>send
route::post("/cetagorysend",[adminController::class,"cetagorysend"])->name('cetagorysend')->middleware(adminrole::class);

//cetagroy=>delete
route::get("/cetagorydelete/{id}",[adminController::class,'cetagorydelete'])->name('cetagorydelete')->middleware(adminrole::class);

//cetagroy=>edit
route::get("/cetagoryedit/{id}",[adminController::class,'cetagoryedit'])->name('cetagoryedit')->middleware(adminrole::class);
//cetagroyupdate
route::post("/updatecetagory/{id}",[adminController::class,"updatecetagory"])->name('updatecetagory')->middleware(adminrole::class);

//staff=>interface=>page
//insertstaff
route::get("/insertstaff",[adminController::class,"insertstaff"])->name('insertstaff')->middleware(adminrole::class);
//allstaff
route::get("/staff",[adminController::class,"staff"])->name('staff')->middleware(adminrole::class);
//insertstaff=>formsend
route::post("/sendstaff",[adminController::class,"sendstaff"])->name('sendstaff')->middleware(adminrole::class);
//insertstaff=>delete
route::get("/staffdelete/{id} ",[adminController::class,"staffdelete"])->name('staffdelete')->middleware(adminrole::class);
//insertstaff=>edit
route::get("/staffedit/{id} ",[adminController::class,"staffedit"])->name('staffedit')->middleware(adminrole::class);
//insertstaff=>update
route::post("/staffupdate/{id} ",[adminController::class,"staffupdate"])->name('staffupdate')->middleware(adminrole::class);


//services=>interface=>page

//insertservice =>page
route::get("/insertservice",[adminController::class,"insertservice"])->name('insertservice')->middleware(adminrole::class);
//service =>page
route::get("/service",[adminController::class,"service"])->name('service');
//serviceform =>send
route::post("/servicesend",[adminController::class,"servicesend"])->name('servicesend')->middleware(adminrole::class);
//serviceform =>delete
route::get("/servicedelete/{id}",[adminController::class,"servicedelete"])->name('servicedelete')->middleware(adminrole::class);
//serviceform =>edit
route::get("/serviceedit/{id}",[adminController::class,"serviceedit"])->name('serviceedit')->middleware(adminrole::class);
//serviceform =>update
route::post("/serviceupdate/{id}",[adminController::class,"serviceupdate"])->name('serviceupdate')->middleware(adminrole::class);
//serviceformdeal =>page
route::get("/dealpage",[adminController::class,"dealpage"])->name('dealpage')->middleware(adminrole::class);
//serviceformdeal =>page
route::post("/dealpageform",[adminController::class,"dealpageform"])->name('dealpageform')->middleware(adminrole::class);
//serviceformdealname =>page
route::get("/dealname",[adminController::class,"dealname"])->name('dealname')->middleware(adminrole::class);
//serviceformdealname =>page
route::post("/dealnameform",[adminController::class,"dealnameform"])->name('dealnameform')->middleware(adminrole::class);


//admincontact=>fetch
route::get('/contactfetch',[adminController::class, "contactfetch"])->name('contactfetch')->middleware(adminrole::class);
//admincontact=>delete
route::get('/contactdelete/{id}',[adminController::class ,"contactdelete"])->name('contactdelete')->middleware(adminrole::class);

//admincontact=>edit
route::get('/contactedit/{id}',[adminController::class ,"contactedit"])->name('contactedit')->middleware(adminrole::class);
//admincontact=>update
route::post('/contactupdate/{id}',[adminController::class ,"contactupdate"])->name('contactupdate')->middleware(adminrole::class);

//get=> Stylish & Price

route::get('/getstylish-price/{id}',[userController::class, "getstylishprice"])->middleware(validuser::class);

//website=>contact=>page
//coctact=>page
route::get('/contact' ,[userController::class,"contact"])->name('contact')->middleware(validuser::class);
//sendforn=>contact
route::post("/contactform",[userController::class,"contactform"])->name('contactform')->middleware(validuser::class);
//website=deal=>page
//deal=>page
route::get('/deal' ,[userController::class , 'deal'])->name('deal')->middleware(validuser::class);
//deal=>pageget id
route::get('/offer/{id}' ,[userController::class , 'offer'])->name('offer')->middleware(validuser::class);
//deal=>dealsenformid
route::post('/dealformsend/{id}' ,[userController::class , 'dealformsend'])->name('dealformsend')->middleware(validuser::class);
//deal=>dealhistory
route::get('/dealhistory' ,[userController::class , 'dealhistory'])->name('dealhistory')->middleware(validuser::class);
//about=>about=>page
route::get('/about' ,[userController::class , 'about'])->name('about')->middleware(validuser::class);
//Appointment=>Appointment=>page
route::post('/appointment' ,[userController::class , 'appointment'])->name('appointment')->middleware(validuser::class) ;



//supplier=>page
route::get('/supplier',[adminController::class , "supplier"])->name('supplier')->middleware(adminrole::class);
//supplier=>insertsupplierpage
route::get('/insertsupplier',[adminController::class , "insertsupplier"])->name('insertsupplier')->middleware(adminrole::class);
//supplier=>supplierformsend
route::post('/sendform',[adminController::class , "sendform"])->name('sendform')->middleware(adminrole::class);
//supplier=>supplierdatadelete
route::get('/datadelete/{id}',[adminController::class , "datadelete"])->name('datadelete')->middleware(adminrole::class);
//supplier=>supplierdataedit
route::get('/dataedit/{id}',[adminController::class , "dataedit"])->name('dataedit')->middleware(adminrole::class);
//supplier=>supplierdataupdate
route::post('/dataupdate/{id}',[adminController::class , "dataupdate"])->name('dataupdate')->middleware(adminrole::class);

//stock=>page
route::get('/stock',[adminController::class,"stock"])->name('stock')->middleware(adminrole::class);
//insertstock=>page
route::get('/insertstock',[adminController::class,"insertstock"])->name('insertstock')->middleware(adminrole::class);
//stockform=>page
route::post('/stockform',[adminController::class,"stockform"])->name('stockform')->middleware(adminrole::class);
//stockdelete=>page
route::get('/stockdelete/{id}',[adminController::class,"stockdelete"])->name('stockdelete')->middleware(adminrole::class);
//stockedit=>page
route::get('/stockedit/{id}',[adminController::class,"stockedit"])->name('stockedit')->middleware(adminrole::class);
//stockupdate=>page
route::post('/stockupdate/{id}',[adminController::class,"stockupdate"])->name('stockupdate')->middleware(adminrole::class);

//inventory=>page
route::get('/inventory',[adminController::class , "inventory"])->name('inventory')->middleware(adminrole::class);
//inventory=>insertinventorypage
route::get('/insertinventory/{id}',[adminController::class , "insertinventory"])->name('insertinventory')->middleware(adminrole::class);
//inventory=>insertinventoryform
route::post('/inventoryform/{id}',[adminController::class , "inventoryform"])->name('inventoryform')->middleware(adminrole::class);
//inventory=>insertinventorydelete
route::get('/inventorydelete/{id}',[adminController::class , "inventorydelete"])->name('inventorydelete')->middleware(adminrole::class);
//inventory=>insertinventoryedit
route::get('/inventoryedit/{id}',[adminController::class , "inventoryedit"])->name('inventoryedit')->middleware(adminrole::class);
//inventory=>insertinventoryupdate
route::post('/inventoryupdate/{id}',[adminController::class , "inventoryupdate"])->name('inventoryupdate')->middleware(adminrole::class);


//inventory items send =>receptionist
route::get('/inventorysend/{id}',[adminController::class,'inventorysend'])->name('inventorysend')->middleware(adminrole::class);
//inventory items sendform =>inventories
route::post('/formsend/{id}',[adminController::class,'formsend'])->name('formsend')->middleware(adminrole::class);


//low stock=>automailsen=>interface
route::get('/lowstockautomail',[adminController::class,"lowstockautomail"])->name('lowstockautomail')->middleware(adminrole::class);

//ics calender download

// Route::get('/download-ics/{id}', function($id){
//     $appointment = Appointment::find($id);
//     $content = "BEGIN:VCALENDAR\nVERSION:2.0\nBEGIN:VEVENT\nSUMMARY:{$appointment->name}\nDTSTART:{$appointment->start_time}\nDTEND:{$appointment->end_time}\nEND:VEVENT\nEND:VCALENDAR";
    
//     return response($content)
//            ->header('Content-Type', 'text/calendar')
//            ->header('Content-Disposition', 'attachment; filename="appointment.ics"');
// });

route::get('/complete/{id}' , [stylishController::class , 'complete'])->name('complete')->middleware(stylishrole::class) ;

route::get('/apphistory', [adminController::class, 'apphistory'])->name('apphistory')->middleware(adminrole::class);

route::get('/itemhistory' , [recepController::class, 'itemhistory'])->name('itemhistory')->middleware(receprole::class);

route::get('/itemform/{id}' , [recepController::class , 'itemform'])->name('itemform')->middleware(receprole::class);

route::post('/sendshop/{id}' , [recepController::class , 'sendshop'])->name('sendshop')->middleware(receprole::class);

route::get('/shophistory' , [recepController::class ,'shophistory'])->name('shophistory')->middleware(receprole::class);

//send inventory into receptionist
route::get('/sendinventoryrecep' , [adminController::class, 'sendinventoryrecep'])->name('sendinventoryrecep')->middleware(adminrole::class);

//request send database for delete
route::get('/requestdelete/{id}' , [adminController::class , 'requestdelete'])->name('requestdelete')->middleware(adminrole::class);

//reception history delete
route::get('/recephistorydelete/{id}',[adminController::class,'recephistorydelete'])->name('recephistorydelete')->middleware(adminrole::class);
//shop history delete
route::get('/shophistorydelete/{id}',[recepController::class,'shophistorydelete'])->name('shophistorydelete')->middleware(receprole::class);