<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    use HasFactory;
    protected $fillable = [
        'uuid',
        'company_id',
        'student_id',
        'name',
        'email',
        'phone',
        'street',
        'zipcode',
        'city',
        'countryCode',
    ];

    /**
     * Get the student that the guardian is responsible for.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the company associated with the guardian.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
