<?php

namespace App\Livewire\Admin\Companies;

use Livewire\Component;
use App\Models\Company;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
     use WithFileUploads;
    public $company;
public $logo;

public function rules(): array
{
    return [
        'company.name' => 'required|string|max:255',
        'company.email' => 'required|email|max:255',
        'company.website' => 'nullable|url|max:255',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ];
}
public function mount($id): void
{
    $this->company = Company::find($id);
}

public function save(): void
{
    $this->validate();
    if ($this->logo) {
        if ($this->company->logo) {
    Storage::disk(name: 'public')->delete(paths: $this->company->logo);
}
        $this->company->logo = $this->logo->store('logos', 'public');
    }
    $this->company->save();
    session()->flash(key: 'success', value: 'Company created successfully.');
    $this->redirectIntended( route(name: 'companies.index'),true);
}
    public function render()
    {
        return view('livewire.admin.companies.edit');
    }
}
