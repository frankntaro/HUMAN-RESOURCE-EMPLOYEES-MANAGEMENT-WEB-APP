<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Contracts\View\View;

class Create extends Component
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
   public function mount(): void
{
    $this->employee = new Employee();
}

public function save()
{
    $this->validate();
    $this->employee->save();
      session()->flash(key: 'success', value: 'Employee created successfully.');
    return $this->redirectIntended(default: 'employees.index');

}

public function render(): View
{
    $designations = Designation::inCompany()->where('department_id', $this->department_id)->get();
    return view('livewire.admin.employees.create', [
        'designations' => $designations,
        'departments' => Department::inCompany()->get(),
    ]);
}
}