<?php

namespace App\Livewire\Admin;

use App\Models\Deposit;
use App\Models\Withdraw;
use Livewire\Component;

class PendingTransactionsBell extends Component
{
    /**
     * Admin-only pending counts, refreshed by the Blade component every 30s.
     * Globexa transaction status_id: 1 = Pending.
     */
    public function render()
    {
        $isAdmin = auth()->check()
            && (int) auth()->user()->is_admin === 1;

        // Never expose financial queue counts to non-admin users.
        $pendingDeposits = $isAdmin
            ? Deposit::query()->where('status_id', 1)->count()
            : 0;

        $pendingWithdrawals = $isAdmin
            ? Withdraw::query()->where('status_id', 1)->count()
            : 0;

        return view('livewire.admin.pending-transactions-bell', [
            'isAdmin' => $isAdmin,
            'pendingDeposits' => $pendingDeposits,
            'pendingWithdrawals' => $pendingWithdrawals,
            'totalPending' => $pendingDeposits + $pendingWithdrawals,
        ]);
    }
}
