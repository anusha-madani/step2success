<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course; 

class PurchaseController extends Controller
{
    public function purchaseCourse(Request $request, $courseId)
{
    $course = Course::findOrFail($courseId);
    $user = auth()->user();

    // --- Validation 1: Check if User is Logged In ---
    // (Middleware 'auth' ye kaam asani se kar deta hai, lekin manually bhi check kar sakte hain)
    if (!$user) {
        return redirect()->route('login')->with('error', 'Please login to purchase this course.');
    }

    // --- Validation 2: Check if Already Purchased ---
    if ($user->courses()->where('course_id', $courseId)->exists()) {
        return redirect()->back()->with('info', 'You already own this course!');
    }

    // --- Validation 3: Check Credits Balance ---
    if ($user->credits < $course->price_credits) {
        return redirect()->back()->with('error', 'Inadequate credits! Please top up your account.');
    }

    // --- All Validations Passed: Process Purchase ---
    
    // 1. Deduct credits from user
    $user->decrement('credits', $course->price_credits);

    // 2. Attach course to user (Pivot table: course_user)
    $user->courses()->attach($courseId);

    return redirect()->back()->with('success', 'Course unlocked successfully!');
}

public function myCourses()
{
    $purchasedCourses = auth()->user()->courses; 

    return view('student.my-courses', compact('purchasedCourses'));
}
}
