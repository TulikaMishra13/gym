<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
     public function login(){
        return view('admin.admin');
    }
     public function settings(){
        return view('admin.settings');
    }
}
