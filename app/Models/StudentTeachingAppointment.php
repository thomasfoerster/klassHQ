<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class StudentTeachingAppointment extends Model
{
    use HasFactory;

    protected $table = 'student_teaching_appointments';

    protected $fillable = [
        'uuid',
        'student_teaching_agreement_id',
        'student_id',
        'company_id',
        'date',
        'time',
        'duration',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    /**
     * Get the teaching agreement that owns the appointment.
     */
    public function teachingAgreement(): BelongsTo
    {
        return $this->belongsTo(StudentTeachingAgreement::class, 'student_teaching_agreement_id');
    }

    /**
     * Get the student that owns the appointment.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the company that owns the appointment.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
