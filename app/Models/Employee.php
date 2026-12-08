<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Data karyawan, relasi ke tabel master lewat *_id
class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'employee_code',
        'fullname',
        'email',
        'phone',
        'gender_id',
        'date_of_birth',
        'hire_date',
        'department_id',
        'division_id',
        'position_id',
        'grade_id',
        'regional_id',
        'bank_account',
        'employment_status',
    ];

    // Default sama seperti kolom di database
    protected $attributes = [
        'employment_status' => 'active',
    ];

    protected $casts = [
        'date_of_birth' => 'date:Y-m-d',
        'hire_date' => 'date:Y-m-d',
    ];

    public function gender()
    {
        return $this->belongsTo(Gender::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function regional()
    {
        return $this->belongsTo(Regional::class);
    }
}
