<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; // Import Builder

class Employee extends Model
{
    protected $fillable = [
        'name',
        'email',
        'designation_id',
        'department_id', // Consider if this is redundant if derived from designation
        'address',
    ];

    // Relationship to Designation
    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    // IMPORTANT: Remove or fix this if you have a direct 'department_id' on 'employees' table.
    // If department is always accessed via designation, this method is not needed
    // or should be changed to: return $this->designation->department(); (if calling as a property)
    // or $this->designation()->hasOne(Department::class); (if it's a specific relationship type)
    // For clarity and to avoid potential issues, I've commented out your original.
    /*
    public function department()
    {
        return $this->designation()->department();
    }
    */

    /**
     * Scope a query to only include employees within the current company context.
     * This is achieved by checking the associated designation's company context.
     */
    public function scopeInCompany(Builder $query): void // Consistent casing: InCompany
    {
        // Use whereHas to filter based on the 'designation' relationship
        $query->whereHas('designation', function (Builder $q) {
            // Call the 'inCompany' scope directly on the Designation model's builder
            $q->inCompany();
        });
    }

    /**
     * Scope a query to search employees by name.
     */
    public function scopeSearchByName(Builder $query, string $name): void
    {
        $query->where('name', 'like', '%' . $name . '%');
    }

    // Relationship to Salaries
    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }

    // Relationship to Payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Relationship to Contracts
    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    /**
     * Get the active contract for the employee within a given date range.
     */
    public function getActiveContaract($start_date = null, $end_date = null, $contract=null)
    {
        $start_date = $start_date ?? now()->startOfMonth();
        $end_date = $end_date ?? now()->endOfMonth();

        return $this->contracts()
            ->where('start_date', '<=', $end_date)
            ->where('end_date', '>=', $start_date)
            ->where('status', 'active')
            ->first();
    }
}