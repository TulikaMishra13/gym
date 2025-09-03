<?php

namespace App\Http\Controllers\trainer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Str;
use App\Models\Event;

class AttendenceController extends Controller
{
    public function index(){
        return view('trainer.attendence.list');
    }
    public function add(){
        return view('trainer.attendence.add');
    }
    public function member(){
        return view('trainer.attendence.member');
    }

    // public function save(Request $request){
     
    //     $request->validate([
    //         'name' => 'required',
    //         'time' => 'required',
    //         'date' => 'required', 
    //         'address' => 'required', 
    //         'description' => 'required', 
    //         'image' => 'required|mimes:jpg,png,jpeg,webp',
    //     ]);
    //     $slug = Str::slug($request->name);
        
    //     $filename='';
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('Y-m-d-his').'_'.$file->getClientOriginalName();
    //         $file->move(public_path('uploads/event/'),$filename);
    //     }
    //     $event = new Event();
    //     $event->name = $request->name;
    //     $event->time = $request->time; 
    //     $event->address = $request->address; 
    //     $event->description = $request->description;
    //     $event->date = $request->date;
    //     $event->slug = $slug;
    //     $event->image = $filename;
    //     $event->created_at = Carbon::now('Asia/Kolkata');
    //     $event->updated_at = Carbon::now('Asia/Kolkata');
    //     $event->save();

    //     return redirect()->to('admin/event')->with('success', 'Event Add successfully!');  
    // }

    // public function delete($id){
    //     $event = Event::findOrFail($id);
    //     $imagePath = public_path('uploads/event/' . $event->image);
    //     if ($event->image && File::exists($imagePath)) {
    //         File::delete($imagePath);
    //     }
    //     $event->delete();
    //     return back()->with('success','Event Deleted Successfully!.');
    // }
    
    // public function edit($id){
    //     $event = Event::findOrFail($id);
    //     return view('admin.event.edit',compact('event'));
    // } 
    // public function update(Request $request){
     
    //     $request->validate([
    //         'name' => 'required',
    //         'time' => 'required',
    //         'date' => 'required', 
    //         'address' => 'required', 
    //         'description' => 'required', 
    //         'image' => 'mimes:jpg,png,jpeg,webp',
    //     ]);
    //     $slug = Str::slug($request->name);
    //     $event=Event::where('id',$request->id)->first();
    //     $filename=$event->image;
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('Y-m-d-his').'_'.$file->getClientOriginalName();
    //         $file->move(public_path('uploads/event/'),$filename);
    //     }
    //     $event->name = $request->name;
    //     $event->time = $request->time; 
    //     $event->address = $request->address; 
    //     $event->description = $request->description;
    //     $event->date = $request->date;
    //     $event->status = $request->status;
    //     $event->slug = $slug;
    //     $event->image = $filename;
    //     $event->updated_at = Carbon::now('Asia/Kolkata');
    //     $event->update();

    //     return redirect()->to('admin/event')->with('success', 'Event Add successfully!');  
    // }
}
