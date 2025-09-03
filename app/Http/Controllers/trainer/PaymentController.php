<?php

namespace App\Http\Controllers\trainer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index() 
    {
      return view('trainer.payment.list');
    }
    
    public function  add()
    {
      return view('trainer.payment.add');
    }

     
    // public function save(Request $request){
     
    //     $request->validate([
    //         'title' => 'required',
    //         'posted_by' => 'required',
    //         'date' => 'required', 
    //         'description' => 'required', 
    //         'image' => 'required|mimes:jpg,png,jpeg,webp',
    //     ]);
    //     $slug = Str::slug($request->title);
        
    //     $filename='';
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('Y-m-d-his').'_'.$file->getClientOriginalName();
    //         $file->move(public_path('uploads/blog/'),$filename);
    //     }
    //     $blog = new Blog();
    //     $blog->title = $request->title;
    //     $blog->posted_by = $request->posted_by; 
    //     $blog->description = $request->description;
    //     $blog->date = $request->date;
    //     $blog->slug = $slug;
    //     $blog->image = $filename;
    //     $blog->created_at = Carbon::now('Asia/Kolkata');
    //     $blog->updated_at = Carbon::now('Asia/Kolkata');
    //     $blog->save();

    //     return redirect()->to('admin/blogs')->with('success', 'Blog Add successfully!');  
    // }
    
    // public function delete($id){
    //     $blog = Blog::findOrFail($id);
    //     $imagePath = public_path('uploads/blog/' . $blog->image);
    //     if ($blog->image && File::exists($imagePath)) {
    //         File::delete($imagePath);
    //     }
    //     $blog->delete();
    //     return back()->with('success','Blog Deleted Successfully!.');
    // }
    
    // public function edit($id){
    //     $blog = Blog::findOrFail($id);
    //     return view('admin.blog.edit',compact('blog'));
    // } 
    // public function update(Request $request){
    //     $request->validate([
    //         'title' => 'required',
    //         'posted_by' => 'required',
    //         'date' => 'required',
    //         'description' => 'required',
    //         'image' => 'mimes:jpg,png,jpeg,webp',
    //     ]);
    //     $blog = Blog::findOrFail($request->id);
    //     $filename=$blog->image;
    //     $slug = Str::slug($request->title);
    //     if($request->hasFile('image')){
    //         $file=$request->file('image');
    //         $filename=date('Y-m-d-his').'_'.$file->getClientOriginalName(); 
    //         $file->move(public_path('uploads/blog/'),$filename);
    //     }
    //     $blog->title = $request->title;
    //     $blog->posted_by = $request->posted_by; 
    //     $blog->slug = $slug; 
    //     $blog->description = $request->description;
    //     $blog->status = $request->status;
    //     $blog->date = $request->date;
    //     $blog->image = $filename;
    //     $blog->update();

    //     return redirect()->to('admin/blogs')->with('success', 'Blog Updated successfully!');
    // }
}






