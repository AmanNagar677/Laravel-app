<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function user(){
        // return"aman nagar";
        //call view from controller
        return view('home');
    }
    function getusername($name){
        return"aman nagar".$name;
    }
}
