<?php

namespace App\Http\Controllers;

use App\Mail\ApplicationStatusUpdated;
use App\Models\CourseApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = CourseApplication::with('course', 'user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('course', function ($cq) use ($search) {
                      $cq->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        $pendingCount = CourseApplication::where('status', CourseApplication::STATUS_PENDING)->count();

        return view('admin.applications.index', compact('applications', 'pendingCount'));
    }

    public function show($id)
    {
        $application = CourseApplication::with('course', 'user', 'reviewer')->findOrFail($id);

        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        $application = CourseApplication::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,under_review,approved,rejected',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $application->admin_notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        try {
            Mail::to($application->email)->send(new ApplicationStatusUpdated($application));
        } catch (\Throwable $e) {
            // Mail delivery failure should not block the status update
        }

        return redirect()->route('admin.applications.show', $application->id)
            ->with('success', 'Application status updated successfully.');
    }
}
