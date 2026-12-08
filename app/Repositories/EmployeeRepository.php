<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

// Akses data karyawan ke database (query saja, tanpa logika bisnis)
class EmployeeRepository
{
    // Relasi yang ikut dimuat agar tidak N+1 query
    private const RELATIONS = ['gender', 'department', 'division', 'position', 'grade', 'regional'];

    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    public function getAll(int $skip = 0, int $limit = 100): Collection
    {
        return Employee::with(self::RELATIONS)
            ->orderBy('id')
            ->skip($skip)
            ->take($limit)
            ->get();
    }

    public function findById(int $id): ?Employee
    {
        return Employee::with(self::RELATIONS)->find($id);
    }

    public function update(Employee $employee, array $data): Employee
    {
        $employee->update($data);

        return $employee;
    }

    public function delete(Employee $employee): bool
    {
        return (bool) $employee->delete();
    }
}
