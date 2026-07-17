<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <div class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-blue-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Class</p>
                    <p class="text-xl text-gray-700 font-bold mt-1">{{ $student->class->class_name }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-blue-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M96 288H32c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32zm160 0h-64c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32zm160 0h-64c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32z"></path></svg>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-green-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Roll Number</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ $student->roll_number }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-green-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M400 32H48C21.5 32 0 53.5 0 80v352c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48zM277.3 415.7c-8.5 8.4-22.2 8.4-30.7 0l-62.3-63.3c-4.5-4.5-7-10.6-7-16.9V288H96c-17.7 0-32-14.3-32-32V224c0-17.7 14.3-32 32-32h80v-48c0-6.3 2.5-12.4 7-16.9l62.3-63.3c8.5-8.4 22.2-8.4 30.7 0l98.7 98.3c8.4 8.4 8.4 22.1 0 30.5L277.3 415.7z"></path></svg>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-purple-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Parent</p>
                    <p class="text-lg text-gray-700 font-bold mt-1">{{ $student->parent->name }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-purple-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path fill="currentColor" d="M192 256c61.9 0 112-50.1 112-112S253.9 32 192 32 80 82.1 80 144s50.1 112 112 112zm76.8 32h-8.3c-20.8 10-43.9 16-68.5 16s-47.6-6-68.5-16h-8.3C51.6 288 0 339.6 0 403.2V432c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48v-28.8c0-63.6-51.6-115.2-115.2-115.2z"></path></svg>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 bg-white rounded shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-gray-700 uppercase font-bold">Personal Information</h3>
    </div>
    <div class="px-6 py-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Name</span>
                <span class="text-gray-700 font-bold">{{ $student->name }}</span>
            </div>
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Email</span>
                <span class="text-gray-700 font-bold">{{ $student->email }}</span>
            </div>
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Phone</span>
                <span class="text-gray-700 font-bold">{{ $student->phone }}</span>
            </div>
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Gender</span>
                <span class="text-gray-700 font-bold">{{ $student->gender }}</span>
            </div>
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Date of Birth</span>
                <span class="text-gray-700 font-bold">{{ $student->dateofbirth }}</span>
            </div>
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Current Address</span>
                <span class="text-gray-700 font-bold">{{ $student->current_address }}</span>
            </div>
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Permanent Address</span>
                <span class="text-gray-700 font-bold">{{ $student->permanent_address }}</span>
            </div>
            <div class="flex text-sm">
                <span class="text-gray-500 font-semibold w-40">Parent Phone</span>
                <span class="text-gray-700 font-bold">{{ $student->parent->phone }}</span>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 bg-white rounded shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-gray-700 uppercase font-bold">Subjects</h3>
    </div>
    <div class="px-6 py-5">
        <div class="flex items-center bg-gray-200 rounded uppercase text-sm font-semibold text-gray-600">
            <div class="w-1/3 py-2 px-5">Code</div>
            <div class="w-1/3 py-2 px-5">Subject</div>
            <div class="w-1/3 py-2 px-5 text-right">Teacher</div>
        </div>
        @foreach ($student->class->subjects as $subject)
            <div class="flex items-center border border-gray-200">
                <div class="w-1/3 py-2 px-5 text-sm text-gray-600 font-medium">{{ $subject->subject_code }}</div>
                <div class="w-1/3 py-2 px-5 text-sm text-gray-600 font-medium">{{ $subject->name }}</div>
                <div class="w-1/3 py-2 px-5 text-sm text-gray-600 font-medium text-right">{{ $subject->teacher->user->name }}</div>
            </div>
        @endforeach
    </div>
</div>

<div class="mt-6 bg-white rounded shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-gray-700 uppercase font-bold">Recent Attendance</h3>
    </div>
    <div class="px-6 py-5">
        <div class="flex items-center bg-gray-200 rounded uppercase text-sm font-semibold text-gray-600">
            <div class="w-1/4 py-2 px-5">Date</div>
            <div class="w-1/4 py-2 px-5">Class</div>
            <div class="w-1/4 py-2 px-5">Teacher</div>
            <div class="w-1/4 py-2 px-5 text-right">Status</div>
        </div>
        @foreach ($student->attendances as $attendance)
            <div class="flex items-center border border-gray-200">
                <div class="w-1/4 py-2 px-5 text-sm text-gray-600 font-medium">{{ $attendance->attendence_date }}</div>
                <div class="w-1/4 py-2 px-5 text-sm text-gray-600 font-medium">{{ $attendance->class->class_name }}</div>
                <div class="w-1/4 py-2 px-5 text-sm text-gray-600 font-medium">{{ $attendance->teacher->user->name }}</div>
                <div class="w-1/4 py-2 px-5 text-sm font-medium text-right">
                    @if($attendance->attendence_status)
                        <span class="text-xs text-white bg-green-500 px-3 py-1 rounded-full font-semibold">Present</span>
                    @else
                        <span class="text-xs text-white bg-red-500 px-3 py-1 rounded-full font-semibold">Absent</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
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
        <a href="{{ route('exam-syllabus.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-emerald-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Exam Syllabus</p>
                    <p class="text-xs text-emerald-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-emerald-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-emerald-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path fill="currentColor" d="M320 32H64C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64zM96 160c0-17.7 14.3-32 32-32h128c17.7 0 32 14.3 32 32v32c0 17.7-14.3 32-32 32H128c-17.7 0-32-14.3-32-32v-32zm224 224H64c-17.7 0-32-14.3-32-32v-32c0-17.7 14.3-32 32-32h256c17.7 0 32 14.3 32 32v32c0 17.7-14.3 32-32 32z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('exam-timetable.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-violet-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Exam Timetable</p>
                    <p class="text-xs text-violet-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-violet-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-violet-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.3 0-200-89.7-200-200S145.7 56 256 56s200 89.7 200 200-89.7 200-200 200zm113.5-327.3l-96 64c-3.2 2.1-5.5 5.6-5.5 9.4v128c0 3.8 2.3 7.3 5.5 9.4l96 64c5.3 3.5 12.5.2 12.5-5.7V136c0-5.9-7.2-9.2-12.5-5.7z"></path></svg>
                </div>
            </div>
        </a>
    </div>
</div>
