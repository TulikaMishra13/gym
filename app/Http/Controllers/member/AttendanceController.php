<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\Models\member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

use Illuminate\Support\Facades\DB;
class AttendanceController extends Controller
{
    public function index(){
      
        return view('member.attendance.list');
    }
     public function notification(){
      
        return view('member.notifications');
    }

    // public function notification()
    // {
        
    //     if (session('member_id')) { 
    //         $member = member::find(session('member_id')); 
    //         $notifications = $member ? $member->notifications : collect(); 
    //     }          
    //     else { 
    //         $notifications = Auth::user()->notifications ?? collect(); 
    //     }

    //     return view('member.notifications', compact('notifications')); 
    // }

    // public function markAsRead($id)
    // {
    //     $notification = DatabaseNotification::findOrFail($id);
    //     $notification->markAsRead(); 

    //     return back()->with('success', 'Notification marked as read!'); 
    // }

    // public function markAllAsRead()
    // {
    //     if (Auth::guard('admin')->check()) {
    //         Auth::guard('admin')->user()->unreadNotifications->markAsRead();
    //     }
    //     elseif (session('member_id')) {
    //         $member = member::find(session('member_id'));
    //         if ($member) {
    //             $member->unreadNotifications->markAsRead();
    //         }
    //     }
    //     elseif (Auth::check()) {
    //         Auth::user()->unreadNotifications->markAsRead();
    //     }
    //     return back()->with('success', 'All notifications marked as read!');
    // }
}
