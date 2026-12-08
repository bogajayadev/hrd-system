<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

// Aturan validasi yang dipakai bersama oleh Store & Update
class EmployeeRules
{
    public const STATUSES = ['active', 'inactive'];

    public const FIELDS = [
        'employee_code', 'fullname', 'email', 'phone', 'gender_id', 'date_of_birth', 'hire_date',
        'department_id', 'division_id', 'position_id', 'grade_id', 'regional_id',
        'bank_account', 'employment_status',
    ];

    // Field opsional (boleh kosong)
    public static function optional(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:20'],
            'gender_id' => ['nullable', 'integer', Rule::exists('genders', 'id')],
            'date_of_birth' => ['nullable', 'date'],
            'division_id' => ['nullable', 'integer', Rule::exists('divisions', 'id')],
            'department_id' => ['nullable', 'integer', Rule::exists('departments', 'id')],
            'position_id' => ['nullable', 'integer', Rule::exists('positions', 'id')],
            'grade_id' => ['nullable', 'integer', Rule::exists('grades', 'id')],
        ];
    }

    public static function messages(): array
    {
        return [
            'bank_account.regex' => 'The bank account must contain numbers only.',
        ];
    }
}
