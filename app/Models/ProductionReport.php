<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ProductionReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'report_date',
        'shift',
        'total_available_days',
        'total_available_time_minutes',
        'total_unplanned_time_minutes',
        'unplanned_percent',
        'total_planned_time_minutes',
        'total_mr_num',
        'std_mr_time_minutes',
        'total_mr_time_minutes',
        'available_production_time_minutes',
        'production_time_percent',
        'uom_production',
        'expected_production',
        'actual_production',
        'actual_hourly_speed',
        'achievement_percent',
        'required_manpower',
        'availe_manpower',
        'availe_jpp_cpp',
        'availe_contract_labour',
        'total_labour',
        'remarks',
    ];

    protected $casts = [
        'report_date' => 'date',
        'unplanned_percent' => 'decimal:2',
        'production_time_percent' => 'decimal:2',
        'expected_production' => 'decimal:2',
        'actual_production' => 'decimal:2',
        'actual_hourly_speed' => 'decimal:2',
        'achievement_percent' => 'decimal:2',
    ];

    /**
     * Get the machine that owns the production report.
     */
    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    /**
     * Get the section through the machine.
     */
    public function section()
    {
        return $this->machine->section();
    }

    /**
     * Convert minutes to HH:MM format
     */
    public function formatTime($minutes)
    {
        if ($minutes == 0) return '0:00';
        
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        
        return sprintf('%d:%02d', $hours, $mins);
    }

    /**
     * Accessor for formatted total available time
     */
    public function getFormattedTotalAvailableTimeAttribute()
    {
        return $this->formatTime($this->total_available_time_minutes);
    }

    /**
     * Accessor for formatted total unplanned time
     */
    public function getFormattedTotalUnplannedTimeAttribute()
    {
        return $this->formatTime($this->total_unplanned_time_minutes);
    }

    /**
     * Accessor for formatted total planned time
     */
    public function getFormattedTotalPlannedTimeAttribute()
    {
        return $this->formatTime($this->total_planned_time_minutes);
    }

    /**
     * Accessor for formatted available production time
     */
    public function getFormattedAvailableProductionTimeAttribute()
    {
        return $this->formatTime($this->available_production_time_minutes);
    }

    /**
     * Accessor for formatted standard MR time
     */
    public function getFormattedStdMrTimeAttribute()
    {
        return $this->formatTime($this->std_mr_time_minutes);
    }

    /**
     * Accessor for formatted total MR time
     */
    public function getFormattedTotalMrTimeAttribute()
    {
        return $this->formatTime($this->total_mr_time_minutes);
    }

    /**
     * Accessor for achievement status (color class)
     */
    public function getAchievementStatusAttribute()
    {
        if ($this->achievement_percent >= 100) {
            return 'success';
        } elseif ($this->achievement_percent >= 50) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('report_date', [$startDate, $endDate]);
    }

    /**
     * Scope for filtering by shift
     */
    public function scopeShift($query, $shift)
    {
        if ($shift && $shift !== 'all') {
            return $query->where('shift', $shift);
        }
        return $query;
    }

    /**
     * Scope for filtering by section
     */
    public function scopeBySection($query, $sectionId)
    {
        if ($sectionId && $sectionId !== 'all') {
            return $query->whereHas('machine', function ($q) use ($sectionId) {
                $q->where('section_id', $sectionId);
            });
        }
        return $query;
    }

    /**
     * Scope for filtering by machine
     */
    public function scopeByMachine($query, $machineId)
    {
        if ($machineId && $machineId !== 'all') {
            return $query->where('machine_id', $machineId);
        }
        return $query;
    }
}



