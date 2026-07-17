<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\RoleAssign;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ParentsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CircularController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ExamSyllabusController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\ClassworkController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\ExamTimetableController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\FeePaymentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
Route::post('/email/resend', [VerificationController::class, 'sendVerificationEmail'])->middleware(['throttle:6,1'])->name('verification.resend');

// Application Routes
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
Route::get('/profile/edit', [HomeController::class, 'profileEdit'])->name('profile.edit');
Route::put('/profile/update', [HomeController::class, 'profileUpdate'])->name('profile.update');
Route::get('/profile/changepassword', [HomeController::class, 'changePasswordForm'])->name('profile.change.password');
Route::post('/profile/changepassword', [HomeController::class, 'changePassword'])->name('profile.changepassword');

// Admin Routes
Route::group(['middleware' => ['auth', 'role:Admin']], function () {
    Route::get('/roles-permissions', [RolePermissionController::class, 'roles'])->name('roles-permissions');
    Route::get('/role-create', [RolePermissionController::class, 'createRole'])->name('role.create');
    Route::post('/role-store', [RolePermissionController::class, 'storeRole'])->name('role.store');
    Route::get('/role-edit/{id}', [RolePermissionController::class, 'editRole'])->name('role.edit');
    Route::put('/role-update/{id}', [RolePermissionController::class, 'updateRole'])->name('role.update');

    Route::get('/permission-create', [RolePermissionController::class, 'createPermission'])->name('permission.create');
    Route::post('/permission-store', [RolePermissionController::class, 'storePermission'])->name('permission.store');
    Route::get('/permission-edit/{id}', [RolePermissionController::class, 'editPermission'])->name('permission.edit');
    Route::put('/permission-update/{id}', [RolePermissionController::class, 'updatePermission'])->name('permission.update');

    Route::get('assign-subject-to-class/{id}', [GradeController::class, 'assignSubject'])->name('class.assign.subject');
    Route::post('assign-subject-to-class/{id}', [GradeController::class, 'storeAssignedSubject'])->name('store.class.assign.subject');

    Route::resource('assignrole', RoleAssign::class);
    Route::resource('classes', GradeController::class);
    Route::resource('subject', SubjectController::class);
    Route::resource('teacher', TeacherController::class);
    Route::resource('parents', ParentsController::class);
    Route::resource('student', StudentController::class);
    Route::get('student-next-roll/{classId}', [StudentController::class, 'getNextRollNumber'])->name('student.next-roll');
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/select-class', [AttendanceController::class, 'selectClass'])->name('attendance.select-class');
    Route::get('admin/attendance-create/{classid}', [AttendanceController::class, 'createByTeacher'])->name('admin.attendance.create');
    Route::post('admin/attendance', [AttendanceController::class, 'store'])->name('admin.attendance.store');

    // Circular
    Route::resource('circular', CircularController::class)->except(['show']);

    // Holiday
    Route::resource('holiday', HolidayController::class)->except(['show']);

    // Album
    Route::resource('album', AlbumController::class);
    Route::delete('album-photo/{photo}', [AlbumController::class, 'destroyPhoto'])->name('album.photo.destroy');

    // Exam Syllabus
    Route::resource('exam-syllabus', ExamSyllabusController::class)->except(['show']);
    Route::get('exam-syllabus/{examSyllabus}/download', [ExamSyllabusController::class, 'download'])->name('exam-syllabus.download');

    // Marks
    Route::resource('mark', MarkController::class)->except(['show']);
    Route::get('mark-students/{classId}', [MarkController::class, 'getStudents'])->name('mark.students');

    // Exam Timetable
    Route::resource('exam-timetable', ExamTimetableController::class)->except(['show']);

    // Leave management - admin approve/reject
    Route::post('leave/{leave}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
    Route::post('leave/{leave}/reject', [LeaveController::class, 'reject'])->name('leave.reject');

    // Fee Management
    Route::prefix('admin')->as('admin.')->group(function () {
        Route::resource('fee-structure', FeeStructureController::class)->except(['show']);
        Route::resource('fee-payment', FeePaymentController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::get('fee-status', [FeePaymentController::class, 'studentStatus'])->name('fee-status');
        Route::get('fee-status/{student}', [FeePaymentController::class, 'showStudentStatus'])->name('fee-status.show');
    });
});

// Teacher Routes
Route::group(['middleware' => ['auth', 'role:Teacher']], function () {
    Route::post('attendance', [AttendanceController::class, 'store'])->name('teacher.attendance.store');
    Route::get('attendance-create/{classid}', [AttendanceController::class, 'createByTeacher'])->name('teacher.attendance.create');

    // Classwork (teacher)
    Route::resource('classwork', ClassworkController::class)->except(['show']);

    // Homework (teacher)
    Route::resource('homework', HomeworkController::class)->except(['show']);
});

// Admin & Teacher Routes (Timetable CRUD)
Route::group(['middleware' => ['auth', 'role_or_permission:Admin|Teacher']], function () {
    Route::resource('timetable', TimetableController::class)->except(['show']);
    Route::post('timetable/check-teacher-availability', [TimetableController::class, 'checkTeacherAvailability'])->name('timetable.check-availability');
});

// Shared View Routes (Admin, Parent, Student, Teacher)
Route::group(['middleware' => ['auth', 'role_or_permission:Admin|Parent|Student|Teacher']], function () {
    // Circulars (view only)
    Route::get('circular', [CircularController::class, 'index'])->name('circular.index');

    // Holidays (view only)
    Route::get('holiday', [HolidayController::class, 'index'])->name('holiday.index');

    // Albums (view only)
    Route::get('album', [AlbumController::class, 'index'])->name('album.index');
    Route::get('album/{album}', [AlbumController::class, 'show'])->name('album.show');

    // Exam Syllabus (view only)
    Route::get('exam-syllabus', [ExamSyllabusController::class, 'index'])->name('exam-syllabus.index');
    Route::get('exam-syllabus/{examSyllabus}/download', [ExamSyllabusController::class, 'download'])->name('exam-syllabus.download');

    // Exam Timetable (view only)
    Route::get('exam-timetable', [ExamTimetableController::class, 'index'])->name('exam-timetable.index');

    // Marks (view only)
    Route::get('mark', [MarkController::class, 'index'])->name('mark.index');

    // Classwork (view only)
    Route::get('classwork', [ClassworkController::class, 'index'])->name('classwork.index');

    // Homework (view only)
    Route::get('homework', [HomeworkController::class, 'index'])->name('homework.index');
});

// Leave Routes (Admin + Student)
Route::group(['middleware' => ['auth', 'role_or_permission:Admin|Student']], function () {
    Route::get('leave', [LeaveController::class, 'index'])->name('leave.index');
    Route::get('leave/create', [LeaveController::class, 'create'])->name('leave.create');
    Route::post('leave', [LeaveController::class, 'store'])->name('leave.store');
    Route::get('leave/{leave}', [LeaveController::class, 'show'])->name('leave.show');
    Route::delete('leave/{leave}', [LeaveController::class, 'destroy'])->name('leave.destroy');
});

// Parent Routes
Route::group(['middleware' => ['auth', 'role:Parent']], function () {
    Route::get('attendance/{student}', [AttendanceController::class, 'show'])->name('attendance.show');
    Route::get('child-fees', [FeePaymentController::class, 'studentStatus'])->name('parent.my-fees');
    Route::get('child-fees/{student}', [FeePaymentController::class, 'showStudentStatus'])->name('parent.my-fees.show');
});

// Student Routes
Route::group(['middleware' => ['auth', 'role:Student']], function () {
    Route::get('my-fees', [FeePaymentController::class, 'studentStatus'])->name('student.my-fees');
    Route::get('my-fees/{student}', [FeePaymentController::class, 'showStudentStatus'])->name('student.my-fees.show');
});
