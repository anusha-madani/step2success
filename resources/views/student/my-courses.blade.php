@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses | Future Pilot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .user-avatar { transition: transform 0.3s ease; }
        .user-avatar:hover { transform: scale(1.1); }
        .course-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body>

    <!-- 2. PAGE HEADER (Stats Summary) -->
    <div class="bg-white border-bottom py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="text-3xl font-extrabold text-gray-900">Welcome Back, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h1>
                    <p class="text-gray-500 mt-2">Ready to continue your career journey? Here are your unlocked materials.</p>
                </div>
                <div class="col-md-4 text-md-end mt-4 mt-md-0">
                    <div class="inline-flex flex-column align-items-md-end">
                        <span class="text-sm font-semibold text-gray-400 uppercase tracking-widest">Enrolled Courses</span>
                        <span class="text-4xl font-black text-blue-600">{{ count($purchasedCourses) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($purchasedCourses as $course)
                <div class="course-card group bg-white rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-100/40 overflow-hidden hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300 transform hover:-translate-y-2">
                    
                    <!-- Visual Header -->
                    <div class="relative h-48 bg-gradient-to-br from-blue-700 to-indigo-900 overflow-hidden">
                        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-4">
                            <div class="bg-white/10 p-4 rounded-3xl backdrop-blur-xl border border-white/20 mb-3 shadow-2xl">
                                <i class="fas fa-file-pdf text-4xl"></i>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-100">Digital Resource</span>
                        </div>
                        <div class="absolute top-5 left-5">
                            <span class="px-3 py-1 bg-green-500/90 backdrop-blur-sm text-white text-[10px] font-bold rounded-full shadow-lg">
                                <i class="fas fa-check-circle me-1"></i> OWNED
                            </span>
                        </div>
                    </div>

                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-1">{{ $course->title }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8 line-clamp-2">
                            {{ $course->description }}
                        </p>
                        
                        <!-- Button Section with Custom URLs for all 8 Courses -->
                        <div class="pt-6 border-t border-gray-50">
                            @if(Str::contains(strtolower($course->title), 'frontend'))
                                <a href="{{ route('course.frontend.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @elseif(Str::contains(strtolower($course->title), 'office'))
                                <a href="{{ route('course.msoffice.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @elseif(Str::contains(strtolower($course->title), 'ui/ux'))
                                <a href="{{ route('course.uiux.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @elseif(Str::contains(strtolower($course->title), 'marketing'))
                                <a href="{{ route('course.marketing.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @elseif(Str::contains(strtolower($course->title), 'git'))
                                <a href="{{ route('course.github.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @elseif(Str::contains(strtolower($course->title), 'cybersecurity'))
                                <a href="{{ route('course.cybersecurity.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @elseif(Str::contains(strtolower($course->title), 'graphic'))
                                <a href="{{ route('course.graphic.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @elseif(Str::contains(strtolower($course->title), 'database') || Str::contains(strtolower($course->title), 'sql'))
                                <a href="{{ route('course.sql.owned') }}"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>

                            @else
                                <a href="{{ asset('storage/' . $course->file_path) }}" target="_blank"
                                   class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-blue-200">
                                   <i class="fas fa-external-link-alt me-2 text-sm"></i> Access Material
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-full py-24 px-6 text-center bg-white rounded-[3rem] border-2 border-dashed border-gray-200">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-blue-50 text-blue-400 rounded-full mb-6">
                        <i class="fas fa-folder-open text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Your library is empty</h3>
                    <p class="text-gray-500 max-w-sm mx-auto mt-2 mb-8">You haven't purchased any courses yet. Explore our catalog to find the right path for you.</p>
                    <a href="{{ route('user.courses.index') }}" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-lg">
                        Explore Courses
                    </a>
                </div>
            @endforelse
        </div>
    </main>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection