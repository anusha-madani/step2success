<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Manage Courses</h2>
            <div class="flex gap-3">
                <a href="{{ route('admin.dashboard') }}" class="bg-slate-700 text-white px-5 py-2 rounded-lg hover:bg-slate-800 transition">Dashboard</a>
                <a href="{{ route('admin.applications.index') }}" class="bg-slate-700 text-white px-5 py-2 rounded-lg hover:bg-slate-800 transition">Applications</a>
                <a href="{{ route('courses.create') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">+ Add Course</a>
            </div>
        </div>


        <!-- Success Message -->
@if(session('success'))
    <div class="alert-msg bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        {{ session('success') }}
    </div>
@endif

<!-- Error Messages (Red Box) -->
@if($errors->any())
    <div class="alert-msg bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <!-- Table Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase">Course Title</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase">Level</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase">Credits/Price</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-600 uppercase text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($courses as $course)
                    <tr class="hover:bg-blue-50 transition duration-150">
                        <td class="py-4 px-6 font-semibold text-gray-800">{{ $course->title }}</td>
                        <td class="py-4 px-6">
                            <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs rounded-full font-bold uppercase border border-blue-200">
                                {{ $course->level }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-600 font-mono font-medium">{{ $course->price_credits }}</td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-4">
                                 <button onclick="openEditModal({{ $course }})" class="text-indigo-600 hover:text-indigo-900 transition">  <i class="fas fa-edit"></i></button>
                                 <button type="button" onclick="confirmDelete({{ $course->id }})" class="text-red-500 hover:text-red-700 transition">
        <i class="fas fa-trash"></i>
    </button>

    <!-- Hidden Delete Form -->
    <form id="delete-form-{{ $course->id }}" action="/admin/courses/{{ $course->id }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center text-gray-400">
                            <i class="fas fa-folder-open fa-3x mb-3"></i>
                            <p class="text-lg italic">No courses yet . Please enter courses to display here!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <!-- Edit Course Modal -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900 bg-opacity-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Edit Course</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Course Title</label>
                <input type="text" name="title" id="edit_title" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Level</label>
                <select name="level" id="edit_level" class="w-full border rounded-lg px-3 py-2 outline-none">
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Price/Credits</label>
                <input type="text" name="price_credits" id="edit_price" class="w-full border rounded-lg px-3 py-2 outline-none">
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">Save Changes</button>
            </div>
        </form>
    </div>
</div>
</body>


<script>
    function openEditModal(course) {
        // Form action URL set karein
        const form = document.getElementById('editForm');
        form.action = `/admin/courses/${course.id}`; 

        // Input fields mein data bharein
        document.getElementById('edit_title').value = course.title;
        document.getElementById('edit_level').value = course.level;
        document.getElementById('edit_price').value = course.price_credits;

        // Modal dikhayein
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Modal ke bahar click karne par band ho jaye
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target == modal) {
            closeModal();
        }
    }


    function confirmDelete(courseId) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + courseId).submit();
        }
    });
}
    // ajax for remove sucess or delete msg


document.addEventListener('DOMContentLoaded', function() {
    // Tamam alert messages ko select karein (Success ho ya Error)
    const alerts = document.querySelectorAll('.alert-msg');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            // Fade out effect
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            
            // DOM se remove karna
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 4000); 
    });
});
</script>