<?php

namespace App\Livewire\Admin\Employees;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\Employee; 


use Livewire\Component;

class Index extends Component
{
        use WithPagination, WithoutUrlPagination;

    public function delete($id): void
    {
        Employee::find(id: $id)->delete();
        session()->flash(key: 'success', value: 'Employee deleted successfully.');
    }
    public function render()
    {
        return view('livewire.admin.employees.index',[
            'employees' => Employee::inCompany()->paginate(perPage: 10)
        ]);
    }
}
