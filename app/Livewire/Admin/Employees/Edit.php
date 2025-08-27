<?php

namespace App\Livewire\Admin\Employees;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use Livewire\Component;

use Illuminate\Contracts\View\View; // This is for the return type hint

class Edit extends Component
{
        public $employee;
public $department_id;

public function rules(): array
{
    return [
        'employee.name' => 'required|string|max:255',
        'employee.email' => 'required|email|max:255',
        'employee.phone' => 'required|string|max:255',
        'employee.address' => 'required|string|max:255',
        'employee.designation_id' => 'required|exists:designations,id',
    ];
}
   public function mount($id): void
{
    $this->employee =Employee::find($id);
    $this->department_id = $this->employee->designation->department_id;
}

public function save()
{
    $this->validate();
    $this->employee->save();
     session()->flash(key: 'success', value: 'Employee Edited successfully.');
}
public function render():view
{
    $designations = Designation::inCompany()->where('department_id', $this->department_id)->get();
    return view('livewire.admin.employees.edit', [
        'designations' => $designations,
        'departments' => Department::inCompany()->get(),
    ]);
}


}
