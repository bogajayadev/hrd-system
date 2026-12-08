<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Validasi tambah karyawan (setara EmployeeCreate di versi Python)
class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Input kosong dari form diubah jadi null (seperti `value or None` di Python)
    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => $value === '' ? null : $value,
            $this->only(EmployeeRules::FIELDS)
        ));

        // Status default "active" jika tidak diisi
        $this->merge(['employment_status' => $this->input('employment_status') ?? 'active']);
    }

    public function rules(): array
    {
        return [
            'employee_code' => ['required', 'string', 'max:20', Rule::unique('employees')],
            'fullname' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:150', Rule::unique('employees')],
            'hire_date' => ['required', 'date'],
            'regional_id' => ['required', 'integer', Rule::exists('regionals', 'id')],
            'bank_account' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'employment_status' => ['required', Rule::in(EmployeeRules::STATUSES)],
        ] + EmployeeRules::optional();
    }

    public function messages(): array
    {
        return EmployeeRules::messages();
    }
}
