<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    /**
     * Form se aaya hua data DATABASE mein save karne ke liye
     */
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required',
        'level' => 'required|in:basic,advanced',
        'price_credits' => 'required|numeric',
        'course_file' => 'nullable|mimes:pdf,mp4,zip|max:20480',
        // Advanced Model ke optional fields (Basic courses par koi asar nahi)
        'thumbnail' => 'nullable|image|max:4096',
        'instructor' => 'nullable|string|max:255',
        'duration' => 'nullable|string|max:100',
        'category' => 'nullable|string|max:100',
        'fee' => 'nullable|numeric|min:0',
        'enrollment_status' => 'nullable|in:open,closed',
        'is_featured' => 'nullable|boolean',
    ]);

    $filePath = null;
    if ($request->hasFile('course_file')) {
        $filePath = $request->file('course_file')->store('uploads/courses', 'public');
    }

    $thumbnailPath = null;
    if ($request->hasFile('thumbnail')) {
        $thumbnailPath = $request->file('thumbnail')->store('uploads/thumbnails', 'public');
    }

    Course::create([
        'title' => $request->title,
        'description' => $request->description,
        'level' => $request->level,
        'price_credits' => $request->price_credits,
        'file_path' => $filePath,
        'thumbnail' => $thumbnailPath,
        'instructor' => $request->instructor,
        'duration' => $request->duration,
        'category' => $request->category,
        'fee' => $request->fee,
        'enrollment_status' => $request->enrollment_status ?? 'open',
        'is_featured' => $request->boolean('is_featured'),
    ]);

    return redirect()->route('admin.courses.index')->with('success', 'Course added successfully!');
}
    


public function update(Request $request, $id)
{
    $request->validate([
    'title' => 'required|string|max:255',
    'description' => 'required',
    'level' => 'required|in:basic,advanced',
    'price_credits' => 'required|numeric',
    'course_file' => 'nullable|mimes:pdf,mp4,zip|max:20480',
    // Advanced Model ke optional fields
    'thumbnail' => 'nullable|image|max:4096',
    'instructor' => 'nullable|string|max:255',
    'duration' => 'nullable|string|max:100',
    'category' => 'nullable|string|max:100',
    'fee' => 'nullable|numeric|min:0',
    'enrollment_status' => 'nullable|in:open,closed',
    'is_featured' => 'nullable|boolean',
]);

    // 2. Find and Update
    $course = Course::findOrFail($id);

    $data = [
        'title' => $request->title,
        'description' => $request->description,
        'level' => $request->level,
        'price_credits' => $request->price_credits,
    ];

    // Advanced fields sirf tab update hon jab request mein bheje gaye hon
    foreach (['instructor', 'duration', 'category', 'fee', 'enrollment_status'] as $field) {
        if ($request->has($field)) {
            $data[$field] = $request->input($field);
        }
    }
    if ($request->has('is_featured')) {
        $data['is_featured'] = $request->boolean('is_featured');
    }
    if ($request->hasFile('thumbnail')) {
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }
        $data['thumbnail'] = $request->file('thumbnail')->store('uploads/thumbnails', 'public');
    }

    $course->update($data);

    // 3. Redirect back with success message
    return redirect()->back()->with('success', 'Course details updated successfully!');
}




    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        if ($course->file_path) {
            Storage::disk('public')->delete($course->file_path);
        }

        $course->delete();
        return redirect()->back()->with('success', 'Course and associated files deleted!');
    }



    


// Basic Model courses - existing UI aur unlock flow, sirf basic courses
// Advanced Model courses - sirf catalog view, enrollment request only
public function advancedCourses()
{
    $courses = \App\Models\Course::where('level', 'advanced')
        ->orderByDesc('is_featured')
        ->get();

    $myApplications = [];
    if (Auth::check()) {
        $myApplications = \App\Models\CourseApplication::where('user_id', Auth::id())
            ->whereIn('course_id', $courses->pluck('id'))
            ->latest()
            ->get()
            ->keyBy('course_id');
    }

    return view('courses-advanced', compact('courses', 'myApplications'));
}
    // ==========================================
    // STUDENT SIDE LOGIC (CREDITS & LOCKING)
    // ==========================================

    // Courses Dashboard for Students
   // 1. Landing Page (Models Selection)
public function studentIndex()
{
    return view('courses-landing');
}

// 2. Basic Model Courses Page (courses.blade.php)
public function basicCourses()
{
    $user = Auth::user();
    $courses = \App\Models\Course::where('level', 'basic')->get();

    // Unlock aur Complete courses tracking logic
    $unlockedCourseIds = $user ? $user->courses()->pluck('courses.id')->toArray() : [];
    $completedCourseIds = $user ? $user->courses()->wherePivot('is_completed', 1)->pluck('courses.id')->toArray() : [];

    return view('courses', compact('courses', 'unlockedCourseIds', 'completedCourseIds'));
}
    // Course Unlock Logic (-10 Credits)
    public function unlockCourse(Request $request, $id)
    {
        $user = Auth::user();
        $course = Course::findOrFail($id);

        if (!$user) {
            return redirect()->back()->with('error', 'Please login first.');
        }

        // Check if already unlocked
        if ($user->courses()->where('course_id', $id)->exists()) {
            return redirect()->back()->with('error', 'You have already unlocked this course!');
        }

        // Check Credits (Requires at least 10 credits)
        if ($user->credits < 10) {
            return redirect()->back()->with('error', 'You do not have sufficient credits!');
        }

        // Deduct 10 Credits & Save
        $user->credits -= 10;
        $user->save();

        // Attach course to user in pivot table (is_completed = false)
        $user->courses()->attach($course->id, ['is_completed' => false]);

        return redirect()->back()->with('success', 'Course unlocked successfully!!');
    }



public function completeTest(Request $request, $id)
{
    // Logged in user ki ID dynamic lein ya Auth ID fallback use karein
    $userId = Auth::id() ?? auth()->user()->id;

    if ($userId) {
        // 1. Direct SQL Query se DB mein credits 10 add karein
        \DB::table('users')->where('id', $userId)->increment('credits', 10);

        // 2. Safe pivot entry update/insert
        $courseId = \DB::table('courses')->where('id', $id)->exists() ? $id : \DB::table('courses')->value('id');

        if ($courseId) {
            \DB::table('course_user')->updateOrInsert(
                ['user_id' => $userId, 'course_id' => $courseId],
                ['is_completed' => 1, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

return redirect()->route('user.basic.courses')->with('success', 'Congratulations! You passed the test, and 10 credits have been added to your account.');}


    public function completeCourse($id)
{
    $user = auth()->user();

    // 1. Check karein agar course pehle se complete toh nahi hai
    $alreadyCompleted = $user->courses()->where('course_id', $id)->wherePivot('is_completed', 1)->exists();

    if (!$alreadyCompleted) {
        // 2. User ko 10 Credits add kar ke dein
        $user->credits += 10;
        $user->save();

        // 3. Pivot table mein course ko completed mark karein
        $user->courses()->updateExistingPivot($id, [
            'is_completed' => 1
        ]);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Course completed successfully and credits added!',
        'credits' => $user->credits
    ]);
}
public function submitTest(Request $request, $courseId)
{
    $user = auth()->user();

    // Check karein ke user ne pehle to test nahi diya
    $courseUser = DB::table('course_user')
        ->where('user_id', $user->id)
        ->where('course_id', $courseId)
        ->first();

    if ($courseUser && $courseUser->is_test_completed) {
        return back()->with('error', 'You have already completed this test and earned credits.');
    }

    // Credits reward logic...
    $user->increment('credits', 10); // Jitne bhi credits hotay hain

    // Test mark as completed
    DB::table('course_user')
        ->where('user_id', $user->id)
        ->where('course_id', $courseId)
        ->update([
            'is_test_completed' => true,
            'status' => 'completed'
        ]);

    return redirect()->route('user.basic.courses')->with('success', 'Congratulations! You earned credits.');
}
public function frontend()
{
    return view('course-frontend');
}

public function msoffice()
{
    return view('courses-msoffice');
}

public function uiux()
{
    return view('courses-uiux');
}

public function wordpress()
{
    return view('courses-wordpress');
}

public function github()
{
    return view('courses-github');
}

public function marketing()
{
    return view('courses-marketing');
}
public function graphic()
{
    return view('courses-graphic');
}

public function sql()
{
    return view('courses-sql');
}


    public function showFrontendTest() {
        $course = Course::where('title', 'Frontend Development')->first();
        return view('course-frontend-test', compact('course')); // Load views/student/course-frontend-test.blade.php
    }

    public function showUiuxTest() {
        $course = Course::where('title', 'UI/UX Design')->first();
        return view('course-uiux-test', compact('course')); // Load views/student/course-uiux-test.blade.php
    }

    public function showSqlTest() {
        $course = Course::where('title', 'Database Fundamentals (SQL & MySQL)')->first();
        return view('course-sql-test', compact('course')); // Load views/student/course-sql-test.blade.php
    }

    public function showMarketingTest() {
        $course = Course::where('title', 'Digital Marketing')->first();
        return view('course-marketing-test', compact('course')); // Load views/student/course-marketing-test.blade.php
    }

    public function showGithubTest() {
        $course = Course::where('title', 'Git & GitHub for Beginners')->first();
        return view('course-github-test', compact('course')); // Load views/student/course-github-test.blade.php
    }

    public function showGraphicTest() {
        $course = Course::where('title', 'Graphic Design')->first();
        return view('course-grapic-test', compact('course')); // Load views/student/course-grapic-test.blade.php
    }

    public function showMsOfficeTest() {
        $course = Course::where('title', 'Microsoft Office (Word, Excel & PowerPoint)')->first();
        return view('course-msoffice-test', compact('course')); // Load views/student/course-msoffice-test.blade.php
    }

    public function showCyberTest() {
        $course = Course::where('title', 'Cybersecurity Fundamentals')->first();
        return view('course-cyber-test', compact('course')); // Load views/student/course-cyber-test.blade.php
    }


public function frontendOwned()
    {
        return view('courses-frontend-owned');
    }

    public function msofficeOwned()
    {
        return view('courses-msoffice-owned');
    }

    public function uiuxOwned()
    {
        return view('courses-uiux-owned');
    }

    public function marketingOwned()
    {
        return view('courses-marketing-owned');
    }
    public function githubOwned()
{
    return view('courses-github-owned'); // Check karein yahan 'courses-github' toh nahi likha hua?
}

    public function cybersecurityOwned()
    {
        return view('courses-cyber-owned');
    }
public function graphicOwned()
{
    return view('courses-graphic-owned');
}

    public function sqlOwned()
    {
        return view('courses-sql-owned');
    }
}
