<?php

namespace App\Livewire\Income;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\IncomeIB;

class IncomeIBCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'ib';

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
    | IB Income Query
    |--------------------------------------------------------------------------
    */

    private function incomeQuery()
    {
        return IncomeIB::query()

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
            | Minimum IB Income
            */

            ->when($this->minAmount !== '', function ($query) {

                $query->where(
                    'amount',
                    '>=',
                    $this->minAmount
                );

            })

            /*
            | Maximum IB Income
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
        | Total matching records
        */

        $totalRecords = $this->incomeQuery()->count();


        /*
        | Total IB income
        */

        $totalIncome = $this->incomeQuery()->sum('amount');


        /*
        | Total recorded balance
        */

        $totalBalance = $this->incomeQuery()->sum('balance');


        /*
        | Paginated IB income records
        */

        $ibIncomes = $this->incomeQuery()

            ->with([
                'client',
            ])

            ->orderByDesc('created_at')
            ->orderByDesc('id')

            ->paginate((int) $this->perPage);


        return view(
            'livewire.income.income-ib-crud',
            [
                'ibIncomes' => $ibIncomes,
                'totalRecords' => $totalRecords,
                'totalIncome' => $totalIncome,
                'totalBalance' => $totalBalance,
            ]
        )->layout('layouts.app', [
            'title' => 'IB Income',
            'sub_title' => 'IB Income Report',
        ]);
    }
}