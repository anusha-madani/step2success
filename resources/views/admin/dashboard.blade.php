

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Career Guidance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-900 text-white flex-shrink-0">
            <div class="p-6 text-2xl font-bold text-blue-400">AdminPanel</div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center py-3 px-6 bg-slate-800 text-white">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="{{ route('courses.create') }}" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-plus-circle mr-3"></i> Add New Course
                </a>
                <a href="{{ route('admin.courses.index') }}" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-book mr-3"></i> Manage Courses
                </a>
                <a href="{{ route('admin.applications.index') }}" class="flex items-center justify-between py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <span><i class="fas fa-file-lines mr-3"></i> Applications</span>
                    @if($pendingApplications > 0)
                        <span class="bg-yellow-400 text-slate-900 text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingApplications }}</span>
                    @endif
                </a>
                <a href="#" class="flex items-center py-3 px-6 text-gray-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-users mr-3"></i> Students
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Navbar -->
            <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Welcome, {{ auth()->user()->name }}!</h2>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </header>

            <!-- Dashboard Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-full text-blue-500 mr-4">
                                <i class="fas fa-book-open fa-2x"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 uppercase font-bold">Total Courses</p>
                                <p class="text-2xl font-semibold">{{ $totalcourses }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full text-green-500 mr-4">
                                <i class="fas fa-user-graduate fa-2x"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 uppercase font-bold">Enrolled Students</p>
                                <p class="text-2xl font-semibold">450</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 rounded-full text-purple-500 mr-4">
                                <i class="fas fa-file-invoice fa-2x"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 uppercase font-bold">Resumes Generated</p>
                                <p class="text-2xl font-semibold">89</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-yellow-100 rounded-full text-yellow-600 mr-4">
                                <i class="fas fa-file-lines fa-2x"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 uppercase font-bold">Pending Applications</p>
                                <p class="text-2xl font-semibold">{{ $pendingApplications }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Quick Actions</h3>
                    <div class="flex gap-4">
                        <a href="{{ route('courses.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                            + Add New Course
                        </a>
                        <a href="#" class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition font-medium">
                            View All Feedbacks
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>

</body>
</html>