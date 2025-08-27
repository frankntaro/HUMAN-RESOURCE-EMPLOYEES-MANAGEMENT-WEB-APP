<?php

namespace App\Livewire\Admin\Designation;

use App\Models\Designation;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;


class Index extends Component
{
     use WithPagination, WithoutUrlPagination;

    public function delete($id): void
    {
        Designation::find(id: $id)->delete();
        session()->flash(key: 'success', value: 'Designation deleted successfully.');
    }
    public function render()
    {
        return view('livewire.admin.designation.index');
    }
}
