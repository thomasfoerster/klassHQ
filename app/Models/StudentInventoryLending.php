<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentInventoryLending extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'company_id',
        'student_id',
        'inventory_id',
        'start_date',
        'end_date',
        'status'
    ];

    /**
     * Get the student that owns the lending.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the inventory item that is being lent.
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }
}
