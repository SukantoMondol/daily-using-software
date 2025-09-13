<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id',
        'name',
        'standard_hourly_speed',
        'uom',
    ];

    protected $casts = [
        'standard_hourly_speed' => 'decimal:2',
    ];

    /**
     * Get the section that owns the machine.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the production reports for the machine.
     */
    public function productionReports(): HasMany
    {
        return $this->hasMany(ProductionReport::class);
    }

    /**
     * Get the latest production report for the machine.
     */
    public function latestReport()
    {
        return $this->hasOne(ProductionReport::class)->latest('report_date');
    }
}



