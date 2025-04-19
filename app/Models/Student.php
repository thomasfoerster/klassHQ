<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    public function guardians()
    {
        return $this->hasMany(Guardian::class);
    }
    
    /**
     * Get the attendance records for the student.
     */
    public function attendances()
    {
        return $this->hasMany(StudentAttendance::class);
    }
    
    /**
     * Get the lendings for this student.
     */
    public function lendings()
    {
        return $this->hasMany(StudentInventoryLending::class);
    }
}
