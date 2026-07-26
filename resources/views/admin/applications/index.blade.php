<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications Management | Career Guidance</title>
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
                <a href="{{ route('admin.applications.index') }}" class="flex items-center justify-between py-3 px-6 bg-slate-800 text-white">
                    <span><i class="fas fa-file-lines mr-3"></i> Applications</span>
                    @if($pendingCount > 0)
                        <span class="bg-yellow-400 text-slate-900 text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="#" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-users mr-3"></i> Students
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Applications Management</h2>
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

                <!-- Search & Filter -->
                <form method="GET" action="{{ route('admin.applications.index') }}" class="bg-white rounded-xl shadow-sm p-5 mb-6 flex flex-wrap gap-3 items-end">
                    <div class="flex-1 min-w-[220px]">
                        <label class="text-xs font-bold text-gray-500 uppercase block mb-1">Search</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Name, email or course..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="min-w-[180px]">
                        <label class="text-xs font-bold text-gray-500 uppercase block mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="">All Statuses</option>
                            @foreach(['pending' => 'Pending', 'under_review' => 'Under Review', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition font-semibold text-sm">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['q', 'status']))
                        <a href="{{ route('admin.applications.index') }}" class="text-gray-500 text-sm hover:text-gray-800 px-2">Clear</a>
                    @endif
                </form>

                <!-- Table -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase">Applicant</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase">Course</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase">Submitted</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase">Status</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($applications as $application)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-6">
                                        <div class="font-semibold text-gray-800">{{ $application->full_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $application->email }}</div>
                                    </td>
                                    <td class="py-4 px-6 text-sm text-gray-700">{{ $application->course->title ?? '—' }}</td>
                                    <td class="py-4 px-6 text-sm text-gray-500">{{ $application->created_at->format('d M Y') }}</td>
                                    <td class="py-4 px-6">
                                        @php
                                            $badgeColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'under_review' => 'bg-blue-100 text-blue-700',
                                                'approved' => 'bg-green-100 text-green-700',
                                                'rejected' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <span class="text-xs font-bold uppercase px-3 py-1 rounded-full {{ $badgeColors[$application->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ str_replace('_', ' ', $application->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('admin.applications.show', $application->id) }}" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-900 transition">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-gray-500">No applications found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $applications->links() }}
                </div>
            </main>
        </div>
    </div>

</body>
</html>
