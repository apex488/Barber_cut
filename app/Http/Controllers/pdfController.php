<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\deal_history;
use Illuminate\Support\Facades\Auth;
class pdfController extends Controller
{
    function pdf($id){
         $result=deal_history::with('deal')->where('user_id', Auth::id())->where('id' ,$id)->first();

         $data=[
            'title'=>'Deal Invoice',
            'date'=>date('d/m/y'),
            'result'=>$result,
         ];


    $pdf = Pdf::loadView('user.bill', $data);
    return $pdf->download('Invoice.pdf');
    }


function cancel($id){

    $deal = deal_history::find($id);

    if (!$deal) {
        return redirect()->back()->with('error', 'Deal not found.');
    }


    if ($deal->user_id != Auth::id()) {
        return redirect()->back()->with('error', 'Unauthorized action.');
    }


    $deal->delete();

    return redirect()->back()->with('success', 'Deal canceled successfully.');
}
}
