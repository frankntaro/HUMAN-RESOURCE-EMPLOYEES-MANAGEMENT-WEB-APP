<?php

namespace App\Livewire\Admin\Departments;
use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;


class Index extends Component
{
     use WithPagination, WithoutUrlPagination;

    public function delete($id): void
    {
        Department::find( $id)->delete();
        session()->flash(key: 'success', value: 'Department deleted successfully.');
    }
    public function render()
    {
        return view('livewire.admin.departments.index',[
            'departments' => Department::inCompany()->paginate( 5)
        ]);
    }
}
