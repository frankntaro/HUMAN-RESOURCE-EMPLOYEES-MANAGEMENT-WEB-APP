<?php

namespace App\Livewire\Admin\Companies;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;

public function delete($id) : void
{
    $company = Company::find(id: $id);

    if ($company->logo) {
        Storage::disk(name: 'public')->delete(paths: $company->logo);
    }

    $company->delete();
    session()->flash(key: 'message', value: 'Company deleted successfully.');
}
    public function render()
    {
        return view('livewire.admin.companies.index', [
            'companies' => Company::latest()->paginate(10),
        ]);
    }
}
