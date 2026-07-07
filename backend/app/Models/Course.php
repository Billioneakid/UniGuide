<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable =[
        'department_id',
        'name',
        'code',
        'duration_year',
        'description',
        'is_active',
    ];

    /**
     * course belongs to one department
     */
    public function department():BelongsTo
    {
        return $this->belongsTo(Department::class);

    }

    /**
     * course can have many students
     * studentprofile(later)
     */
    public function studentProfiles(): HasMany
    {
        return $this->hasMany(StudentProfile::class);
    }
}
