<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentTeachingAgreement extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'company_id',
        'student_id',
        'title',
        'start_date',
        'end_date',
        'interval',
        'weekday',
        'time',
        'duration',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'time' => 'datetime',
    ];

    /**
     * Get the student that owns the agreement.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Check if the agreement is active.
     */
    public function isActive(): bool
    {
        return $this->start_date->isPast() && $this->end_date->isFuture();
    }
}
