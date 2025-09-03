<?php

namespace App\Http\Controllers\trainer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonials;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;


class DietController extends Controller
{
    public function index(){
      
        return view('trainer.diet.list');
    }

    public function add(){
        return view('trainer.diet.add');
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
    //         $file->move(public_path('uploads/testimonials/'),$filename);
    //     }
    //     $testimonials = new Testimonials();
    //     $testimonials->name = $request->name;
    //     $testimonials->designation = $request->designation;
    //     $testimonials->description = $request->description;
    //     $testimonials->image = $filename;
    //     $testimonials->created_at = Carbon::now('Asia/Kolkata');
    //     $testimonials->save();

    //     return redirect()->to('admin/testimonials')->with('success', 'Testimonials Add successfully!');
    // }

    // public function delete($id){

    //     $testimonials = Testimonials::findOrFail($id);
    //     $imagePath = public_path('uploads/testimonials/' . $testimonials->image);
    //     if ($testimonials->image && File::exists($imagePath)) {
    //         File::delete($imagePath);      
    //     }
    //     $testimonials->delete();
    //     return back()->with('success','Testimonials Deleted Successfully!.');
    // }

    // public function edit($id){
    //     $testimonials = Testimonials::findOrFail($id);
    //     return view('admin.testimonials.edit',compact('testimonials'));
    // }

    // public function update(Request $request){
    //     $request->validate([
    //         'name' => 'required',
    //         'designation' => 'required',
    //         'image' => 'mimes:jpg,png,jpeg,webp',
    //         'description' => 'required',
    //     ]);
    //     $testimonials = Testimonials::findOrFail($request->id);
    //     $filename=$testimonials->image;
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('Y-m-d-his').'_'.$file->getClientOriginalName();
    //         $file->move(public_path('uploads/testimonials/'),$filename);
    //     }
    //     $testimonials->name = $request->name;
    //     $testimonials->designation = $request->designation;
    //     $testimonials->description = $request->description;
    //     $testimonials->status = $request->status;
    //     $testimonials->image = $filename;
    //     $testimonials->update();

    //     return redirect()->to('admin/testimonials')->with('success', 'Testimonials Updated successfully!');
    // }
}
