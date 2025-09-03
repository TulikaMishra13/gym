<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact; 

class ContactController extends Controller  
{
    public function index(Request $request){
        $query=Contact::query();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%"); 
        }
        $contacts = $query->paginate(5);
        return view('admin.contact.list',compact('contacts'));
    }
    
    public function delete($id){
        $data=Contact::findOrFail($id);
        $data->delete();
        return back()->with('success','Contact Deleted Successfully!.');
    }
}
