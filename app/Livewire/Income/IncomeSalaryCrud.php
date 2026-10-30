<?php

namespace App\Livewire\Income;

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\IncomeSalary;

class IncomeSalaryCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'salary';

    /*
    |--------------------------------------------------------------------------
    | Search Filters
    |--------------------------------------------------------------------------
    */

    public $fromDate = '';
    public $toDate = '';

    public $clientId = '';
    public $clientName = '';

    public $minAmount = '';
    public $maxAmount = '';

    public $perPage = 20;


    /*
    |--------------------------------------------------------------------------
    | Reset Pagination When Filters Change
    |--------------------------------------------------------------------------
    */

    public function updated($property)
    {
        if (in_array($property, [
            'fromDate',
            'toDate',
            'clientId',
            'clientName',
            'minAmount',
            'maxAmount',
            'perPage',
        ])) {
            $this->resetPage();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Clear Filters
    |--------------------------------------------------------------------------
    */

    public function clearFilters()
    {
        $this->reset([
            'fromDate',
            'toDate',
            'clientId',
            'clientName',
            'minAmount',
            'maxAmount',
        ]);

        $this->resetPage();
    }


    /*
    |--------------------------------------------------------------------------
    | Salary Income Query
    |--------------------------------------------------------------------------
    */

    private function salaryQuery()
    {
        return IncomeSalary::query()

            /*
            | From Date
            */

            ->when($this->fromDate !== '', function ($query) {

                $query->whereDate(
                    'created_at',
                    '>=',
                    $this->fromDate
                );

            })

            /*
            | To Date
            */

            ->when($this->toDate !== '', function ($query) {

                $query->whereDate(
                    'created_at',
                    '<=',
                    $this->toDate
                );

            })

            /*
            | Client ID
            */

            ->when($this->clientId !== '', function ($query) {

                $query->where(
                    'client_id',
                    $this->clientId
                );

            })

            /*
            | Client Name
            */

            ->when($this->clientName !== '', function ($query) {

                $query->whereHas(
                    'client',
                    function ($clientQuery) {

                        $clientQuery->where(
                            'name',
                            'like',
                            '%' . $this->clientName . '%'
                        );

                    }
                );

            })

            /*
            | Minimum Salary
            */

            ->when($this->minAmount !== '', function ($query) {

                $query->where(
                    'amount',
                    '>=',
                    $this->minAmount
                );

            })

            /*
            | Maximum Salary
            */

            ->when($this->maxAmount !== '', function ($query) {

                $query->where(
                    'amount',
                    '<=',
                    $this->maxAmount
                );

            });
    }


    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        /*
        | Total matching salary records
        */

        $totalRecords = $this->salaryQuery()->count();


        /*
        | Total salary for all matching records
        */

        $totalSalary = $this->salaryQuery()->sum('amount');


        /*
        | Paginated salary records
        */

        $salaryIncomes = $this->salaryQuery()

            ->with([
                'client',
            ])

            ->orderByDesc('created_at')
            ->orderByDesc('id')

            ->paginate((int) $this->perPage);


        return view(
            'livewire.income.income-salary-crud',
            [
                'salaryIncomes' => $salaryIncomes,
                'totalRecords' => $totalRecords,
                'totalSalary' => $totalSalary,
            ]
        )->layout('layouts.app', [
            'title' => 'Salary Income',
            'sub_title' => 'Salary Income Report',
        ]);
    }
}