@extends('layouts.app') {{-- Agar aapka main layout bana hua hai --}}

@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="text-xs font-bold tracking-widest text-blue-600 bg-blue-50 px-3 py-1.5 rounded-full">Elevate Your Career</span>
        <h1 class="text-4xl font-extrabold text-slate-900 mt-4 sm:text-5xl tracking-tight">
            Upgrade Your Skills, <span class="text-blue-600">Fly Higher</span>
        </h1>
        <p class="mt-4 text-lg text-slate-600 leading-relaxed">
            Unlock industry-standard learning paths using your credits. Complete tiers sequentially to unlock advanced core mastery.
        </p>
        
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-2xl px-5 py-3 shadow-sm">
                <div class="w-8 h-8 rounded-full bg-amber-50 flex items-center justify-center text-amber-500">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <div class="text-left">
                    <p class="text-xs text-slate-400 font-medium">Your Balance</p>
                    <p class="text-sm font-bold text-slate-700">{{ Auth::user()->credits ?? 15 }} Credits Available</p>
                </div>
            </div>
            <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-2xl px-5 py-3 shadow-sm">
                <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                    <i class="fa-solid fa-cubes"></i>
                </div>
                <div class="text-left">
                    <p class="text-xs text-slate-400 font-medium">Content</p>
                    <p class="text-sm font-bold text-slate-700">{{ $courses->count() }} Premium Modules</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        @foreach($courses as $course)
        <div class="bg-white border border-slate-100 rounded-3xl p-6 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-blue-900/5 flex flex-col justify-between relative overflow-hidden group">
            
            <div class="absolute top-0 right-0 w-24 h-24 bg-{{ $course->color_theme }}-50 rounded-bl-full -z-10 group-hover:bg-{{ $course->color_theme }}-100 transition-colors"></div>
            
            <div>
                <div class="w-12 h-12 rounded-2xl bg-{{ $course->color_theme }}-600 flex items-center justify-center text-white text-xl shadow-md mb-5">
                    <i class="fa-solid {{ $course->icon }}"></i>
                </div>
                
                <span class="text-xs font-semibold text-{{ $course->color_theme }}-600 bg-{{ $course->color_theme }}-50 px-2.5 py-1 rounded-md">
                    {{ $course->tier }}
                </span>
                
                <h3 class="text-xl font-bold text-slate-900 mt-3">{{ $course->title }}</h3>
                <p class="text-slate-500 text-sm mt-2 leading-relaxed">{{ $course->description }}</p>
            </div>
            
            <div class="mt-6 pt-4 border-t border-slate-50 flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500">
                    <i class="fa-regular fa-clock mr-1.5"></i>{{ $course->duration }} Hours
                </span>
                
                <a href="{{ route('courses.show', $course->slug ?? 'default-slug') }}" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm py-2.5 px-5 rounded-xl transition-all shadow-sm">
    Start Learning <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
</a>
            </div>
        </div>
        @endforeach

    </div>
</main>
@endsection