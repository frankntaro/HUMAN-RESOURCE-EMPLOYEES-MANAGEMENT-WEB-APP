<?php

namespace App\Livewire\Admin\Payrolls;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\View\View;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $monthYear;
    public function rules($name)
    {
        return [
            'monthYear'=> 'required'
        ];
    }
    public function generatePayroll(): void
{
    $this->validate( $this->monthYear);

    $date = Carbon::parse(time: $this->monthYear);

    if (Payroll::inCompany()->where(column: 'month', operator: $date->format('m'))->where(column: 'year', operator: $date->format('Y'))->exists()) {
        throw ValidationException::withMessages(messages: ['monthYear' => 'Payroll already generated for this month.']);
    } else {
        $payroll = new Payroll();
        $payroll->month = $date->format('m');
        $payroll->year = $date->format('Y');
        $payroll->company_id = session(key: 'company_id');
        $payroll->save();

        foreach (Employee::inCompany()->get() as $employee) {
            $contract = $employee->getActiveContract(start_date: $date->startOfMonth()->toDateString(), end_date: $date->endOfMonth()->toDateString());
            if ($contract) {
                $payroll->salaries()->create(attributes: [
                    'employee_id' => $employee->id,
                    'gross_salary' => $contract->getTotalEarnings(monthYear: $date->format('Y-m')),
                ]);
            }
        }
    }

    session()->flash(key: 'success', value: 'Payroll generated successfully.');
}
public function updatePayroll($id): void
{
    $payroll = Payroll::inCompany()->find(id: $id);
    $payroll->salaries()->delete();

    foreach (Employee::inCompany()->get() as $employee) {
        $contract = $employee->getActiveContract(start_date: $payroll->year . '-' . $payroll->month . '-01', end_date: $payroll->year . '-' . $payroll->month . '-' . Carbon::create($payroll->year, $payroll->month, 1)->endOfMonth()->day);
        if ($contract) {
            $payroll->salaries()->create([
                'employee_id' => $employee->id,
                'gross_salary' => $contract->getTotalEarnings(monthYear: $payroll->year . '-' . $payroll->month),
            ]);
        }
    }

    session()->flash(key: 'success', value: 'Payroll updated successfully.');
}

public function render(): View
{
    return view('livewire.admin.payrolls.index', data: [
        'payrolls' => Payroll::inCompany()->orderBy(column: 'year', direction: 'desc')->orderBy(column: 'month', direction: 'desc')->paginate(perPage: 10),
    ]);
    
}
}