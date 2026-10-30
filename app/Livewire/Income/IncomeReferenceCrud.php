<?php

namespace App\Livewire\Income;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\IncomeReference;

class IncomeReferenceCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'reference';

    /*
    |--------------------------------------------------------------------------
    | Search Parameters
    |--------------------------------------------------------------------------
    */

    public $fromDate = '';
    public $toDate = '';

    public $investorId = '';
    public $clientId = '';

    public $perPage = 20;


    /*
    |--------------------------------------------------------------------------
    | Reset Pagination When Filters Change
    |--------------------------------------------------------------------------
    */

    public function updatedFromDate()
    {
        $this->resetPage();
    }

    public function updatedToDate()
    {
        $this->resetPage();
    }

    public function updatedInvestorId()
    {
        $this->resetPage();
    }

    public function updatedClientId()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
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
            'investorId',
            'clientId',
        ]);

        $this->resetPage();
    }


    /*
    |--------------------------------------------------------------------------
    | Reference Income Query
    |--------------------------------------------------------------------------
    */

    private function referenceQuery()
    {
        return IncomeReference::query()

            /*
            | Filter by From Date
            */

            ->when($this->fromDate, function ($query) {

                $query->whereDate(
                    'created_at',
                    '>=',
                    $this->fromDate
                );

            })

            /*
            | Filter by To Date
            */

            ->when($this->toDate, function ($query) {

                $query->whereDate(
                    'created_at',
                    '<=',
                    $this->toDate
                );

            })

            /*
            | Filter by Client ID
            | Client receiving reference income
            */

            ->when($this->clientId !== '', function ($query) {

                $query->where(
                    'client_id',
                    $this->clientId
                );

            })

            /*
            | Filter by Investor ID
            | Investor belongs to investments table
            */

            ->when($this->investorId !== '', function ($query) {

                $query->whereHas(
                    'investment',
                    function ($investmentQuery) {

                        $investmentQuery->where(
                            'client_id',
                            $this->investorId
                        );

                    }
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

        $totalRecords = $this->referenceQuery()->count();


        /*
        | Total reference income for filtered records
        */

        $totalIncome = $this->referenceQuery()
            ->sum('amount');


        /*
        | Paginated reference income records
        */

        $refIncomes = $this->referenceQuery()

            ->with([
                'client',
                'investment.investor',
            ])

            ->orderByDesc('created_at')
            ->orderByDesc('id')

            ->paginate((int) $this->perPage);


        return view(
            'livewire.income.income-reference-crud',
            [
                'refIncomes' => $refIncomes,
                'totalRecords' => $totalRecords,
                'totalIncome' => $totalIncome,
            ]
        )->layout('layouts.app', [
            'title' => 'Reference',
            'sub_title' => 'Reference List',
        ]);
    }
}