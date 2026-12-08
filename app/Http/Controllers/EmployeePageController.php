<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Division;
use App\Models\Gender;
use App\Models\Grade;
use App\Models\Position;
use App\Models\Regional;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Halaman admin karyawan (Blade): list, tambah, ubah, hapus
class EmployeePageController extends Controller
{
    public function __construct(private EmployeeService $service) {}

    // GET /employees
    public function index(): View
    {
        return view('employees.index', [
            'employees' => $this->service->getAll(0, 100),
        ]);
    }

    // GET /employees/create
    public function create(): View
    {
        return view('employees.create', $this->masterData());
    }

    // POST /employees/create
    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    // GET /employees/{id}/edit
    public function edit(int $employee): View
    {
        $found = $this->service->findById($employee);

        abort_if($found === null, 404);

        return view('employees.edit', ['employee' => $found] + $this->masterData());
    }

    // PUT /employees/{id}
    public function update(UpdateEmployeeRequest $request, int $employee): RedirectResponse
    {
        abort_if($this->service->update($employee, $request->validated()) === null, 404);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    // DELETE /employees/{id}
    public function destroy(int $employee): RedirectResponse
    {
        abort_unless($this->service->delete($employee), 404);

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    // Pilihan dropdown dari tabel master (hanya yang aktif)
    private function masterData(): array
    {
        return [
            'genders' => Gender::active()->orderBy('name')->get(),
            'divisions' => Division::active()->orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'positions' => Position::active()->orderBy('name')->get(),
            'grades' => Grade::active()->orderBy('name')->get(),
            'regionals' => Regional::active()->orderBy('name')->get(),
        ];
    }
}
