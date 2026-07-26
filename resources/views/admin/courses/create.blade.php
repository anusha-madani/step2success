<script src="https://cdn.tailwindcss.com"></script>

<body class="bg-gray-50 p-10 font-sans">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="bg-blue-600 p-6">
            <h2 class="text-2xl font-bold text-white">Create New Course</h2>
            <p class="text-blue-100 text-sm mt-1">Fill in the details to publish a new course material.</p>
        </div>

        <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

            
            <!-- Title -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Course Title</label>
                <input type="text" name="title" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-transparent outline-none transition" 
                    placeholder="e.g. Python for Beginners">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Detailed Description</label>
                <textarea name="description" rows="4" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-transparent outline-none transition" 
                    placeholder="Describe what students will learn..."></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Level -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Skill Level</label>
                    <select name="level" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none">
                        <option value="basic">Beginner</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>

                <!-- Price/Credits -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Price / Credits</label>
                    <input type="number" name="price_credits" step="0.01" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none" 
                        placeholder="0.00">
                </div>
                <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">Upload Course Material (PDF or Video)</label>
        <input type="file" name="course_file" accept=".pdf,video/*" required 
            class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:ring-2 focus:ring-blue-400">
    </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                    Save and Publish
                </button>
                <a href="{{ route('admin.courses.index') }}" class="px-6 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</body>