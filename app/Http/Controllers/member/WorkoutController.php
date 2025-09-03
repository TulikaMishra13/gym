<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class WorkoutController extends Controller
{

    public function index()
    {

        return view('member.workout.list');
    }


    
    // public function add(){
    //     return view('member.availability.add');
    // }

    // public function save(Request $request)
    // {
    //     $request->validate([
    //         'date' => 'required|date',
    //         'start_time' => 'required',
    //         'end_time' => 'required',
    //     ]);
    //     $member_id=session('member_id');

    //         $avail=new Availability();
    //         $avail->member_id = $member_id;
    //         $avail->date = $request->date;
    //         $avail->start_time = $request->start_time;
    //         $avail->end_time = $request->end_time;
    //         $avail->created_at = Carbon::now('Asia/Kolkata');
    //         $avail->updated_at = Carbon::now('Asia/Kolkata');
    //         $avail->save();
    //     return redirect()->to('member/availability')->with('success', 'Availability Add successfully!');  
    // }

    // public function delete($id){
    //     $blog = Availability::findOrFail($id);
    //     $blog->delete();
    //     return back()->with('success','Availability Deleted Successfully!.');
    // }

    // public function edit($id){
    //     $availability = Availability::findOrFail($id);
    //     return view('member.availability.edit',compact('availability'));
    // } 
    // public function update(Request $request)
    // {
    //     $request->validate([
    //         'date' => 'required|date',
    //         'start_time' => 'required',
    //         'end_time' => 'required',
    //     ]);

    //         $avail=Availability::findOrFail($request->id);
    //         $avail->member_id = $avail->member_id;
    //         $avail->date = $request->date;
    //         $avail->start_time = $request->start_time;
    //         $avail->end_time = $request->end_time;
    //         $avail->updated_at = Carbon::now('Asia/Kolkata');
    //         $avail->update();
    //     return redirect()->to('member/availability')->with('success', 'Availability updated successfully!');  
    // }

    // public function getmemberAvailability($memberId)
    // {
    //     $slots = DB::table('member_availability')
    //         ->where('member_id', $memberId)
    //         ->select('id', 'date', 'start_time', 'end_time', 'is_booked')
    //         ->get();

    //     $events = [];

    //     foreach ($slots as $slot) {
    //         $events[] = [
    //             'id'    => $slot->id,
    //             'title' => $slot->is_booked ? 'Booked' : 'Available',
    //             'start' => $slot->date . 'T' . $slot->start_time,
    //             'end'   => $slot->date . 'T' . $slot->end_time,
    //             'color' => $slot->is_booked ? '#ff4d4d' : '#28a745'  // 🔴 लाल = booked, 🟢 हरा = available
    //         ];
    //     }

    //     return response()->json($events);
    // }

   

}
