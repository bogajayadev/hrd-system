<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Master data: departemen (milik satu divisi)
class Department extends Model
{
    protected $table = 'departments';

    protected $fillable = ['division_id', 'name'];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
