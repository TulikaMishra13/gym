<?php

namespace App\Http\Controllers\trainer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(){
      
        return view('trainer.profile');
    }
    // public function update(Request $request){
    //     $request->validate([
    //         'name' => 'required',
    //         'email' => 'required',
    //         'image' => 'mimes:jpg,png',
    //     ]);
    //     $user=Auth::user()->id;
    //     $data=User::where('id',$user)->first();
    //     $filename=$data->image;
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('d-m-y-his').'_'.$file->getClientOriginalName();
    //         $file->move(public_path('uploads/profile'),$filename);
    //     }
    //     $data->name = $request->name;
    //     $data->email = $request->email;
    //     $data->image = $filename;
    //     $data->update();
    //     return redirect()->back()->with('success','Profile updated Successfully!');

    // }
}
