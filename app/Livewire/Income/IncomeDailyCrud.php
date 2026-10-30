<?php

namespace App\Livewire\Income;

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\IncomeDaily;

class IncomeDailyCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'daily';

    /*
    |--------------------------------------------------------------------------
    | Search Filters
    |--------------------------------------------------------------------------
    */

    public $fromDate = '';
    public $toDate = '';

    public $clientId = '';
    public $investmentId = '';

    public $minAmount = '';
    public $maxAmount = '';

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

    public function updatedClientId()
    {
        $this->resetPage();
    }

    public function updatedInvestmentId()
    {
        $this->resetPage();
    }

    public function updatedMinAmount()
    {
        $this->resetPage();
    }

    public function updatedMaxAmount()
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
            'clientId',
            'investmentId',
            'minAmount',
            'maxAmount',
        ]);

        $this->resetPage();
    }


    /*
    |--------------------------------------------------------------------------
    | Daily Income Query
    |--------------------------------------------------------------------------
    */

    private function incomeQuery()
    {
        return IncomeDaily::query()

            /*
            | From Date
            */

            ->when($this->fromDate, function ($query) {

                $query->whereDate(
                    'created_at',
                    '>=',
                    $this->fromDate
                );

            })

            /*
            | To Date
            */

            ->when($this->toDate, function ($query) {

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
            | Investment ID
            */

            ->when($this->investmentId !== '', function ($query) {

                $query->where(
                    'invest_id',
                    $this->investmentId
                );

            })

            /*
            | Minimum Income
            */

            ->when($this->minAmount !== '', function ($query) {

                $query->where(
                    'amount',
                    '>=',
                    $this->minAmount
                );

            })

            /*
            | Maximum Income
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
        | Summary
        */

        $totalRecords = $this->incomeQuery()->count();

        $totalIncome = $this->incomeQuery()->sum('amount');


        /*
        | Paginated Income
        */

        $dailyIncomes = $this->incomeQuery()

            ->with([
                'client',
                'investment.commission_info',
            ])

            ->orderByDesc('created_at')
            ->orderByDesc('id')

            ->paginate((int) $this->perPage);


        return view(
            'livewire.income.income-daily-crud',
            [
                'dailyIncomes' => $dailyIncomes,
                'totalRecords' => $totalRecords,
                'totalIncome' => $totalIncome,
            ]
        )->layout('layouts.app', [
            'title' => 'Daily Income',
            'sub_title' => 'Daily Income Report',
        ]);
    }
}