<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; // Import Builder for type hinting
use Carbon\Carbon;


class Contract extends Model
{
    // If you have mass assignable attributes, list them here.
    // Example:
    // protected $fillable = [
    //     'employee_id',
    //     'designation_id',
    //     'start_date',
    //     'end_date',
    //     'rate',
    //     'rate_type',
    //     'status',
    // ];

    /**
     * Get the employee that owns the contract.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the designation that owns the contract.
     */
    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    /**
     * Scope a query to only include contracts within the current company context.
     * This is achieved by checking the associated designation's company context.
     */
    public function scopeInCompany(Builder $query): void // Type-hint $query as Eloquent Builder
    {
        // The fix is here: calling the 'inCompany' scope without the 'scope' prefix
        // on the Designation model's builder ($q).
        $query->whereHas('designation', function (Builder $q) { // Type-hint $q as Eloquent Builder
            $q->inCompany(); // Correct call to the local scope on Designation model
        });
    }

    /**
     * Get the duration of the contract in human-readable format.
     */
    public function getDurationAttribute(): string
    {
        // Ensure start_date and end_date are Carbon instances or convertible
        return Carbon::parse($this->start_date)->diffForHumans($this->end_date);
    }

    /**
     * Scope a query to search contracts by employee name.
     */
    public function scopeSearchByEmployee(Builder $query, string $name): void
    {
        $query->whereHas('employee', function (Builder $q) use ($name) { // Type-hint $q as Eloquent Builder
            $q->where('name', 'like', '%' . $name . '%');
        });
    }

    /**
     * Calculate total earnings for a given month/year based on contract rate.
     */
    public function getTotalEarnings(string $monthYear): float
    {
        return $this->rate_type === 'monthly' ? (float) $this->rate : (float) $this->rate * Carbon::parse($monthYear)->daysInMonth;
    }
}