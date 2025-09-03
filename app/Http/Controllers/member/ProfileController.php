<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\Models\member;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        // $id=session('tutor_id');
        // $member = Tutor::findOrFail($id);
        // // dd($id);
        return view('member.profile');
    }

    public function edit(){
       
        return view('member.edit-profile');
    }

    // public function update(Request $request)
    // {
    //     $member = Tutor::findOrFail($request->id);

    //     $request->validate([
    //         'name' => 'required|string|max:100',
    //         'email' => 'required|email|unique:tbl_tutor,email,' . $request->id,
    //         'phone' => 'nullable|digits:10',
    //         'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    //     ]);

    //     $member->name = $request->name;
    //     $member->email = $request->email;
    //     $member->phone = $request->phone;

    //     if ($request->hasFile('profile_picture')) {
    //         if ($member->profile_picture && file_exists(public_path('uploads/member/' . $member->profile_picture))) {
    //             unlink(public_path('uploads/member/' . $member->profile_picture));
    //         }
    //         $file = $request->file('profile_picture');
    //         $filename = time() . '.' . $file->getClientOriginalExtension();
    //         $file->move(public_path('uploads/member'), $filename);
    //         $member->profile_picture = $filename;
    //     }

    //     $member->save();

    //     return redirect()->to('member/profile')->with('success', 'Profile updated successfully!');
    // }
}
