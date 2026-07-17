<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <a href="{{ route('parents.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-blue-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Parents</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ sprintf("%02d", count($parents)) }}</p>
                    <p class="text-xs text-blue-500 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-blue-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path fill="currentColor" d="M96 256c61.9 0 112-50.1 112-112S157.9 32 96 32 0 82.1 0 144s50.1 112 112 112zm76.8 32h-8.3c-20.8 10-43.9 16-68.5 16s-47.6-6-68.5-16h-8.3C51.6 288 0 339.6 0 403.2V432c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48v-28.8c0-63.6-51.6-115.2-115.2-115.2zM480 256c53 0 96-43 96-96s-43-96-96-96-96 43-96 96 43 96 96 96zm48 32h-3.8c-13.9 4.8-28.6 8-44.2 8s-30.3-3.2-44.2-8H432c-20.4 0-39.2 5.9-55.7 15.4 24.4 26.3 39.7 61.2 39.7 99.8v38.4c0 2.2-.5 4.3-.6 6.4H592c26.5 0 48-21.5 48-48 0-61.9-50.1-112-112-112z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('teacher.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-green-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Teachers</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ sprintf("%02d", count($teachers)) }}</p>
                    <p class="text-xs text-green-500 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-green-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path fill="currentColor" d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm89.6 32h-16.7c-22.2 10.2-46.9 16-72.9 16s-50.6-5.8-72.9-16h-16.7C60.2 288 0 348.2 0 422.4V464c0 26.5 21.5 48 48 48h274.9c-2.4-6.8-3.4-14-2.6-21.3l6.8-60.9 1.2-11.1 7.9-7.9 77.3-77.3c-24.5-27.7-60-45.5-99.9-45.5zm45.3 145.3l-6.8 61c-1.1 10.2 7.5 18.8 17.6 17.6l60.9-6.8 137.9-137.9-71.7-71.7-137.9 137.8zM633 268.9L595.1 231c-9.3-9.3-24.5-9.3-33.8 0l-37.8 37.8-4.1 4.1 71.8 71.7 41.8-41.8c9.3-9.4 9.3-24.5 0-33.9z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('student.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-purple-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Students</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ sprintf("%02d", count($students)) }}</p>
                    <p class="text-xs text-purple-500 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-purple-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M319.4 320.6L224 416l-95.4-95.4C57.1 323.7 0 382.2 0 454.4v9.6c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-9.6c0-72.2-57.1-130.7-128.6-133.8zM13.6 79.8l6.4 1.5v58.4c-7 4.2-12 11.5-12 20.3 0 8.4 4.6 15.4 11.1 19.7L3.5 242c-1.7 6.9 2.1 14 7.6 14h41.8c5.5 0 9.3-7.1 7.6-14l-15.6-62.3C51.4 175.4 56 168.4 56 160c0-8.8-5-16.1-12-20.3V87.1l66 15.9c-8.6 17.2-14 36.4-14 57 0 70.7 57.3 128 128 128s128-57.3 128-128c0-20.6-5.3-39.8-14-57l96.3-23.2c18.2-4.4 18.2-27.1 0-31.5l-190.4-46c-13-3.1-26.7-3.1-39.7 0L13.6 48.2c-18.1 4.4-18.1 27.2 0 31.6z"></path></svg>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <a href="{{ route('attendance.select-class') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-yellow-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Attendance</p>
                    <p class="text-xs text-gray-400 mt-1">Take or View</p>
                    <p class="text-xs text-yellow-500 mt-1 font-semibold group-hover:underline">Manage →</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-yellow-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('classes.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-red-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Classes</p>
                    <p class="text-xs text-gray-400 mt-1">Manage classes</p>
                    <p class="text-xs text-red-500 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-red-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M96 288H32c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32zm160 0h-64c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32zm160 0h-64c-17.67 0-32 14.33-32 32v64c0 17.67 14.33 32 32 32h64c17.67 0 32-14.33 32-32v-64c0-17.67-14.33-32-32-32z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('subject.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-indigo-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Subjects</p>
                    <p class="text-xs text-gray-400 mt-1">Manage subjects</p>
                    <p class="text-xs text-indigo-500 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-indigo-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-indigo-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path fill="currentColor" d="M320 32H64C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64zM96 160c0-17.7 14.3-32 32-32h128c17.7 0 32 14.3 32 32v32c0 17.7-14.3 32-32 32H128c-17.7 0-32-14.3-32-32v-32zm224 224H64c-17.7 0-32-14.3-32-32v-32c0-17.7 14.3-32 32-32h256c17.7 0 32 14.3 32 32v32c0 17.7-14.3 32-32 32z"></path></svg>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <a href="{{ route('classwork.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-blue-400 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Classwork</p>
                    <p class="text-xs text-gray-400 mt-1">View class & teacher wise</p>
                    <p class="text-xs text-blue-400 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-blue-400 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path fill="currentColor" d="M320 32H64C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64z"/></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('homework.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-lime-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Homework</p>
                    <p class="text-xs text-gray-400 mt-1">View class & teacher wise</p>
                    <p class="text-xs text-lime-500 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-lime-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-lime-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M288 0H128C92.7 0 64 28.7 64 64v192h256V64c0-35.3-28.7-64-64-64z"/></svg>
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
        <a href="{{ route('holiday.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-teal-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Holidays</p>
                    <p class="text-xs text-teal-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-teal-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-teal-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M349.8 160.8c1.2-12.4-6.2-24.2-18.6-27.7-12.4-3.5-25.1 1.3-32.1 12l-20.1 31.2c-7.4 11.4-19.5 18-33.3 18s-25.9-6.7-33.3-18L195.4 143.1c-7-10.7-19.7-15.5-32.1-12-12.4 3.5-19.8 15.3-18.6 27.7 1 10.5 4.3 20.1 10.2 28.5l22.7 33.3c6.2 9.2 15.9 15.2 27.2 16.8l29.8 4.3 13-27.1c4.8-9.9 15-16.6 26.7-16.6s21.9 6.7 26.7 16.6l13 27.1 29.8-4.3c11.3-1.6 21-7.6 27.2-16.8l22.7-33.3c5.9-8.4 9.2-18 10.2-28.5zM224 416c-35.3 0-64-28.7-64-64s28.7-64 64-64 64 28.7 64 64-28.7 64-64 64zm0-416C119.4 0 16 103.4 16 224s103.4 224 224 224 224-103.4 224-224S338.6 0 224 0zm0 480C113.3 480 16 382.7 16 272S113.3 64 224 64s208 97.3 208 208-97.3 208-208 208z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('timetable.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-cyan-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Timetable</p>
                    <p class="text-xs text-cyan-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-cyan-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-cyan-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.3 0-200-89.7-200-200S145.7 56 256 56s200 89.7 200 200-89.7 200-200 200zm24-320h-48c-4.4 0-8 3.6-8 8v176c0 4.4 3.6 8 8 8h48c4.4 0 8-3.6 8-8v-176c0-4.4-3.6-8-8-8zm-120 0h-48c-4.4 0-8 3.6-8 8v176c0 4.4 3.6 8 8 8h48c4.4 0 8-3.6 8-8v-176c0-4.4-3.6-8-8-8zm240 0h-48c-4.4 0-8 3.6-8 8v176c0 4.4 3.6 8 8 8h48c4.4 0 8-3.6 8-8v-176c0-4.4-3.6-8-8-8zM128 192h256v-48H128v48z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('mark.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-orange-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Marks</p>
                    <p class="text-xs text-orange-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-orange-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M400 32H48C21.5 32 0 53.5 0 80v352c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48zM382 86l-299 299.9c-2.8 2.8-7.8 2.8-10.6 0L65.2 246.6c-2.8-2.8-2.8-7.8 0-10.6l30-30c2.8-2.8 7.8-2.8 10.6 0L194 316.5l283.4-283.4c2.8-2.8 7.8-2.8 10.6 0l30 30c2.8 2.8 2.8 7.8 0 10.6z"></path></svg>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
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
        <a href="{{ route('leave.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-rose-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Leaves</p>
                    <p class="text-xs text-rose-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-rose-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-rose-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M512 32H48C21.5 32 0 53.5 0 80v352c0 26.5 21.5 48 48 48h192c17.7 0 32-14.3 32-32v-40c0-8.8-7.2-16-16-16H96V96h384v320H288c-8.8 0-16 7.2-16 16v40c0 17.7 14.3 32 32 32h192c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48z"></path></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('album.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-amber-500 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Albums</p>
                    <p class="text-xs text-amber-500 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-amber-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-amber-500 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M464 64H48C21.5 64 0 85.5 0 112v288c0 26.5 21.5 48 48 48h416c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48zm-16 304H64V128h384v240zM192 256c-17.7 0-32-14.3-32-32s14.3-32 32-32 32 14.3 32 32-14.3 32-32 32zm128-32c0-17.7-14.3-32-32-32s-32 14.3-32 32 14.3 32 32 32 32-14.3 32-32zm-64 96l-80-80-64 64h352v-32l-80-80-48 48-32-32-80 80z"></path></svg>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <a href="{{ route('admin.fee-structure.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-emerald-600 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Fee Structure</p>
                    <p class="text-xs text-gray-400 mt-1">Manage fee types & amounts</p>
                    <p class="text-xs text-emerald-600 mt-1 font-semibold group-hover:underline">Manage →</p>
                </div>
                <div class="bg-emerald-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-emerald-600 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M218.16 47.81L120 145.97l41.06 41.06 98.19-98.16c15.79 18.45 24.65 41.72 24.65 66.01 0 52.91-42.97 95.88-95.88 95.88-24.29 0-47.55-8.86-66.01-24.65L63.88 268.3c-12.32 12.32-12.32 32.29 0 44.61l59.26 59.26c12.32 12.32 32.29 12.32 44.61 0l86.47-86.47c18.45 15.79 41.72 24.65 66.01 24.65 52.91 0 95.88-42.97 95.88-95.88 0-24.29-8.86-47.55-24.65-66.01l86.47-86.47c12.32 12.32 12.32 32.29 0 44.61L369.41 295.33c-12.31 12.32-32.28 12.32-44.6 0L256.18 286.7l-9.8 9.8c-18.45 15.79-41.72 24.65-66.01 24.65-52.91 0-95.88-42.97-95.88-95.88 0-24.29 8.86-47.55 24.65-66.01L135.82 47.81c-12.32-12.32-32.29-12.32-44.61 0z"/></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.fee-payment.index') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-teal-600 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Fee Payments</p>
                    <p class="text-xs text-gray-400 mt-1">Record & view payments</p>
                    <p class="text-xs text-teal-600 mt-1 font-semibold group-hover:underline">View All →</p>
                </div>
                <div class="bg-teal-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-teal-600 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M218.16 47.81L120 145.97l41.06 41.06 98.19-98.16c15.79 18.45 24.65 41.72 24.65 66.01 0 52.91-42.97 95.88-95.88 95.88-24.29 0-47.55-8.86-66.01-24.65L63.88 268.3c-12.32 12.32-12.32 32.29 0 44.61l59.26 59.26c12.32 12.32 32.29 12.32 44.61 0l86.47-86.47c18.45 15.79 41.72 24.65 66.01 24.65 52.91 0 95.88-42.97 95.88-95.88 0-24.29-8.86-47.55-24.65-66.01l86.47-86.47c12.32 12.32 12.32 32.29 0 44.61L369.41 295.33c-12.31 12.32-32.28 12.32-44.6 0L256.18 286.7l-9.8 9.8c-18.45 15.79-41.72 24.65-66.01 24.65-52.91 0-95.88-42.97-95.88-95.88 0-24.29 8.86-47.55 24.65-66.01L135.82 47.81c-12.32-12.32-32.29-12.32-44.61 0z"/></svg>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.fee-status') }}" class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-cyan-600 px-6 py-4 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">Student Fee Status</p>
                    <p class="text-xs text-gray-400 mt-1">Check paid / pending</p>
                    <p class="text-xs text-cyan-600 mt-1 font-semibold group-hover:underline">View →</p>
                </div>
                <div class="bg-cyan-100 rounded-full p-3">
                    <svg class="h-6 w-6 text-cyan-600 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M218.16 47.81L120 145.97l41.06 41.06 98.19-98.16c15.79 18.45 24.65 41.72 24.65 66.01 0 52.91-42.97 95.88-95.88 95.88-24.29 0-47.55-8.86-66.01-24.65L63.88 268.3c-12.32 12.32-12.32 32.29 0 44.61l59.26 59.26c12.32 12.32 32.29 12.32 44.61 0l86.47-86.47c18.45 15.79 41.72 24.65 66.01 24.65 52.91 0 95.88-42.97 95.88-95.88 0-24.29-8.86-47.55-24.65-66.01l86.47-86.47c12.32 12.32 12.32 32.29 0 44.61L369.41 295.33c-12.31 12.32-32.28 12.32-44.6 0L256.18 286.7l-9.8 9.8c-18.45 15.79-41.72 24.65-66.01 24.65-52.91 0-95.88-42.97-95.88-95.88 0-24.29 8.86-47.55 24.65-66.01L135.82 47.81c-12.32-12.32-32.29-12.32-44.61 0z"/></svg>
                </div>
            </div>
        </a>
    </div>
</div>
