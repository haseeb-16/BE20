<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $engineering = Department::firstOrCreate(['name' => 'Engineering']);
        $hr = Department::firstOrCreate(['name' => 'Human Resources']);

        $developer = Designation::firstOrCreate(['title' => 'Software Engineer']);
        $hrOfficer = Designation::firstOrCreate(['title' => 'HR Officer']);

        Employee::updateOrCreate(
            ['employee_code' => 'EMP-0001'],
            [
                'name' => 'Ayesha Khan',
                'email' => 'ayesha@example.com',
                'department_id' => $engineering->id,
                'designation_id' => $developer->id,
                'is_active' => true,
            ]
        );

        Employee::updateOrCreate(
            ['employee_code' => 'EMP-0002'],
            [
                'name' => 'Ali Raza',
                'email' => 'ali@example.com',
                'department_id' => $hr->id,
                'designation_id' => $hrOfficer->id,
                'is_active' => false,
            ]
        );
    }
}
