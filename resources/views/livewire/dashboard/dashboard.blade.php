<div>

    {{-- =====================================================
         PAGE HEADER
    ===================================================== --}}

    <div class="row mb-4">

        <div class="col-md-8">

            <h4 class="fw-bold mb-1">
                Globexa Capital Dashboard
            </h4>

            <div class="text-muted">
                Financial and operational overview
            </div>

        </div>

        <div class="col-md-4 text-md-end">

            <span class="text-muted">
                {{ now()->format('d M Y') }}
            </span>

        </div>

    </div>


    {{-- =====================================================
         DATE FILTER
    ===================================================== --}}

    <div class="card card-primary card-outline mb-4">

        <div class="card-header">

            <div class="card-title">
                Dashboard Filters
            </div>

        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-3">

                    <label class="form-label">
                        From Date
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        wire:model.live="fromDate"
                    >

                </div>

                <div class="col-md-3">

                    <label class="form-label">
                        To Date
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        wire:model.live="toDate"
                    >

                </div>

                <div class="col-md-2 d-flex align-items-end">

                    <button
                        type="button"
                        class="btn btn-secondary w-100"
                        wire:click="clearFilters"
                    >
                        Clear Filters
                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         MAIN FINANCIAL OVERVIEW
    ===================================================== --}}

    @php

        $overviewCards = [
            [
                'title' => 'Total Clients',
                'value' => number_format($clients['count']),
                'icon' => 'bi-people',
                'color' => 'primary',
            ],
            [
                'title' => 'Total Investments',
                'value' => '$ ' . number_format($investments['amount'], 2),
                'icon' => 'bi-graph-up-arrow',
                'color' => 'success',
            ],
            [
                'title' => 'Total Deposits',
                'value' => '$ ' . number_format($deposits['amount'], 2),
                'icon' => 'bi-wallet2',
                'color' => 'info',
            ],
            [
                'title' => 'Total Withdrawals',
                'value' => '$ ' . number_format($withdrawals['amount'], 2),
                'icon' => 'bi-cash-stack',
                'color' => 'warning',
            ],
        ];

    @endphp

    <div class="row g-3 mb-4">

        @foreach($overviewCards as $card)

            <div class="col-12 col-sm-6 col-xl-3">

                <div class="card border h-100 shadow-sm">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <div class="text-muted small">
                                    {{ $card['title'] }}
                                </div>

                                <div class="fs-4 fw-bold mt-2">
                                    {{ $card['value'] }}
                                </div>

                            </div>

                            <div class="fs-2 text-{{ $card['color'] }}">

                                <i class="bi {{ $card['icon'] }}"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>


    {{-- =====================================================
         TODAY'S ACTIVITY
    ===================================================== --}}

    <div class="card card-primary card-outline mb-4">

        <div class="card-header">

            <div class="card-title">
                Today's Activity
            </div>

        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted small">
                            New Clients
                        </div>

                        <div class="fs-4 fw-bold">

                            {{ number_format($todayClients['count']) }}

                        </div>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted small">
                            Deposits Today
                        </div>

                        <div class="fs-4 fw-bold text-success">

                            $ {{ number_format($todayDeposits['amount'], 2) }}

                        </div>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted small">
                            Withdrawals Today
                        </div>

                        <div class="fs-4 fw-bold text-danger">

                            $ {{ number_format($todayWithdrawals['amount'], 2) }}

                        </div>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted small">
                            Investments Today
                        </div>

                        <div class="fs-4 fw-bold">

                            $ {{ number_format($todayInvestments['amount'], 2) }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         TRANSACTION OVERVIEW
    ===================================================== --}}

    <div class="card card-primary card-outline mb-4">

        <div class="card-header">

            <div class="card-title">
                Transaction Overview
            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>

                            <th>
                                Transaction Type
                            </th>

                            <th class="text-end">
                                Total Records
                            </th>

                            <th class="text-end">
                                Total Amount
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach([
                            'Deposits' => $deposits,
                            'Withdrawals' => $withdrawals,
                            'Refunds' => $refunds,
                            'Transfers' => $transfers,
                            'P2P' => $p2ps,
                        ] as $label => $summary)

                            <tr>

                                <td>
                                    {{ $label }}
                                </td>

                                <td class="text-end">

                                    {{ number_format($summary['count']) }}

                                </td>

                                <td class="text-end">

                                    {{ number_format($summary['amount'], 2) }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- =====================================================
         INCOME DISTRIBUTION
    ===================================================== --}}

    <div class="card card-primary card-outline mb-4">

        <div class="card-header">

            <div class="card-title">
                Income Distribution
            </div>

        </div>

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="border rounded p-3">

                        <div class="text-muted small">
                            Total Generated Income
                        </div>

                        <div class="fs-3 fw-bold text-success">

                            $ {{ number_format($totalGeneratedIncome, 2) }}

                        </div>

                    </div>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>

                            <th>
                                Income Type
                            </th>

                            <th class="text-end">
                                Records
                            </th>

                            <th class="text-end">
                                Total Income
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach([
                            'Daily Income' => $dailyIncome,
                            'Reference Income' => $referenceIncome,
                            'Generation Income' => $generationIncome,
                            'Salary Income' => $salaryIncome,
                            'IB Income' => $ibIncome,
                        ] as $label => $summary)

                            <tr>

                                <td>
                                    {{ $label }}
                                </td>

                                <td class="text-end">

                                    {{ number_format($summary['count']) }}

                                </td>

                                <td class="text-end">

                                    {{ number_format($summary['amount'], 2) }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr class="fw-bold">

                            <td>
                                TOTAL GENERATED INCOME
                            </td>

                            <td class="text-end">

                                {{
                                    number_format(
                                        $dailyIncome['count']
                                        + $referenceIncome['count']
                                        + $generationIncome['count']
                                        + $salaryIncome['count']
                                        + $ibIncome['count']
                                    )
                                }}

                            </td>

                            <td class="text-end text-success">

                                $ {{ number_format($totalGeneratedIncome, 2) }}

                            </td>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>


    {{-- =====================================================
         RECENT FINANCIAL ACTIVITY
    ===================================================== --}}

    <div class="card card-primary card-outline mb-4">

        <div class="card-header">

            <div class="card-title">
                Recent Financial Activity
            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>

                            <th>
                                Type
                            </th>

                            <th>
                                ID
                            </th>

                            <th>
                                Client ID / Sender
                            </th>

                            <th>
                                Receiver ID
                            </th>

                            <th class="text-end">
                                Amount
                            </th>

                            <th class="text-center">
                                Date
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentTransactions as $transaction)

                            <tr>

                                {{-- Transaction Type --}}

                                <td>

                                    {{ $transaction['type'] }}

                                </td>


                                {{-- Transaction ID --}}

                                <td>

                                    {{ $transaction['id'] ?? '-' }}

                                </td>


                                {{-- Client ID / Sender --}}

                                <td>

                                    {{ $transaction['client_id'] ?? '-' }}

                                </td>


                                {{-- Receiver ID --}}

                                <td>

                                    @if($transaction['type'] === 'P2P')

                                        {{ $transaction['receiver_id'] ?? '-' }}

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- Transaction Amount --}}

                                <td class="text-end">

                                    {{
                                        number_format(
                                            $transaction['amount'],
                                            2
                                        )
                                    }}

                                </td>


                                {{-- Transaction Date --}}

                                <td class="text-center">

                                    {{
                                        \Carbon\Carbon::parse(
                                            $transaction['created_at']
                                        )->format('d M Y, h:i A')
                                    }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center text-muted py-4"
                                >

                                    No recent financial activity found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>