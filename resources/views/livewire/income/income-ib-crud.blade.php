<div>

    @include('livewire.income.tab-menu')

    <div class="row">

        <div class="col-12">

            <div class="card card-primary card-outline mb-4">

                {{-- =====================================================
                     HEADER
                ===================================================== --}}

                <div class="card-header">

                    <div class="card-title">
                        IB Income Report
                    </div>

                </div>


                <div class="card-body">

                    {{-- =====================================================
                         SEARCH FILTERS
                    ===================================================== --}}

                    <div class="row g-3 mb-3">

                        {{-- From Date --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                From Date
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                wire:model.live="fromDate"
                            >

                        </div>


                        {{-- To Date --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                To Date
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                wire:model.live="toDate"
                            >

                        </div>


                        {{-- Client ID --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Client ID
                            </label>

                            <input
                                type="number"
                                min="1"
                                class="form-control"
                                placeholder="Client ID"
                                wire:model.live.debounce.400ms="clientId"
                            >

                        </div>


                        {{-- Client Name --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Client Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Client Name"
                                wire:model.live.debounce.400ms="clientName"
                            >

                        </div>


                        {{-- Minimum Income --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Min Income
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                class="form-control"
                                placeholder="Minimum"
                                wire:model.live.debounce.400ms="minAmount"
                            >

                        </div>


                        {{-- Maximum Income --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Max Income
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                class="form-control"
                                placeholder="Maximum"
                                wire:model.live.debounce.400ms="maxAmount"
                            >

                        </div>

                    </div>


                    {{-- =====================================================
                         SECOND FILTER ROW
                    ===================================================== --}}

                    <div class="row g-3 mb-4">

                        {{-- Records Per Page --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Show Records
                            </label>

                            <select
                                class="form-select"
                                wire:model.live="perPage"
                            >

                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                                <option value="100">100</option>

                            </select>

                        </div>


                        {{-- Clear Filters --}}

                        <div class="col-md-2 d-flex align-items-end">

                            <button
                                type="button"
                                class="btn btn-secondary w-100"
                                wire:click="clearFilters"
                            >

                                <i class="bi bi-x-lg me-1"></i>

                                Clear Filters

                            </button>

                        </div>

                    </div>


                    {{-- =====================================================
                         SUMMARY
                    ===================================================== --}}

                    <div class="row g-3 mb-4">

                        {{-- Total Records --}}

                        <div class="col-md-4">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total IB Income Records
                                    </div>

                                    <div class="fs-4 fw-bold">

                                        {{ number_format($totalRecords) }}

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Total Balance --}}

                        <div class="col-md-4">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Recorded Balance
                                    </div>

                                    <div class="fs-4 fw-bold">

                                        $ {{ number_format($totalBalance, 2) }}

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Total IB Income --}}

                        <div class="col-md-4">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total IB Income
                                    </div>

                                    <div class="fs-4 fw-bold text-success">

                                        $ {{ number_format($totalIncome, 2) }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         IB INCOME TABLE
                    ===================================================== --}}

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle mt-3">

                            <thead>

                                <tr>

                                    <th style="width:2%">
                                        SL
                                    </th>

                                    <th class="text-center">
                                        Income Date
                                    </th>

                                    <th class="text-center">
                                        Client ID
                                    </th>

                                    <th>
                                        Client Name
                                    </th>

                                    <th class="text-end">
                                        Balance
                                    </th>

                                    <th class="text-end">
                                        IB Income
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($ibIncomes as $income)

                                    <tr wire:key="ib-income-{{ $income->id }}">

                                        {{-- Serial Number --}}

                                        <td>

                                            {{
                                                $ibIncomes->firstItem()
                                                + $loop->index
                                            }}

                                        </td>


                                        {{-- Income Date --}}

                                        <td class="text-center">

                                            {{
                                                $income->created_at?->format(
                                                    'd M Y, h:i A'
                                                ) ?? '-'
                                            }}

                                        </td>


                                        {{-- Client ID --}}

                                        <td class="text-center">

                                            {{ $income->client_id }}

                                        </td>


                                        {{-- Client Name --}}

                                        <td>

                                            {{ $income->client?->name ?? '-' }}

                                        </td>


                                        {{-- Balance --}}

                                        <td class="text-end">

                                            {{
                                                number_format(
                                                    $income->balance ?? 0,
                                                    2
                                                )
                                            }}

                                        </td>


                                        {{-- IB Income --}}

                                        <td class="text-end fw-bold text-success">

                                            {{
                                                number_format(
                                                    $income->amount ?? 0,
                                                    2
                                                )
                                            }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="text-center py-4 text-muted"
                                        >

                                            No IB income records found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>


                            {{-- =================================================
                                 TOTAL FOOTER
                            ================================================= --}}

                            <tfoot>

                                <tr class="fw-bold">

                                    <td
                                        colspan="4"
                                        class="text-end"
                                    >

                                        TOTAL

                                    </td>

                                    <td class="text-end">

                                        {{
                                            number_format(
                                                $totalBalance,
                                                2
                                            )
                                        }}

                                    </td>

                                    <td class="text-end text-success">

                                        {{
                                            number_format(
                                                $totalIncome,
                                                2
                                            )
                                        }}

                                    </td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>


                    {{-- =====================================================
                         PAGINATION
                    ===================================================== --}}

                    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

                        <div class="text-muted">

                            Showing

                            {{ $ibIncomes->firstItem() ?? 0 }}

                            to

                            {{ $ibIncomes->lastItem() ?? 0 }}

                            of

                            {{ $ibIncomes->total() }}

                            records

                        </div>


                        <div>

                            {{ $ibIncomes->links() }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>