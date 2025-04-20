<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'uuid',
        'company_id',
        'name',
        'email',
        'phone',
        'street',
        'zipcode',
        'city',
        'countryCode',
    ];

    /**
     * Get the company teaching the student.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the guardians for the student.
     */
    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }
    
    /**
     * Get the attendance records for the student.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class);
    }
    
    /**
     * Get the lendings for this student.
     */
    public function lendings(): HasMany
    {
        return $this->hasMany(StudentInventoryLending::class);
    }
    
    /**
     * Get the teaching agreements for this student.
     */
    public function teachingAgreements(): HasMany
    {
        return $this->hasMany(StudentTeachingAgreement::class);
    }
}
