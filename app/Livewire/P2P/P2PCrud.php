<?php

namespace App\Livewire\P2P;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\P2P;

class P2PCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $updateMode = false;
    public $activeTab = 'p2p';

    /*
    |--------------------------------------------------------------------------
    | Search / Filters
    |--------------------------------------------------------------------------
    */

    public $search = '';
    public $p2pId = '';
    public $senderId = '';
    public $receiverId = '';
    public $createdFrom = '';
    public $createdTo = '';

    // Used only to display the selected P2P transaction in a read-only modal.
    public $detailP2P = null;

    /*
    |--------------------------------------------------------------------------
    | Reset Pagination
    |--------------------------------------------------------------------------
    */

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedP2pId()
    {
        $this->resetPage();
    }

    public function updatedSenderId()
    {
        $this->resetPage();
    }

    public function updatedReceiverId()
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
            'p2pId',
            'senderId',
            'receiverId',
            'createdFrom',
            'createdTo',
        ]);

        $this->resetPage();
    }

    /*
    |--------------------------------------------------------------------------
    | Read-only P2P details
    |--------------------------------------------------------------------------
    */

    public function showDetails($id)
    {
        $this->detailP2P = P2P::with([
            'sender',
            'receiver',
        ])->findOrFail($id);

        $this->dispatch('open-p2p-details-modal');
    }

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        $query = P2P::query()
            ->with([
                'sender',
                'receiver',
            ]);

        /*
        |--------------------------------------------------------------------------
        | General Search - both sender and receiver by ID / name / phone
        |--------------------------------------------------------------------------
        */

        if ($this->search) {
            $search = trim($this->search);

            $query->where(function ($q) use ($search) {
                $q->whereHas('sender', function ($senderQuery) use ($search) {
                    $senderQuery
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('id', $search);
                })
                ->orWhereHas('receiver', function ($receiverQuery) use ($search) {
                    $receiverQuery
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('id', $search);
                });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Exact P2P ID
        |--------------------------------------------------------------------------
        */

        if ($this->p2pId !== '') {
            $query->where('id', $this->p2pId);
        }

        /*
        |--------------------------------------------------------------------------
        | Sender / Receiver IDs. P2P model uses from_id / to_id.
        |--------------------------------------------------------------------------
        */

        if ($this->senderId !== '') {
            $query->where('from_id', $this->senderId);
        }

        if ($this->receiverId !== '') {
            $query->where('to_id', $this->receiverId);
        }

        /*
        |--------------------------------------------------------------------------
        | Date Filters
        |--------------------------------------------------------------------------
        */

        if ($this->createdFrom) {
            $query->whereDate('created_at', '>=', $this->createdFrom);
        }

        if ($this->createdTo) {
            $query->whereDate('created_at', '<=', $this->createdTo);
        }

        // Calculate totals before pagination, with active search filters.
        $totalAmount = (clone $query)->sum('amount');

        $p2ps = $query
            ->orderByDesc('id')
            ->paginate(25);

        return view('livewire.p2-p.p2-p-crud', [
            'p2ps' => $p2ps,
            'totalAmount' => $totalAmount,
        ])->layout('layouts.app', [
            'title' => 'P2P',
            'sub_title' => 'P2P List',
        ]);
    }
}