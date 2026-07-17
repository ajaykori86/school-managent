<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $user = User::create([
            'name'       => 'Admin',
            'email'      => 'admin@gmail.com',
            'password'   => Hash::make('admin123'),
            'created_at' => now(),
        ]);
        $user->assignRole('Admin');

        $user2 = User::create([
            'name'       => 'Teacher',
            'email'      => 'teacher@gmail.com',
            'password'   => Hash::make('teacher123'),
            'created_at' => now(),
        ]);
        $user2->assignRole('Teacher');

        $user3 = User::create([
            'name'       => 'Parent',
            'email'      => 'parent@gmail.com',
            'password'   => Hash::make('parent123'),
            'created_at' => now(),
        ]);
        $user3->assignRole('Parent');

        $user4 = User::create([
            'name'       => 'Student',
            'email'      => 'student@gmail.com',
            'password'   => Hash::make('student123'),
            'created_at' => now(),
        ]);
        $user4->assignRole('Student');

        DB::table('teachers')->insert([
            [
                'user_id'           => $user2->id,
                'gender'            => 'male',
                'phone'             => '09120118832',
                'dateofbirth'       => '1993-04-11',
                'current_address'   => 'Himamaylan City',
                'permanent_address' => 'Himamaylan City',
                'created_at'        => now(),
            ],
        ]);

        DB::table('parents')->insert([
            [
                'user_id'           => $user3->id,
                'name'              => 'Parent',
                'email'             => 'parent@gmail.com',
                'gender'            => 'male',
                'phone'             => '09123452821',
                'current_address'   => 'Kabankalan City',
                'permanent_address' => 'Kabankalan City',
                'created_at'        => now(),
            ],
        ]);

        DB::table('grades')->insert([
            'teacher_id'        => 1,
            'class_numeric'     => 1,
            'class_name'        => 'One',
            'class_description' => 'class one',
        ]);

        DB::table('students')->insert([
            [
                'user_id'           => $user4->id,
                'parent_id'         => 1,
                'class_id'          => 1,
                'name'              => 'Student',
                'email'             => 'student@gmail.com',
                'roll_number'       => 1,
                'gender'            => 'male',
                'phone'             => '09120345222',
                'dateofbirth'       => '1993-04-11',
                'current_address'   => 'Bago City',
                'permanent_address' => 'Bago City',
                'created_at'        => now(),
            ],
        ]);

        // Sample Fee Structures
        $academicYear = date('Y') . '-' . (date('Y') + 1);
        DB::table('fee_structures')->insert([
            ['class_id' => 1, 'fee_type' => 'Tuition Fee', 'amount' => 5000, 'academic_year' => $academicYear, 'due_date' => date('Y-m-d', strtotime('+1 month')), 'created_at' => now(), 'updated_at' => now()],
            ['class_id' => 1, 'fee_type' => 'Exam Fee', 'amount' => 1000, 'academic_year' => $academicYear, 'due_date' => date('Y-m-d', strtotime('+2 months')), 'created_at' => now(), 'updated_at' => now()],
            ['class_id' => 1, 'fee_type' => 'Library Fee', 'amount' => 500, 'academic_year' => $academicYear, 'due_date' => date('Y-m-d', strtotime('+1 month')), 'created_at' => now(), 'updated_at' => now()],
            ['class_id' => 1, 'fee_type' => 'Transport Fee', 'amount' => 2000, 'academic_year' => $academicYear, 'due_date' => date('Y-m-d', strtotime('+3 months')), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Sample Fee Payment (student 1 pays tuition partially)
        DB::table('fee_payments')->insert([
            'student_id'       => 1,
            'fee_structure_id' => 1,
            'amount_paid'      => 3000,
            'payment_date'     => date('Y-m-d'),
            'payment_method'   => 'cash',
            'receipt_number'   => 'REC-001',
            'remarks'          => 'First installment',
            'created_by'       => $user->id,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
}
