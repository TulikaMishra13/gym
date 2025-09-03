<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\OtherController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [IndexController::class, 'index']);
Route::get('/about-us', [OtherController::class, 'aboutUs']);
Route::get('/classes', [OtherController::class, 'classes']);
Route::get('/services', [OtherController::class, 'services']);
Route::get('/team', [OtherController::class, 'teams']);
Route::get('/contact', [OtherController::class, 'contact']);


// admin
Route::get('admin', [App\Http\Controllers\admin\AdminController::class, 'login']);
Route::get('admin/profile', [App\Http\Controllers\admin\ProfileController::class, 'profile']);
Route::get('admin/profile/edit', [App\Http\Controllers\admin\ProfileController::class, 'edit']);

Route::get('admin/dashboard', [App\Http\Controllers\admin\DashboardController::class, 'dashboard']);
Route::get('admin/list', [App\Http\Controllers\Admin\MemberListController::class, 'Member']);
Route::get('admin/members/add', [App\Http\Controllers\admin\MemberListController::class, 'Add']);
Route::get('admin/plan/list', [App\Http\Controllers\admin\MemberPlanController::class, 'list']);
Route::get('admin/plan/add', [App\Http\Controllers\admin\MemberPlanController::class, 'Add']);
Route::get('admin/trainer/list', [App\Http\Controllers\admin\TrainerController::class, 'list']);
Route::get('admin/trainer/add', [App\Http\Controllers\admin\TrainerController::class, 'Add']);

Route::get('admin/class/list', [App\Http\Controllers\admin\ClassController::class, 'list']);
Route::get('admin/class/add', [App\Http\Controllers\admin\ClassController::class, 'add']);
Route::get('admin/diet/list', [App\Http\Controllers\admin\DietController::class, 'list']);
Route::get('admin/diet/add',[App\Http\Controllers\admin\DietController::class, 'add']);

Route::get('admin/diet/list',[App\Http\Controllers\admin\DietController::class, 'list']);
Route::get('admin/dirt/add', [App\Http\Controllers\admin\DietController::class, 'add']);

Route::get('admin/diet/workout',[App\Http\Controllers\admin\DietController::class, 'worklist']);
Route::get('admin/diet/addworkout', [App\Http\Controllers\admin\DietController::class, 'addwork']);

Route::get('admin/payments/list',[App\Http\Controllers\admin\PaymentController::class, 'payment']);

Route::get('admin/attendence/list', [App\Http\Controllers\admin\AttendenceController::class, 'attendence']);

// member Routes//
     Route::get('member',[App\Http\Controllers\member\LoginController::class,'index']);
    // Route::post('member/login',[App\Http\Controllers\member\LoginController::class,'login']);
        Route::get('member/logout',[App\Http\Controllers\member\LoginController::class,'logout']);
        Route::get('member/dashboard',[App\Http\Controllers\member\LoginController::class,'dashboard']);
        Route::get('member/change',[App\Http\Controllers\member\LoginController::class,'change']);
        Route::post('member/changePassword',[App\Http\Controllers\member\LoginController::class,'changePassword']);
        Route::get('member/settings',[App\Http\Controllers\member\LoginController::class,'settings']);
 
        Route::get('member/list',[App\Http\Controllers\member\MembershipController::class,'index']);
        Route::get('member/course/add', [App\Http\Controllers\member\MembershipController::class, 'add']);
        Route::post('member/course/save', [App\Http\Controllers\member\MembershipController::class, 'save']);
        Route::get('member/course/delete/{id}', [App\Http\Controllers\member\MembershipController::class, 'delete']);
        Route::get('member/course/edit/{id}', [App\Http\Controllers\member\MembershipController::class, 'edit']);
        Route::post('member/course/update', [App\Http\Controllers\member\MembershipController::class, 'update']);
 
        Route::get('member/diet', [App\Http\Controllers\member\dietController::class, 'index']);
        Route::post('member/diet/verify/{id}', [App\Http\Controllers\member\dietController::class, 'approved']);
        Route::post('member/diet/reject/{id}', [App\Http\Controllers\member\dietController::class, 'reject']);
 
 
        Route::get('member/profile', [App\Http\Controllers\member\ProfileController::class, 'index']);
        Route::get('member/profile/edit', [App\Http\Controllers\member\ProfileController::class, 'edit']);
        Route::post('member/profile/update', [App\Http\Controllers\member\ProfileController::class, 'update']);
    
        Route::get('member/attendance', [App\Http\Controllers\member\AttendanceController::class, 'index']);

        Route::get('member/payment', [App\Http\Controllers\member\PaymentController::class, 'index']);
 
        Route::get('member/workout', [App\Http\Controllers\member\WorkoutController::class, 'index']);
        Route::get('member/workout/add', [App\Http\Controllers\member\WorkoutController::class, 'add']);
        // Route::post('member/workout/save', [App\Http\Controllers\member\WorkoutController::class, 'save']);
        // Route::get('member/workout/delete/{id}', [App\Http\Controllers\member\WorkoutController::class, 'delete']);
        // Route::get('member/workout/edit/{id}', [App\Http\Controllers\member\WorkoutController::class, 'edit']);
        // Route::post('member/workout/update', [App\Http\Controllers\member\WorkoutController::class, 'update']);
 
        Route::get('member/notifications',[App\Http\Controllers\member\AttendanceController::class,'notification']);
        Route::patch('member/notifications/{id}', [App\Http\Controllers\member\AttendanceController::class, 'markAsRead']);
 
        Route::patch('member/notifications/read-all', [App\Http\Controllers\member\AttendanceControllerr::class, 'markAllAsRead']);
   
//Trainer Routes//
      Route::get('trainer/login', [App\Http\Controllers\trainer\LoginController::class,'login']);
 
    // Route::middleware(['auth' => 'trainer'])->group(function(){
        Route::get('trainer/dashboard',[App\Http\Controllers\trainer\DashboardController::class,'index']);
        // Route::get('trainer/logout', action: [App\Http\Controllers\trainer\LoginController::class,'logout']);
        // Route::get('trainer/change-password', [App\Http\Controllers\trainer\LoginController::class, 'change']);
        // Route::post('trainer/change-password/save', [App\Http\Controllers\trainer\LoginController::class, 'changePassword']);
 
        Route::get('trainer/payment', [App\Http\Controllers\trainer\PaymentController::class, 'index']);
        Route::get('trainer/payment/add', [App\Http\Controllers\trainer\PaymentController::class, 'add']);
        // Route::post('trainer/payment/save', [App\Http\Controllers\trainer\PaymentController::class, 'save']);
        // Route::get('trainer/payment/delete/{id}', [App\Http\Controllers\trainer\PaymentController::class, 'delete']);
        // Route::get('trainer/payment/edit/{id}', [App\Http\Controllers\trainer\PaymentController::class, 'edit']);
        // Route::post('trainer/payment/update', [App\Http\Controllers\trainer\PaymentController::class, 'update']);
 
        Route::get('trainer/diet', [App\Http\Controllers\trainer\DietController::class, 'index']);
        Route::get('trainer/diet/add', [App\Http\Controllers\trainer\DietController::class, 'add']);
        // Route::post('trainer/testimonials/save', [App\Http\Controllers\trainer\TestimonialsController::class, 'save']);
        // Route::get('trainer/testimonials/delete/{id}', [App\Http\Controllers\trainer\TestimonialsController::class, 'delete']);
        // Route::get('trainer/testimonials/edit/{id}', [App\Http\Controllers\trainer\TestimonialsController::class, 'edit']);
        // Route::post('trainer/testimonials/update', [App\Http\Controllers\trainer\TestimonialsController::class, 'update']);
 
 
        Route::get('trainer/contact', [App\Http\Controllers\trainer\ContactController::class, 'index']);
        Route::get('trainer/contact/delete/{id}', [App\Http\Controllers\trainer\ContactController::class, 'delete']);
 
        Route::get('trainer/memberlist', [App\Http\Controllers\trainer\CourseController::class, 'index']);
        // Route::get('trainer/course/add', [App\Http\Controllers\trainer\CourseController::class, 'add']);
        // Route::post('trainer/course/save', [App\Http\Controllers\trainer\CourseController::class, 'save']);
        // Route::get('trainer/course/delete/{id}', [App\Http\Controllers\trainer\CourseController::class, 'delete']);
        // Route::get('trainer/course/edit/{id}', [App\Http\Controllers\trainer\CourseController::class, 'edit']);
        // Route::post('trainer/course/update', [App\Http\Controllers\trainer\CourseController::class, 'update']);
 
        Route::get('trainer/class', [App\Http\Controllers\trainer\ClassController::class, 'index']);
        Route::get('trainer/class/add', [App\Http\Controllers\trainer\ClassController::class, 'add']);
        // Route::post('trainer/class/save', [App\Http\Controllers\trainer\ClassController::class, 'save']);
        // Route::get('trainer/class/delete/{id}', [App\Http\Controllers\trainer\ClassController::class, 'delete']);
        // Route::get('trainer/class/edit/{id}', [App\Http\Controllers\trainer\ClassController::class, 'edit']);
        // Route::post('trainer/class/update', [App\Http\Controllers\trainer\ClassController::class, 'update']);
 
 
        Route::get('trainer/attendence/member', [App\Http\Controllers\trainer\AttendenceController::class, 'member']);
        Route::get('trainer/attendence', [App\Http\Controllers\trainer\AttendenceController::class, 'index']);
        Route::get('trainer/attendence/add', [App\Http\Controllers\trainer\AttendenceController::class, 'add']);
        // Route::get('trainer/event/delete/{id}', [App\Http\Controllers\trainer\AttendenceController::class, 'delete']);
        // Route::get('trainer/event/edit/{id}', [App\Http\Controllers\trainer\AttendenceController::class, 'edit']);
        // Route::post('trainer/event/update', [App\Http\Controllers\trainer\AttendenceController::class, 'update']);

        Route::get('trainer/profile',[App\Http\Controllers\trainer\ProfileController::class,'index']);
        Route::post('trainer/profile/update',[App\Http\Controllers\trainer\ProfileController::class,'update']);
 
        Route::get('trainer/workout',[App\Http\Controllers\trainer\WorkoutController::class,'index']);
        Route::get('trainer/workout/add',[App\Http\Controllers\trainer\WorkoutController::class,'add']);
 
 
        Route::get('trainer/session',[App\Http\Controllers\trainer\SessionController::class,'index']);
        Route::get('trainer/notification',[App\Http\Controllers\trainer\SessionController::class,'notification']);
        Route::patch('trainer/notifications/{id}', [App\Http\Controllers\trainer\SessionController::class, 'markAsRead'])->name('notifications.read');
 
        Route::patch('trainer/notifications/read-all', [App\Http\Controllers\trainer\SessionController::class, 'markAllAsRead'])->name('notifications.readAll');
 
    // });
 