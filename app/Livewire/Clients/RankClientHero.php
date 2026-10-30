<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use App\Models\SalarySlot;
use Livewire\Component;
use Livewire\WithPagination;

class RankClientHero extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    /*
    |--------------------------------------------------------------------------
    | Search / Filter Properties
    |--------------------------------------------------------------------------
    */

    public $search = '';
    public $searchId = '';
    public $rankFilter = '';
    public $createdFrom = '';
    public $createdTo = '';

    /*
    |--------------------------------------------------------------------------
    | Reset Pagination When Filters Change
    |--------------------------------------------------------------------------
    */

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSearchId()
    {
        $this->resetPage();
    }

    public function updatedRankFilter()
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

    /*
    |--------------------------------------------------------------------------
    | Clear Filters
    |--------------------------------------------------------------------------
    */

    public function clearFilters()
    {
        $this->reset([
            'search',
            'searchId',
            'rankFilter',
            'createdFrom',
            'createdTo',
        ]);

        $this->resetPage();
    }

    /*
    |--------------------------------------------------------------------------
    | Render Ranked Clients
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        /*
        |--------------------------------------------------------------------------
        | Base Query
        |--------------------------------------------------------------------------
        |
        | Show only clients who have a valid assigned rank.
        | Rank is automatically calculated by backend scheduled procedures.
        |
        */

        $query = Client::query()
            ->leftJoin(
                'salary_slots',
                'clients.rank_id',
                '=',
                'salary_slots.id'
            )
            ->whereNotNull('clients.rank_id')
            ->where('clients.rank_id', '>', 0);

        /*
        |--------------------------------------------------------------------------
        | General Search
        |--------------------------------------------------------------------------
        |
        | Search by:
        | - Client Name
        | - Phone
        | - Email
        | - Rank Name
        |
        */

        if (trim($this->search) !== '') {

            $search = trim($this->search);

            $query->where(function ($q) use ($search) {

                $q->where(
                    'clients.name',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'clients.phone',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'clients.email',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'salary_slots.name',
                    'like',
                    '%' . $search . '%'
                );

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Client ID Filter
        |--------------------------------------------------------------------------
        */

        if ($this->searchId !== '') {

            $query->where(
                'clients.id',
                $this->searchId
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Rank Filter
        |--------------------------------------------------------------------------
        */

        if ($this->rankFilter !== '') {

            $query->where(
                'clients.rank_id',
                $this->rankFilter
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Rank Created From
        |--------------------------------------------------------------------------
        */

        if ($this->createdFrom !== '') {

            $query->whereDate(
                'clients.rank_create_at',
                '>=',
                $this->createdFrom
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Rank Created To
        |--------------------------------------------------------------------------
        */

        if ($this->createdTo !== '') {

            $query->whereDate(
                'clients.rank_create_at',
                '<=',
                $this->createdTo
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Total Ranked Clients
        |--------------------------------------------------------------------------
        */

        $total = (clone $query)->count('clients.id');

        /*
        |--------------------------------------------------------------------------
        | Ranked Client List
        |--------------------------------------------------------------------------
        */

        $clients = $query
            ->select([
                'clients.id',
                'clients.name',
                'clients.email',
                'clients.phone',
                'clients.ref_id',
                'clients.site',
                'clients.inactive',
                'clients.rank_id',
                'clients.rank_create_at',
                'clients.rank_update_at',
                'salary_slots.name as slot_name',
                'salary_slots.rank as slot_rank',
                'salary_slots.salary_amount as slot_salary_amount',
            ])
            ->orderByDesc('clients.rank_id')
            ->orderBy('clients.id', 'asc')
            ->paginate(25);

        /*
        |--------------------------------------------------------------------------
        | Available Salary Slots
        |--------------------------------------------------------------------------
        */

        $slots = SalarySlot::query()
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'rank',
                'salary_amount',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view('livewire.clients.rank-client-hero', [
            'clients' => $clients,
            'total' => $total,
            'slots' => $slots,
        ])->layout('layouts.app', [
            'title' => 'Rank Client Hero',
            'sub_title' => 'Ranked Clients List',
        ]);
    }
}