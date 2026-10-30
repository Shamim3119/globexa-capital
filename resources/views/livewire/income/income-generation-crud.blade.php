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
                        {{ ucfirst($activeTab) }} Income Report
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


                        {{-- Investor ID --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Investor ID
                            </label>

                            <input
                                type="number"
                                min="1"
                                class="form-control"
                                placeholder="Investor ID"
                                wire:model.live.debounce.400ms="investorId"
                            >

                        </div>


                        {{-- Investment ID --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Investment ID
                            </label>

                            <input
                                type="number"
                                min="1"
                                class="form-control"
                                placeholder="Investment ID"
                                wire:model.live.debounce.400ms="investmentId"
                            >

                        </div>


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

                    </div>


                    {{-- =====================================================
                         SECOND FILTER ROW
                    ===================================================== --}}

                    <div class="row g-3 mb-4">

                        {{-- Minimum Income --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Min Income
                            </label>

                            <input
                                type="number"
                                min="0"
                                step="0.01"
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
                                min="0"
                                step="0.01"
                                class="form-control"
                                placeholder="Maximum"
                                wire:model.live.debounce.400ms="maxAmount"
                            >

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

                        <div class="col-md-6">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Generation Income Records
                                    </div>

                                    <div class="fs-4 fw-bold">

                                        {{ number_format($totalRecords) }}

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Total Generation Income --}}

                        <div class="col-md-6">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Generation Income
                                    </div>

                                    <div class="fs-4 fw-bold text-success">

                                        $ {{ number_format($totalIncome, 2) }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         GENERATION INCOME TABLE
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

                                    <th class="text-center">
                                        Investor ID
                                    </th>

                                    <th>
                                        Investor Name
                                    </th>

                                    <th class="text-center">
                                        Investment ID
                                    </th>

                                    <th class="text-end">
                                        Investment Amount
                                    </th>

                                    <th class="text-end">
                                        Generation Income
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($generationIncomes as $income)

                                    <tr wire:key="generation-income-{{ $income->id }}">

                                        {{-- Serial Number --}}

                                        <td>

                                            {{
                                                $generationIncomes->firstItem()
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


                                        {{-- Investor ID --}}

                                        <td class="text-center">

                                            {{ $income->investment?->client_id ?? '-' }}

                                        </td>


                                        {{-- Investor Name --}}

                                        <td>

                                            {{ $income->investment?->investor?->name ?? '-' }}

                                        </td>


                                        {{-- Investment ID --}}

                                        <td class="text-center">

                                            {{ $income->invest_id ?? '-' }}

                                        </td>


                                        {{-- Investment Amount --}}

                                        <td class="text-end">

                                            {{
                                                number_format(
                                                    $income->investment?->amount ?? 0,
                                                    2
                                                )
                                            }}

                                        </td>


                                        {{-- Generation Income --}}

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
                                            colspan="9"
                                            class="text-center py-4 text-muted"
                                        >

                                            No generation income records found.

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
                                        colspan="8"
                                        class="text-end"
                                    >

                                        TOTAL GENERATION INCOME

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

                            {{ $generationIncomes->firstItem() ?? 0 }}

                            to

                            {{ $generationIncomes->lastItem() ?? 0 }}

                            of

                            {{ $generationIncomes->total() }}

                            records

                        </div>


                        <div>

                            {{ $generationIncomes->links() }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>