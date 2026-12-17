<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorProfile extends Model
{
    protected $primaryKey = 'employee_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'employee_id',
        'license_number',
        'specialization',
        'bio',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
