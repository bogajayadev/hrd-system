<?php

namespace App\Services;

use App\Models\Employee;
use App\Repositories\EmployeeRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

// Logika bisnis karyawan; tulis data di dalam transaksi (auto rollback jika gagal)
class EmployeeService
{
    public function __construct(private EmployeeRepository $repository) {}

    public function create(array $data): Employee
    {
        return DB::transaction(fn () => $this->repository->create($data)->refresh());
    }

    public function getAll(int $skip = 0, int $limit = 100): Collection
    {
        return $this->repository->getAll($skip, $limit);
    }

    public function findById(int $id): ?Employee
    {
        return $this->repository->findById($id);
    }

    // Return null jika karyawan tidak ditemukan
    public function update(int $id, array $data): ?Employee
    {
        $employee = $this->repository->findById($id);

        if ($employee === null) {
            return null;
        }

        return DB::transaction(fn () => $this->repository->update($employee, $data)->refresh());
    }

    // Return false jika karyawan tidak ditemukan
    public function delete(int $id): bool
    {
        $employee = $this->repository->findById($id);

        if ($employee === null) {
            return false;
        }

        return DB::transaction(fn () => $this->repository->delete($employee));
    }
}
