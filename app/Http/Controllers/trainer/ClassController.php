<?php

namespace App\Http\Controllers\trainer;

use App\Http\Controllers\Controller;
use App\Mail\TutorApprovel;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class ClassController extends Controller
{
    public function index(){
        return view('trainer.class.list');
    }
    public function add(){
        return view('trainer.class.add');
    }
    // public function save(Request $request){

    //     $request->validate([
    //         'name' => 'required',
    //         'designation' => 'required',
    //         'image' => 'required|mimes:jpg,png,jpeg,webp',
    //         'description' => 'required',
    //     ]);
    //     $filename='';
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('Y-m-d-his').'_'.$file->getClientOriginalName();
    //         $file->move(public_path('uploads/teacher/'),$filename);
    //     }
    //     $teacher = new Tutor();
    //     $teacher->name = $request->name;
    //     $teacher->designation = $request->designation;
    //     $teacher->description = $request->description;
    //     $teacher->image = $filename;
    //     $teacher->created_at = Carbon::now('Asia/Kolkata');
    //     $teacher->save();

    //     return redirect()->to('admin/teacher')->with('success', 'Tutor Add successfully!');
    // }

    // public function delete($id){

    //     $teacher = Tutor::findOrFail($id);
    //     $imagePath = public_path('uploads/teacher/' . $teacher->image);
    //     if ($teacher->image && File::exists($imagePath)) {
    //         File::delete($imagePath);      
    //     }
    //     $teacher->delete();
    //     return back()->with('success','Tutor Deleted Successfully!.');
    // }

    // public function edit($id){
    //     $teacher = Tutor::findOrFail($id);
    //     return view('admin.teacher.edit',compact('teacher'));
    // }

    // public function update(Request $request){
    //     $request->validate([
    //         'name' => 'required',
    //         'designation' => 'required',
    //         'image' => 'mimes:jpg,png,jpeg,webp',
    //         'description' => 'required',
    //     ]);
    //     $teacher = Tutor::findOrFail($request->id);
    //     $filename=$teacher->image;
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('Y-m-d-his').'_'.$file->getClientOriginalName();
    //         $file->move(public_path('uploads/teacher/'),$filename);
    //     }
    //     $teacher->name = $request->name;
    //     $teacher->designation = $request->designation;
    //     $teacher->description = $request->description;
    //     $teacher->status = $request->status;
    //     $teacher->image = $filename;
    //     $teacher->update();

    //     return redirect()->to('admin/teacher')->with('success', 'Tutor Updated successfully!');
    // }

    // public function approved($id){
    //     $teacher=Tutor::where('id',$id)->first();
    //     $teacher->verify = 'Approved';
    //     $teacher->update();
    //     $data=$teacher->name;
    //     Mail::to($teacher->email)->send(new TutorApprovel($data));

    //     $teacher->notifications()->create([
    //         'message' => 'Your account has been approved by Admin. You can now access all features.',
    //     ]);
    //     return back()->with('success','Tutor Approved Successfully!.');
    // }
    // public function reject($id){
    //     $teacher=Tutor::where('id',$id)->first();
    //     $teacher->verify = 'Rejected';
    //     $teacher->update();
    //     return back()->with('success','Tutor Rejected Successfully!.');
    // }
}
