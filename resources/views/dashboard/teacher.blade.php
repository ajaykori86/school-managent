<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <div class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-blue-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Classes</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ sprintf("%02d", $teacher->classes_count) }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-blue-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M96 288H32c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32zm160 0h-64c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32zm160 0h-64c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32z"></path></svg>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-green-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Subjects</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ sprintf("%02d", $teacher->subjects_count) }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-green-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path fill="currentColor" d="M320 32H64C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64zM96 160c0-17.7 14.3-32 32-32h128c17.7 0 32 14.3 32 32v32c0 17.7-14.3 32-32 32H128c-17.7 0-32-14.3-32-32v-32zm224 224H64c-17.7 0-32-14.3-32-32v-32c0-17.7 14.3-32 32-32h256c17.7 0 32 14.3 32 32v32c0 17.7-14.3 32-32 32z"></path></svg>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-purple-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Students</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ ($teacher->students[0]->students_count) ?? 0 }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-purple-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M319.4 320.6L224 416l-95.4-95.4C57.1 323.7 0 382.2 0 454.4v9.6c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-9.6c0-72.2-57.1-130.7-128.6-133.8z"></path></svg>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <div class="w-full sm:w-1/2">
            <h3 class="text-gray-700 uppercase font-bold mb-3">Class List</h3>
            <div class="bg-white rounded shadow p-5">
                @if($teacher->classes->count())
                <div class="grid grid-cols-2 gap-4">
                    @foreach ($teacher->classes as $class)
                        <div class="border border-gray-200 rounded p-4 text-center hover:shadow transition">
                            <div class="text-gray-800 uppercase font-semibold mb-3">{{ $class->class_name }}</div>
                            <a href="{{ route('teacher.attendance.create', $class->id) }}" class="inline-block bg-blue-500 hover:bg-blue-400 text-white text-xs uppercase font-semibold px-4 py-2 rounded">
                                Take Attendance
                            </a>
                        </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-6">
                    <p class="text-gray-500 text-sm">No classes assigned to you yet.</p>
                    <p class="text-gray-400 text-xs mt-1">Please contact the admin to assign classes.</p>
                </div>
                @endif
            </div>
        </div>
        <div class="w-full sm:w-1/2">
            <h3 class="text-gray-700 uppercase font-bold mb-3">Subject List</h3>
            <div class="bg-white rounded shadow overflow-hidden">
                <div class="flex items-center bg-gray-200 uppercase text-sm font-semibold text-gray-600">
                    <div class="w-1/3 py-2 px-5">Code</div>
                    <div class="w-1/3 py-2 px-5">Subject</div>
                    <div class="w-1/3 py-2 px-5 text-right">Teacher</div>
                </div>
                @foreach ($teacher->subjects as $subject)
                    <div class="flex items-center border-t border-gray-200">
                        <div class="w-1/3 py-2 px-5 text-sm text-gray-600 font-medium">{{ $subject->subject_code }}</div>
                        <div class="w-1/3 py-2 px-5 text-sm text-gray-600 font-medium">{{ $subject->name }}</div>
                        <div class="w-1/3 py-2 px-5 text-sm text-gray-600 font-medium text-right">{{ $subject->teacher->user->name }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <a href="{{ route('classwork.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-yellow-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Classwork</p>
                    <p class="text-xs text-yellow-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-yellow-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M320 32H64C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64zM240 368H176V256h-64v112H48V96h192v272z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('homework.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-orange-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Homework</p>
                    <p class="text-xs text-orange-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-orange-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M320 32H64C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64zM176 304c0 8.8-7.2 16-16 16h-32c-8.8 0-16-7.2-16-16v-32c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32zm96 0c0 8.8-7.2 16-16 16h-32c-8.8 0-16-7.2-16-16v-32c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('circular.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-pink-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Circulars</p>
                    <p class="text-xs text-pink-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-pink-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-pink-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M497.7 298.9l-1.8-11.7-16.3-104.6c-1.6-10.5-10.9-18.3-21.5-18.3H308.9c-7.8 0-14.1-6.3-14.1-14.1 0-7.8 6.3-14.1 14.1-14.1h149.1c7.8 0 14.1-6.3 14.1-14.1 0-7.8-6.3-14.1-14.1-14.1H294.8c-21.8 0-40.5 15.3-44.5 36.5L234.8 321l-1.6 10.6-24.1 155.3c-1.6 10.5-10.9 18.3-21.5 18.3H119.3c-7.8 0-14.1 6.3-14.1 14.1 0 7.8 6.3 14.1 14.1 14.1h78.5c21.8 0 40.5-15.3 44.5-36.5l24.8-159.5 1.6-10.6 16.3-104.6c1.6-10.5 10.9-18.3 21.5-18.3H445c7.8 0 14.1-6.3 14.1-14.1 0-7.8-6.3-14.1-14.1-14.1H271c-21.8 0-40.5 15.3-44.5 36.5L183.8 348.5l-1.6 10.6-16.3 104.6c-1.6 10.5-10.9 18.3-21.5 18.3H63.8c-7.8 0-14.1 6.3-14.1 14.1 0 7.8 6.3 14.1 14.1 14.1h89.8c21.8 0 40.5-15.3 44.5-36.5l16.3-104.6 1.8-11.7 23.4-150.8C241.4 153.3 260.1 138 281.9 138h149.2c21.8 0 40.5 15.3 44.5 36.5l23.4 150.8 2 12.9 3.3 21.1c2 12.3-3.7 25.5-16.6 31.6-4 1.9-8.2 2.8-12.4 2.8-8.5 0-16.5-4.1-21.3-11.2z"></path></svg>
                </div>
            </div>
        </a>
    </div>
</div>
