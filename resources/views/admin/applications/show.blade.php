<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Detail | Career Guidance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-900 text-white flex-shrink-0">
            <div class="p-6 text-2xl font-bold text-blue-400">AdminPanel</div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="{{ route('courses.create') }}" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-plus-circle mr-3"></i> Add New Course
                </a>
                <a href="{{ route('admin.courses.index') }}" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-book mr-3"></i> Manage Courses
                </a>
                <a href="{{ route('admin.applications.index') }}" class="flex items-center py-3 px-6 bg-slate-800 text-white">
                    <i class="fas fa-file-lines mr-3"></i> Applications
                </a>
                <a href="#" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-users mr-3"></i> Students
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.applications.index') }}" class="text-gray-500 hover:text-gray-800"><i class="fas fa-arrow-left"></i></a>
                    <h2 class="text-xl font-semibold text-gray-800">Application {{ $application->applicationNo }}</h2>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-8">

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- Applicant Details -->
                    <div class="lg:col-span-2 space-y-6">

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 border-b pb-2">Personal Information</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div><span class="text-gray-500">Full Name</span><p class="font-semibold text-gray-800">{{ $application->full_name }}</p></div>
                                <div><span class="text-gray-500">Email</span><p class="font-semibold text-gray-800">{{ $application->email }}</p></div>
                                <div><span class="text-gray-500">Phone</span><p class="font-semibold text-gray-800">{{ $application->phone }}</p></div>
                                <div><span class="text-gray-500">Location</span><p class="font-semibold text-gray-800">{{ $application->city }}, {{ $application->country }}</p></div>
                            </div>
                            <div class="mt-4 flex gap-3">
                                <a href="mailto:{{ $application->email }}" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-900 transition"><i class="fas fa-envelope mr-1"></i> Email Applicant</a>
                                <a href="tel:{{ $application->phone }}" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-200 transition"><i class="fas fa-phone mr-1"></i> Call</a>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 border-b pb-2">Educational Background</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div><span class="text-gray-500">Highest Qualification</span><p class="font-semibold text-gray-800">{{ $application->highest_qualification }}</p></div>
                                <div><span class="text-gray-500">Current Status</span><p class="font-semibold text-gray-800">{{ ucwords(str_replace('_', ' ', $application->current_status)) }}</p></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 border-b pb-2">Technical Background</h3>
                            <div class="grid grid-cols-1 gap-4 text-sm">
                                <div><span class="text-gray-500">Skill Level</span><p class="font-semibold text-gray-800">{{ ucfirst($application->skill_level) }}</p></div>
                                <div><span class="text-gray-500">Previous Experience</span><p class="font-semibold text-gray-800">{{ $application->previous_experience ?: 'Not provided' }}</p></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 border-b pb-2">Course Information</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div><span class="text-gray-500">Selected Course</span><p class="font-semibold text-gray-800">{{ $application->course->title ?? '—' }}</p></div>
                                <div><span class="text-gray-500">Course Fee</span><p class="font-semibold text-gray-800">{{ $application->course->price_credits ?? '—' }} Credits</p></div>
                                <div><span class="text-gray-500">Preferred Learning Mode</span><p class="font-semibold text-gray-800">{{ ucwords(str_replace('_', ' ', $application->preferred_learning_mode)) }}</p></div>
                                <div><span class="text-gray-500">Preferred Batch Timing</span><p class="font-semibold text-gray-800">{{ ucfirst($application->preferred_batch_timing) }}</p></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 border-b pb-2">Motivation</h3>
                            <p class="text-sm text-gray-700 leading-relaxed">{{ $application->motivation }}</p>
                        </div>
                    </div>

                    <!-- Status Panel -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 border-b pb-2">Application Status</h3>

                            @php
                                $badgeColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'under_review' => 'bg-blue-100 text-blue-700',
                                    'approved' => 'bg-green-100 text-green-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="inline-block text-xs font-bold uppercase px-3 py-1 rounded-full mb-4 {{ $badgeColors[$application->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ str_replace('_', ' ', $application->status) }}
                            </span>

                            @if($application->reviewer)
                                <p class="text-xs text-gray-500 mb-4">Last reviewed by {{ $application->reviewer->name }} on {{ $application->reviewed_at->format('d M Y, h:i A') }}</p>
                            @endif

                            <form method="POST" action="{{ route('admin.applications.updateStatus', $application->id) }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="text-xs font-bold text-gray-500 uppercase block mb-1">Change Status</label>
                                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                        @foreach(['pending' => 'Pending', 'under_review' => 'Under Review', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                                            <option value="{{ $val }}" {{ $application->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-500 uppercase block mb-1">Internal Notes</label>
                                    <textarea name="admin_notes" rows="4" placeholder="Add notes visible to the applicant (optional)..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">{{ $application->admin_notes }}</textarea>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition font-semibold text-sm">
                                    <i class="fas fa-save mr-1"></i> Save Changes
                                </button>
                            </form>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase mb-3 border-b pb-2">Timeline</h3>
                            <div class="text-xs text-gray-500 space-y-2">
                                <p><i class="fas fa-circle text-[6px] mr-2 align-middle text-blue-500"></i>Submitted on {{ $application->created_at->format('d M Y, h:i A') }}</p>
                                @if($application->enrollment_requested_at)
                                    <p><i class="fas fa-circle text-[6px] mr-2 align-middle text-green-500"></i>Enrollment requested on {{ $application->enrollment_requested_at->format('d M Y, h:i A') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

</body>
</html>
