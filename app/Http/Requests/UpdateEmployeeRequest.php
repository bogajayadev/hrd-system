<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Validasi ubah karyawan (setara EmployeeUpdate): hanya field yang dikirim yang dicek
class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => $value === '' ? null : $value,
            $this->only(EmployeeRules::FIELDS)
        ));
    }

    public function rules(): array
    {
        // Abaikan data milik karyawan ini saat cek unik
        $id = $this->route('employee');

        return [
            'employee_code' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('employees')->ignore($id)],
            'fullname' => ['sometimes', 'required', 'string', 'max:200'],
            'email' => ['sometimes', 'required', 'email', 'max:150', Rule::unique('employees')->ignore($id)],
            'hire_date' => ['sometimes', 'required', 'date'],
            'regional_id' => ['sometimes', 'required', 'integer', Rule::exists('regionals', 'id')],
            'bank_account' => ['sometimes', 'required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'employment_status' => ['sometimes', 'required', Rule::in(EmployeeRules::STATUSES)],
        ] + EmployeeRules::optional();
    }

    public function messages(): array
    {
        return EmployeeRules::messages();
    }
}
