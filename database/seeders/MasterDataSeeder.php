<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Division;
use App\Models\Gender;
use Illuminate\Database\Seeder;

// Data master awal (sama dengan seed di versi Python). Aman dijalankan berulang.
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Male', 'Female'] as $name) {
            Gender::firstOrCreate(['name' => $name]);
        }

        // Divisi => daftar departemen
        $divisions = [
            'IT' => ['IT Development', 'IT Support', 'IT Infrastructure', 'Data Analyst'],
            'Finance' => ['Finance', 'Accounting', 'Tax', 'Treasury'],
            'Kitchen' => ['Kitchen Production', 'Research & Development', 'Quality Control'],
            'Operational' => ['Operations Management', 'Outlet Operations', 'Operational Support'],
            'Purchasing' => ['Purchasing', 'Logistics', 'Warehouse'],
            'HRD' => ['Human Resources', 'Payroll', 'Training & Development'],
            'Security' => ['Security Operations'],
            'Executive Office' => ['CEO Office', 'COO Office'],
        ];

        foreach ($divisions as $divisionName => $departments) {
            $division = Division::firstOrCreate(['name' => $divisionName]);

            foreach ($departments as $departmentName) {
                Department::firstOrCreate(['division_id' => $division->id, 'name' => $departmentName]);
            }
        }
    }
}
