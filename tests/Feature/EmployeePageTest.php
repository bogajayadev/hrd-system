<?php

use App\Models\Employee;
use App\Models\Regional;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->regional = Regional::create(['name' => 'Bandung']);
});

it('shows the employee list and create form', function () {
    $this->get('/employees')->assertOk()->assertSee('Employee List')->assertSee('No employee records found.');
    $this->get('/employees/create')->assertOk()->assertSee('Add New Employee')->assertSee('Bandung');
});

it('creates an employee from the form', function () {
    $this->post('/employees/create', [
        'employee_code' => 'EMP010',
        'fullname' => 'Siti Aminah',
        'email' => 'siti@example.com',
        'phone' => '',
        'hire_date' => '2026-02-01',
        'regional_id' => $this->regional->id,
        'bank_account' => '987654',
        'employment_status' => 'active',
    ])->assertRedirect('/employees');

    $this->get('/employees')->assertSee('Siti Aminah')->assertSee('Bandung');
    expect(Employee::first()->phone)->toBeNull();
});

it('shows errors when the form is invalid', function () {
    $this->from('/employees/create')
        ->post('/employees/create', ['fullname' => 'Tanpa Kode'])
        ->assertRedirect('/employees/create')
        ->assertSessionHasErrors(['employee_code', 'email', 'hire_date', 'regional_id', 'bank_account']);
});

it('edits and deletes an employee from the pages', function () {
    $employee = Employee::create([
        'employee_code' => 'EMP020',
        'fullname' => 'Andi',
        'email' => 'andi@example.com',
        'hire_date' => '2026-03-01',
        'regional_id' => $this->regional->id,
        'bank_account' => '111',
    ]);

    $this->get("/employees/{$employee->id}/edit")->assertOk()->assertSee('value="EMP020"', false);

    $this->put("/employees/{$employee->id}", [
        'employee_code' => 'EMP020',
        'fullname' => 'Andi Wijaya',
        'email' => 'andi@example.com',
        'hire_date' => '2026-03-01',
        'regional_id' => $this->regional->id,
        'bank_account' => '111',
        'employment_status' => 'inactive',
    ])->assertRedirect('/employees');

    expect($employee->fresh()->fullname)->toBe('Andi Wijaya');

    $this->delete("/employees/{$employee->id}")->assertRedirect('/employees');
    expect(Employee::count())->toBe(0);
});
