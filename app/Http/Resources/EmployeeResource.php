<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Format JSON karyawan (setara EmployeeResponse): id + nama master data
class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee_code' => $this->employee_code,
            'fullname' => $this->fullname,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender_id' => $this->gender_id,
            'gender' => $this->gender?->name,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'hire_date' => $this->hire_date?->format('Y-m-d'),
            'division_id' => $this->division_id,
            'division' => $this->division?->name,
            'department_id' => $this->department_id,
            'department' => $this->department?->name,
            'position_id' => $this->position_id,
            'position' => $this->position?->name,
            'grade_id' => $this->grade_id,
            'grade' => $this->grade?->name,
            'regional_id' => $this->regional_id,
            'regional' => $this->regional?->name,
            'bank_account' => $this->bank_account,
            'employment_status' => $this->employment_status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
