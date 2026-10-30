<?php

namespace App\Livewire\Income;

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\IncomeGeneration;

class IncomeGenerationCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'generation';

    /*
    |--------------------------------------------------------------------------
    | Search Filters
    |--------------------------------------------------------------------------
    */

    public $fromDate = '';
    public $toDate = '';

    public $clientId = '';
    public $investorId = '';
    public $investmentId = '';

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
            'investorId',
            'investmentId',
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
            'investorId',
            'investmentId',
            'minAmount',
            'maxAmount',
        ]);

        $this->resetPage();
    }


    /*
    |--------------------------------------------------------------------------
    | Generation Income Query
    |--------------------------------------------------------------------------
    */

    private function incomeQuery()
    {
        return IncomeGeneration::query()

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
            | Generation income recipient
            */

            ->when($this->clientId !== '', function ($query) {

                $query->where(
                    'client_id',
                    $this->clientId
                );

            })

            /*
            | Investor ID
            | Owner of the associated investment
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

            })

            /*
            | Investment Record ID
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
        | Summary for all matching records
        */

        $totalRecords = $this->incomeQuery()->count();

        $totalIncome = $this->incomeQuery()->sum('amount');


        /*
        | Paginated generation income records
        */

        $generationIncomes = $this->incomeQuery()

            ->with([
                'client',
                'investment.investor',
            ])

            ->orderByDesc('created_at')
            ->orderByDesc('id')

            ->paginate((int) $this->perPage);


        return view(
            'livewire.income.income-generation-crud',
            [
                'generationIncomes' => $generationIncomes,
                'totalRecords' => $totalRecords,
                'totalIncome' => $totalIncome,
            ]
        )->layout('layouts.app', [
            'title' => 'Generation Income',
            'sub_title' => 'Generation Income Report',
        ]);
    }
}