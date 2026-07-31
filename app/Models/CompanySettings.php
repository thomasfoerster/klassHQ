<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySettings extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'waitinglist_active',
        'waitinglist_slug',
        'waitinglist_offerings',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'waitinglist_active' => 'boolean',
        'waitinglist_offerings' => 'array',
    ];

    /**
     * Get the company that owns the settings.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
