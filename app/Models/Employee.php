<?php

namespace App\Models;

use App\Domains\Employee\Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;

#[Fillable([
    'user_id',
    'department_id',
    'parent_id',
    'job_position_id',
    'employee_number',
    'name',
    'phone',
    'email',
    'gender',
    'date_of_birth',
    'national_id',
    'address',
    'hire_date',
    'job_title',
    'is_active',
    'created_by',
])]
class Employee extends Model
{
    use HasFactory, SoftDeletes, NodeTrait;

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date'     => 'date',
        'is_active'     => 'boolean',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'deleted_at'    => 'datetime',
    ];

    protected static function newFactory()
    {
        return EmployeeFactory::new();
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class, 'job_position_id');
    }

    public function doctorProfile(): HasOne
    {
        return $this->hasOne(DoctorProfile::class, 'employee_id');
    }
}
