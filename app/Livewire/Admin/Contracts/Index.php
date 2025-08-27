<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\Contract; // Assuming Contract model exists
use Illuminate\View\View;


class Index extends Component
{
     use WithPagination, WithoutUrlPagination;

    public $search = ''; // Added as per image

    public function delete($id): void // Added as per image
    {
        Contract::find(id: $id)->delete();
        session()->flash(key: 'success', value: 'Contract deleted successfully.');
    }

    public function render(): View // Added as per image
    {
        return view(view: 'livewire.admin.contracts.index', data: [
            'contracts' => Contract::inCompany()->searchByEmployee(name: $this->search)->paginate(perPage: 10),
        ]);
    
}
}