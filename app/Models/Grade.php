<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// Master data: grade/golongan karyawan
class Grade extends Model
{
    protected $table = 'grades';

    protected $fillable = ['name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // Hanya data yang aktif
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
