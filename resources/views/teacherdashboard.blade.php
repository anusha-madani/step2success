<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .progress-glow { box-shadow: 0 0 15px rgba(59, 130, 246, 0.4); }
    </style>
</head>
<body class="bg-[#F8FAFC]">

<div class="flex min-h-screen">
    <aside class="w-72 bg-white border-r border-gray-100 flex flex-col p-6">
        <div class="text-2xl font-bold text-blue-600 mb-10 flex items-center gap-2">
            <span class="bg-blue-600 text-white p-2 rounded-lg">🎓</span>
            EduDash
        </div>
        
        <nav class="space-y-2 flex-1">
            <a href="#" class="flex items-center gap-3 p-3 bg-blue-50 text-blue-600 rounded-xl font-semibold">
                <span>📊</span> Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 p-3 text-gray-500 hover:bg-gray-50 rounded-xl transition-all">
                <span>📚</span> My Lectures
            </a>
        </nav>

        <div class="mt-auto p-4 bg-blue-600 rounded-2xl text-white">
            <p class="text-sm opacity-80">Support</p>
            <p class="font-semibold">Need help, Syeda?</p>
            <button class="mt-3 w-full py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm backdrop-blur-sm transition-all">Contact Admin</button>
        </div>
    </aside>

    <main class="flex-1 p-10">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Lectures Dashboard</h1>
                <p class="text-gray-500">Welcome back! Keep track of your monthly goals.</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Current Month</p>
                <p class="font-bold text-gray-700">April 2026</p>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-8">
            <div class="col-span-12 lg:col-span-4">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <h3 class="font-bold text-gray-800 mb-6">Monthly Task Progress</h3>
                    
                    <div class="relative w-40 h-40 flex items-center justify-center">
                        <svg class="w-full h-full -rotate-90">
                            <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="12" fill="transparent" class="text-gray-100"></circle>
                            <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="12" fill="transparent" class="text-blue-600 progress-glow" stroke-dasharray="440" stroke-dashoffset="220" stroke-linecap="round"></circle>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-gray-800">4/8</span>
                            <span class="text-xs text-gray-400 uppercase tracking-widest">Lectures</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="text-sm text-gray-600 leading-relaxed">
                            You have completed <span class="font-bold text-blue-600">50%</span> of your monthly goal!
                        </p>
                        <div class="mt-4 flex gap-2">
                            <span class="w-3 h-3 bg-blue-600 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-400 font-medium italic italic">4 lectures more to go</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-8 space-y-8">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 group">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-gray-800">Upload New Lecture</h3>
                        <span class="text-blue-600 text-sm font-semibold hover:underline cursor-pointer">Guidelines?</span>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-4">
                        <input type="text" placeholder="Enter Lecture Topic Name..." class="flex-1 bg-gray-50 border-none rounded-xl p-4 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-blue-200 active:scale-95 transition-all">
                            Submit to Admin
                        </button>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-6">Uploaded Topics (Status)</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:translate-x-2 transition-transform cursor-pointer">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">✔</div>
                                <div>
                                    <p class="font-semibold text-gray-800">Introduction to Laravel Controllers</p>
                                    <p class="text-xs text-gray-400 font-medium italic italic">Approved by Admin</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-green-500">UPLOADED</span>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:translate-x-2 transition-transform">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center animate-spin-slow">⏳</div>
                                <div>
                                    <p class="font-semibold text-gray-800">Advanced Tailwind CSS Styling</p>
                                    <p class="text-xs text-gray-400 italic">Waiting for Admin to accept...</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-blue-400">PENDING</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>