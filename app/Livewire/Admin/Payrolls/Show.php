<?php

namespace App\Livewire\Admin\Payrolls;
use App\Models\Payroll;
use Livewire\Component;
use app\Models\Salary;
use Illuminate\Support\Str; 
use Barryvdh\DomPDF\Facade\Pdf; // <--- ADD THIS LINE
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class Show extends Component
{
    public $payroll;

public function mount($id): void
{
    $this->payroll = Payroll::inCompany()->find(id: $id);
}

public function generatePayslip($id): \Symfony\Component\HttpFoundation\BinaryFileResponse
{
    $salary = Salary::find(id: $id);
    $pdf = Pdf::loadView('pdf.payslip', ['salary' => $salary]);
    $pdf->setPaper([0, 0, 400, 1500], 'portrait');

    $filepath = storage_path(path: 'app/' . Str::slug($salary->employee->name) . '-payslip.pdf');
    $pdf->save($filepath);

    return response()->download(file: $filepath)->deleteFileAfterSend(shouldDelete: true);
}

    public function render()
    {
        return view('livewire.admin.payrolls.show');
    }
}
