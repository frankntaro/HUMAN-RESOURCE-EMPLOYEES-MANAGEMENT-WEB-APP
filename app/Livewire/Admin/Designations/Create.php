<?php

namespace App\Livewire\Admin\Designations;

use App\Models\Designation;
use App\Models\Department;
use Livewire\Component;
use Illuminate\Support\Facades\Auth; // <-- Make sure to import Auth

class Create extends Component
{
    public Designation $designation;
    public $company_id; // <-- New property to hold the company_id

    public function rules(): array
    {
        return [
            'designation.name' => 'required|string|max:255',
            'designation.department_id' => 'required|exists:departments,id',
            'company_id' => 'required|exists:companies,id', // <-- Add validation for company_id
        ];
    }

    public function mount(): void
    {
        $this->designation = new Designation();

        // **IMPORTANT:** Set the company_id here, typically from the authenticated user.
        // Ensure your User model has a 'company_id' attribute.
        if (Auth::check() && Auth::user()->company_id) {
            $this->company_id = Auth::user()->company_id;
        } else {
            // Handle cases where company_id might not be available for the user.
            // For now, setting it to null will cause the 'required' rule to fail,
            // which is good as it indicates a missing prerequisite.
            $this->company_id = null;
        }
    }

    public function save(): void
    {
        $this->validate();

        // **IMPORTANT:** Assign the company_id to the designation model before saving
        $this->designation->company_id = $this->company_id;

        $this->designation->save();

        session()->flash(key: 'success', value: 'Designation created successfully.');
        $this->redirectIntended(route('designations.index'), true);
    }

    public function render()
    {
        return view('livewire.admin.designations.create',[
            'departments' => Department::inCompany()->get()
        ]);
    }
}