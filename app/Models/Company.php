<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @method static Company create(array $attributes = [])
 * @method static Company|null find($id)
 * @method static Company findOrFail($id)
 */
class Company extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'street',
        'zipcode',
        'city',
        'country_code',
        'vat_id',
    ];
    
    /**
     * Get the user that owns the company.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get students of this company
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class);
    }

    /**
     * Get inventory items of this company
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * Get the settings associated with the company.
     */
    public function settings()
    {
        return $this->hasOne(CompanySettings::class);
    }
    
    /**
     * Get the waiting list entries for this company.
     */
    public function waitingListEntries()
    {
        return $this->hasMany(WaitingListEntry::class);
    }
}
