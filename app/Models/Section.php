<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get the machines for the section.
     */
    public function machines(): HasMany
    {
        return $this->hasMany(Machine::class);
    }

    /**
     * Get the production reports for the section.
     */
    public function productionReports(): HasMany
    {
        return $this->hasManyThrough(ProductionReport::class, Machine::class);
    }
}



