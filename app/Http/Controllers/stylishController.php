<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class stylishController extends Controller
{
    function stylish(){
        return view('stylish.stylish');
    }
}
