<?php

namespace App\Http\Controllers\trainer;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;
class LoginController extends Controller
{
    public function login(){
        return view('trainer.login');
    }
 



}
