<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->uuid) {
                $model->uuid = (string) Str::uuid();
            }
        });

        static::created(function ($model) {
            $model->generateAppointments();
        });

        static::updated(function ($model) {
            if ($model->wasChanged(['start_date', 'end_date', 'interval', 'weekday', 'time', 'duration'])) {
                $model->appointments()->delete();
                $model->generateAppointments();
            }
        });
    }

    /**
     * Get the student that owns the agreement.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the appointments for this teaching agreement.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(StudentTeachingAppointment::class);
    }

    /**
     * Check if the agreement is active.
     */
    public function isActive(): bool
    {
        return $this->start_date->isPast() && $this->end_date->isFuture();
    }

    /**
     * Generate appointments based on the teaching agreement.
     */
    public function generateAppointments(): void
    {
        $startDate = $this->start_date;
        $endDate = $this->end_date;
        $interval = $this->interval;
        $weekday = $this->weekday;
        
        $currentDate = $startDate->copy();
        while ($currentDate->dayOfWeek != $weekday) {
            $currentDate->addDay();
        }
        
        while ($currentDate->lte($endDate)) {
            $this->appointments()->create([
                'student_id' => $this->student_id,
                'company_id' => $this->company_id,
                'date' => $currentDate->toDateString(),
                'time' => $this->time->format('H:i:s'),
                'duration' => $this->duration,
            ]);
            
            if ($interval === 'weekly') {
                $currentDate->addWeek();
            } elseif ($interval === 'biweekly') {
                $currentDate->addWeeks(2);
            } elseif ($interval === 'monthly') {
                $currentDate->addMonth();
            }
        }
    }
}
