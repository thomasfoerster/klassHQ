<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitingListEntry extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'company_id',
        'name',
        'email',
        'phone',
        'street',
        'zipcode',
        'city',
        'country_code',
        'teaching_lesson',
    ];
    
    /**
     * Get the company that owns the waiting list entry.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    /**
     * Boot function from Laravel.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->uuid = $model->uuid ?? (string) \Illuminate\Support\Str::uuid();
        });
    }
    
    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
