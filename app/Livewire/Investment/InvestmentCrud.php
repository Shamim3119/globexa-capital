<?php

namespace App\Livewire\Investment;

use App\Models\Investment;
use Livewire\Component;
use Livewire\WithPagination;

class InvestmentCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchId = '';
    public $clientId = '';
    public $createdFrom = '';
    public $createdTo = '';

    public $perPage = 25;

    // Selected investment for the read-only details modal.
    public $detailInvestment = null;

    public function updatedSearchId()
    {
        $this->resetPage();
    }

    public function updatedClientId()
    {
        $this->resetPage();
    }

    public function updatedCreatedFrom()
    {
        $this->resetPage();
    }

    public function updatedCreatedTo()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset([
            'searchId',
            'clientId',
            'createdFrom',
            'createdTo',
        ]);

        $this->perPage = 25;

        $this->resetPage();
    }

    /**
     * Display existing investment information without modifying any data.
     */
    public function showDetails($id)
    {
        $this->detailInvestment = Investment::with([
            'investor',
            'commission_info',
        ])->findOrFail($id);

        $this->dispatch('open-investment-details-modal');
    }

    public function render()
    {
        // Eager-load investor so the Client column does not create N+1 queries.
        $query = Investment::query()->with('investor');

        // Investment ID
        if ($this->searchId !== '') {
            $query->where('id', $this->searchId);
        }

        // Client ID
        if ($this->clientId !== '') {
            $query->where('client_id', $this->clientId);
        }

        // Date From
        if ($this->createdFrom) {
            $query->whereDate(
                'created_at',
                '>=',
                $this->createdFrom
            );
        }

        // Date To
        if ($this->createdTo) {
            $query->whereDate(
                'created_at',
                '<=',
                $this->createdTo
            );
        }

        // Totals before pagination, preserving the original filters.
        $totalRecords = (clone $query)->count();
        $totalInvestment = (clone $query)->sum('amount');

        // Pagination
        $investments = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate((int) $this->perPage);

        return view(
            'livewire.investment.investment-crud',
            compact(
                'investments',
                'totalRecords',
                'totalInvestment'
            )
        )->layout('layouts.app', [
            'title' => 'Investment Report',
            'sub_title' => 'Investment Transaction Report',
        ]);
    }
}