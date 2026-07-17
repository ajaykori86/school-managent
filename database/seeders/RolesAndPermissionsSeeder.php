<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Classes
        Permission::create(['name' => 'Manage Classes']);
        Permission::create(['name' => 'View Classes']);

        // Subjects
        Permission::create(['name' => 'Manage Subjects']);
        Permission::create(['name' => 'View Subjects']);

        // Teachers
        Permission::create(['name' => 'Manage Teachers']);

        // Parents
        Permission::create(['name' => 'Manage Parents']);

        // Students
        Permission::create(['name' => 'Manage Students']);

        // Attendance
        Permission::create(['name' => 'Take Attendance']);
        Permission::create(['name' => 'View Attendance']);

        // Classwork
        Permission::create(['name' => 'Manage Classwork']);
        Permission::create(['name' => 'View Classwork']);

        // Homework
        Permission::create(['name' => 'Manage Homework']);
        Permission::create(['name' => 'View Homework']);

        // Circulars
        Permission::create(['name' => 'Manage Circulars']);
        Permission::create(['name' => 'View Circulars']);

        // Holidays
        Permission::create(['name' => 'Manage Holidays']);
        Permission::create(['name' => 'View Holidays']);

        // Albums
        Permission::create(['name' => 'Manage Albums']);
        Permission::create(['name' => 'View Albums']);

        // Timetable
        Permission::create(['name' => 'Manage Timetable']);
        Permission::create(['name' => 'View Timetable']);

        // Exam Syllabus
        Permission::create(['name' => 'Manage Exam Syllabus']);
        Permission::create(['name' => 'View Exam Syllabus']);

        // Marks
        Permission::create(['name' => 'Manage Marks']);
        Permission::create(['name' => 'View Marks']);

        // Exam Timetable
        Permission::create(['name' => 'Manage Exam Timetable']);
        Permission::create(['name' => 'View Exam Timetable']);

        // Leave
        Permission::create(['name' => 'Manage Leaves']);
        Permission::create(['name' => 'Apply Leave']);

        // Fees
        Permission::create(['name' => 'Manage Fee Structure']);
        Permission::create(['name' => 'View Fee Structure']);
        Permission::create(['name' => 'Manage Fee Payments']);
        Permission::create(['name' => 'View Fee Payments']);
        Permission::create(['name' => 'View Own Fees']);

        // Roles & Permissions
        Permission::create(['name' => 'Manage Roles']);
        Permission::create(['name' => 'Manage Role Assignment']);

        // Create Roles and assign permissions
        $admin = Role::create(['name' => 'Admin']);
        $admin->givePermissionTo(Permission::all());

        $teacher = Role::create(['name' => 'Teacher']);
        $teacher->givePermissionTo([
            'View Classes',
            'View Subjects',
            'Take Attendance',
            'Manage Classwork',
            'View Classwork',
            'Manage Homework',
            'View Homework',
            'View Circulars',
            'View Holidays',
            'View Albums',
            'Manage Timetable',
            'View Timetable',
            'View Exam Syllabus',
            'View Marks',
            'View Exam Timetable',
            'Apply Leave',
        ]);

        $parent = Role::create(['name' => 'Parent']);
        $parent->givePermissionTo([
            'View Classes',
            'View Circulars',
            'View Holidays',
            'View Albums',
            'View Timetable',
            'View Exam Syllabus',
            'View Marks',
            'View Exam Timetable',
            'View Classwork',
            'View Homework',
            'View Own Fees',
        ]);

        $student = Role::create(['name' => 'Student']);
        $student->givePermissionTo([
            'View Circulars',
            'View Holidays',
            'View Albums',
            'View Timetable',
            'View Exam Syllabus',
            'View Marks',
            'View Exam Timetable',
            'View Classwork',
            'View Homework',
            'Apply Leave',
            'View Own Fees',
        ]);
    }
}
