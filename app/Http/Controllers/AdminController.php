<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User; 

class AdminController extends Controller
{
    public function index(){

       $totalcourses = \App\Models\Course::count();
       $pendingApplications = \App\Models\CourseApplication::where('status', 'pending')->count();
        return view ('admin.dashboard', compact('totalcourses', 'pendingApplications'));
    }
}
