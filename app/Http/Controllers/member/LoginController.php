<?php

namespace App\Http\Controllers\member; 
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Session;
use App\Models\member;
use App\Models\User;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;



class LoginController extends Controller
{
    public function index(){
        return view('member.login');
    } 

    public function login()
    {
        
        $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required|min:6',
        ]);

        
        $member= Tutor::where('email', $request->email)->first();

        if (!$tutor) {
            return back()->with('error', 'User not found.');
        }

        if ($tutor->verify !== 'Approved') {
            return back()->with('error', 'Your account has not been approved by admin yet.');
        }

        if (Hash::check($request->password, $member->password)) {          
            session([
                'tutor_id' => $tutor->id,
                'tutor_name' => $tutor->name,
                'tutor_email' => $tutor->email,
            ]);
            return redirect()->to('member/dashboard');
        } else {
            return back()->with('error', 'Password does not match.');
        }
    }

    public function dashboard(){   
        return view('member.dashboard');
    }


    public function change(){
        return view('member.change_password');
    }

     public function settings(){
        return view('member.settings');
    }

}
