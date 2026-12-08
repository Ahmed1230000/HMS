<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'department_id',
    'name',
    'code',
    'level',
    'is_root',
    'description',
])]
class JobPosition extends Model
{
    protected $table = 'job_positions';

    protected $casts =  [
        'is_root' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'job_position_id');
    }

    public function rootEmployees(): HasMany
    {
        return $this->employees()
            ->whereNull('parent_id')
            ->where('is_active', true);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
