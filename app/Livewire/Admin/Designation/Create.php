<?php

namespace App\Livewire\Admin\Designation;
use App\Models\Designation;
use App\Models\Department;

use Livewire\Component;

class Create extends Component
{
    public $designation;

public function rules(): array
{
    return [
        'designation.name' => 'required|string|max:255',
        'designation.department_id' => 'required|exists:departments,id',
    ];
}

public function mount(): void
{
    $this->designation = new Designation();
}
public function save(): void
{
    $this->validate();
    $this->designation->save();
    session()->flash(key: 'success', value: 'Designation created successfully.');
    $this->redirectIntended(route ('designations.index'),true);
}
    public function render()
    {
        return view('livewire.admin.designations.create',[
            'departments'=>Department::inCompany()->get()
        ]);
    }
}
