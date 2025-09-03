<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\Mail\DietApprovel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DietController extends Controller
{
    public function index()
    {
        return view('member.diet.list');
    }

    // public function approved($id){
    //     $user=User::where('id',$id)->first();
    //     $user->verify = 'Approved';
    //     $user->update();
    //     $data=$user->name;
    //     Mail::to($user->email)->send(new StudentApprovel($data));

    //     return back()->with('success','Student Approved Successfully!.');
    // }
    // public function reject($id){
    //     $user=User::where('id',$id)->first();
    //     $user->verify = 'Rejected';
    //     $user->update();
    //     return back()->with('success','Student Rejected Successfully!.');
    // }
}
