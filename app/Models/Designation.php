<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; // Import Builder

class Designation extends Model
{
    protected $fillable =[
        'name',
        'department_id',
         'company_id',
    ];

    // Relationship to Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Relationship to Employees
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Scope a query to only include designations within the current company context.
     * This is achieved by checking the associated department's company_id.
     */
    public function scopeInCompany(Builder $query): void // Consistent casing: InCompany
    {
        // Use whereHas to filter based on the 'department' relationship
        $query->whereHas('department', function (Builder $q) {
            // Call the 'inCompany' scope directly on the Department model's builder
            $q->inCompany();
        });
    }
}