{{-- Livewire 3 / Bootstrap 5 / AdminLTE 4. Use directly inside <ul class="navbar-nav ms-auto">. --}}
<li class="nav-item dropdown {{ $isAdmin ? '' : 'd-none' }}" wire:poll.30s>
    @if($isAdmin)
        <a
            class="nav-link position-relative"
            href="#"
            role="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            aria-label="Pending transactions: {{ $totalPending }}"
            title="Pending Deposits & Withdrawals"
        >
            <i class="bi bi-bell-fill"></i>
            @if($totalPending > 0)
                <span class="navbar-badge badge text-bg-warning">
                    {{ $totalPending > 99 ? '99+' : $totalPending }}
                </span>
            @endif
        </a>

        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <span class="dropdown-item dropdown-header">
                {{ $totalPending }} Pending Transaction{{ $totalPending === 1 ? '' : 's' }}
            </span>

            <div class="dropdown-divider"></div>

            <a href="{{ route('deposit.index') }}"
               class="dropdown-item d-flex align-items-center justify-content-between gap-3">
                <span>
                    <i class="bi bi-plus-circle-fill text-success me-2"></i>
                    Pending Deposits
                </span>
                <span class="badge text-bg-warning rounded-pill">
                    {{ $pendingDeposits }}
                </span>
            </a>

            <div class="dropdown-divider"></div>

            <a href="{{ route('withdraw.index') }}"
               class="dropdown-item d-flex align-items-center justify-content-between gap-3">
                <span>
                    <i class="bi bi-dash-circle-fill text-danger me-2"></i>
                    Pending Withdrawals
                </span>
                <span class="badge text-bg-warning rounded-pill">
                    {{ $pendingWithdrawals }}
                </span>
            </a>

            @if($totalPending === 0)
                <div class="dropdown-divider"></div>
                <span class="dropdown-item text-secondary text-center small">
                    <i class="bi bi-check-circle-fill text-success me-1"></i>
                    No pending transactions
                </span>
            @endif
        </div>
    @endif
</li>
