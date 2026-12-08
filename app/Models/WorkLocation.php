<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// Master data: lokasi kerja per regional
class WorkLocation extends Model
{
    protected $table = 'work_locations';

    protected $fillable = ['regional_id', 'name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // Hanya data yang aktif
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function regional()
    {
        return $this->belongsTo(Regional::class);
    }
}
