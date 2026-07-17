<div class="mt-6">
    <div class="flex flex-wrap gap-6">
        <div class="flex-1 min-w-[200px] bg-white rounded shadow border-l-4 border-purple-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 uppercase font-semibold">My Children</p>
                    <p class="text-2xl text-gray-700 font-bold mt-1">{{ sprintf("%02d", $parents->children_count) }}</p>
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
        @foreach ($parents->children as $children)
            <div class="w-full sm:w-1/2 lg:w-1/3">
                <div class="bg-white rounded shadow overflow-hidden hover:shadow-md transition">
                    <div class="bg-purple-500 text-white text-center py-4">
                        <div class="text-lg uppercase font-bold">{{ $children->name }}</div>
                        <div class="text-sm opacity-80 mt-1">{{ $children->email }}</div>
                    </div>
                    <div class="px-6 py-5">
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-semibold">Class</span>
                                <span class="text-gray-700 font-bold">{{ $children->class->class_name }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-semibold">Roll No</span>
                                <span class="text-gray-700 font-bold">{{ $children->roll_number }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-semibold">Phone</span>
                                <span class="text-gray-700 font-bold">{{ $children->phone }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-semibold">Gender</span>
                                <span class="text-gray-700 font-bold">{{ $children->gender }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-semibold">DOB</span>
                                <span class="text-gray-700 font-bold">{{ $children->dateofbirth }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-semibold">Address</span>
                                <span class="text-gray-700 font-bold text-right max-w-[60%]">{{ $children->current_address }}</span>
                            </div>
                        </div>
                        <div class="mt-5 flex gap-4">
                            <a href="{{ route('attendance.show', $children->id) }}" class="flex-1 text-center bg-blue-500 hover:bg-blue-400 text-white text-xs uppercase font-semibold py-2 rounded">
                                Attendance
                            </a>
                            <a href="{{ route('mark.index') }}" class="flex-1 text-center bg-green-500 hover:bg-green-400 text-white text-xs uppercase font-semibold py-2 rounded">
                                Marks
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="mt-6">
    <div class="flex flex-wrap gap-6">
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
