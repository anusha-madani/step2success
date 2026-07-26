<?php

namespace App\Http\Controllers;

use App\Mail\ApplicationReceived;
use App\Models\Course;
use App\Models\CourseApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CourseApplicationController extends Controller
{
    // Admission form for a given Advanced course
    public function create($courseId)
    {
        $course = Course::where('level', 'advanced')->findOrFail($courseId);

        $existing = CourseApplication::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->where('status', '!=', CourseApplication::STATUS_REJECTED)
            ->latest()
            ->first();

        if ($existing) {
            return redirect()->route('applications.status', $existing->id);
        }

        return view('applications.apply', compact('course'));
    }

    // Handle admission form submission
    public function store(Request $request, $courseId)
    {
        $course = Course::where('level', 'advanced')->findOrFail($courseId);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'highest_qualification' => 'required|string|max:255',
            'current_status' => 'required|in:student,employed,freelancer,business_owner,other',
            'previous_experience' => 'nullable|string|max:2000',
            'skill_level' => 'required|in:beginner,intermediate,advanced',
            'preferred_learning_mode' => 'required|in:online,on_campus,hybrid',
            'preferred_batch_timing' => 'required|in:morning,evening,weekend',
            'motivation' => 'required|string|max:2000',
            'declaration_accepted' => 'accepted',
        ]);

        $application = CourseApplication::create(array_merge($validated, [
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'declaration_accepted' => true,
            'status' => CourseApplication::STATUS_PENDING,
        ]));

        try {
            Mail::to($application->email)->send(new ApplicationReceived($application));
        } catch (\Throwable $e) {
            // Mail delivery failure should not block the application submission
        }

        return redirect()->route('applications.status', $application->id)
            ->with('success', 'Your application has been submitted successfully!');
    }

    // Application status / progress page
    public function status($id)
    {
        $application = CourseApplication::with('course')->findOrFail($id);

        abort_if($application->user_id !== auth()->id(), 403);

        return view('applications.status', compact('application'));
    }

    // Approved applicant acknowledges and proceeds - shows the "team will contact you" message
    public function proceed($id)
    {
        $application = CourseApplication::findOrFail($id);

        abort_if($application->user_id !== auth()->id(), 403);
        abort_if($application->status !== CourseApplication::STATUS_APPROVED, 403);

        if (!$application->enrollment_requested_at) {
            $application->update(['enrollment_requested_at' => now()]);
        }

        return redirect()->route('applications.status', $application->id);
    }

    // "My Applications" list
    public function index()
    {
        $applications = CourseApplication::with('course')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('applications.index', compact('applications'));
    }
}
