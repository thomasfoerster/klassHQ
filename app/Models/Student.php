<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    /**
     * Get the company teaching the student.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

}
