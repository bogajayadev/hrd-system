<?php

use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Gender;
use App\Models\Regional;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Data master minimal untuk setiap test
beforeEach(function () {
    $this->gender = Gender::create(['name' => 'Male']);
    $this->division = Division::create(['name' => 'IT']);
    $this->department = Department::create(['name' => 'IT Support', 'division_id' => $this->division->id]);
    $this->regional = Regional::create(['name' => 'Jakarta']);
});

function employeePayload(array $overrides = []): array
{
    return array_merge([
        'employee_code' => 'EMP001',
        'fullname' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'hire_date' => '2026-01-10',
        'regional_id' => test()->regional->id,
        'bank_account' => '1234567890',
    ], $overrides);
}

it('creates an employee with default active status', function () {
    $this->postJson('/api/employees', employeePayload([
        'gender_id' => $this->gender->id,
        'division_id' => $this->division->id,
        'department_id' => $this->department->id,
    ]))
        ->assertCreated()
        ->assertJsonPath('employee_code', 'EMP001')
        ->assertJsonPath('employment_status', 'active')
        ->assertJsonPath('regional', 'Jakarta')
        ->assertJsonPath('department', 'IT Support');

    expect(Employee::count())->toBe(1);
});

it('rejects invalid data', function () {
    $this->postJson('/api/employees', employeePayload(['bank_account' => '12ab', 'email' => 'bukan-email']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['bank_account', 'email']);
});

it('rejects duplicate employee code', function () {
    $this->postJson('/api/employees', employeePayload())->assertCreated();
    $this->postJson('/api/employees', employeePayload(['email' => 'lain@example.com']))
        ->assertJsonValidationErrors(['employee_code']);
});

it('lists employees with skip and limit', function () {
    foreach (range(1, 3) as $i) {
        $this->postJson('/api/employees', employeePayload([
            'employee_code' => "EMP00$i",
            'email' => "user$i@example.com",
        ]))->assertCreated();
    }

    $this->getJson('/api/employees?skip=1&limit=1')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.employee_code', 'EMP002');
});

it('shows, updates and deletes an employee', function () {
    $id = $this->postJson('/api/employees', employeePayload())->json('id');

    $this->getJson("/api/employees/$id")->assertOk()->assertJsonPath('fullname', 'Budi Santoso');

    $this->patchJson("/api/employees/$id", ['fullname' => 'Budi S.', 'employment_status' => 'inactive'])
        ->assertOk()
        ->assertJsonPath('fullname', 'Budi S.')
        ->assertJsonPath('employment_status', 'inactive')
        ->assertJsonPath('email', 'budi@example.com');

    $this->deleteJson("/api/employees/$id")->assertNoContent();
    $this->getJson("/api/employees/$id")->assertNotFound();
});
