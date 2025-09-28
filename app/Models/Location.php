<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['name', 'company_id'];

    protected static function booted(): void
    {
        static::creating(function (Location $location) {
            if (auth()->check()) {
                $location->company_id = auth()->user()->company_id;
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}


