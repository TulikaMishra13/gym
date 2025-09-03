<?php

namespace App\Http\Controllers\trainer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    public function index(){
        return view('trainer.workout.list');
    }
      public function add(){
        return view('trainer.workout.add');
    }
}