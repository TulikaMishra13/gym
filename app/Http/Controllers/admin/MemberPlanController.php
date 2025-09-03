<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MemberPlanController extends Controller
{
       public function list(){
        return view('admin.plan.list');
    }
     public function Add(){
        return view('admin.plan.add');
    }
   
}
