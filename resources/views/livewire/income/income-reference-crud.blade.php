<div>

    @include('livewire.income.tab-menu')

    <div class="row">

        <div class="col-12">

            <div class="card card-primary card-outline mb-4">

                {{-- Header --}}

                <div class="card-header">

                    <div class="card-title">
                        {{ ucfirst($activeTab) }} List
                    </div>

                </div>


                <div class="card-body">

                    {{-- =====================================================
                         SEARCH FILTERS
                    ===================================================== --}}

                    <div class="row g-3 mb-4">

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


                        {{-- Per Page --}}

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

                                Clear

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
                                        Total Reference Records
                                    </div>

                                    <div class="fs-4 fw-bold">

                                        {{ number_format($totalRecords) }}

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Total Income --}}

                        <div class="col-md-6">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Reference Income
                                    </div>

                                    <div class="fs-4 fw-bold text-success">

                                        $ {{ number_format($totalIncome, 2) }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         REFERENCE INCOME TABLE
                    ===================================================== --}}

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle mt-3">

                            <thead>

                                <tr>

                                    <th style="width:2%">
                                        SL
                                    </th>

                                    <th class="text-center">
                                        Client ID
                                    </th>

                                    <th>
                                        Name
                                    </th>

                                    <th class="text-center">
                                        Investor ID
                                    </th>

                                    <th>
                                        Name
                                    </th>

                                    <th class="text-end">
                                        Income
                                    </th>

                                    <th class="text-center">
                                        Invest At
                                    </th>

                                    <th class="text-end">
                                        Invest
                                    </th>

                                    <th class="text-end">
                                        Before Invest
                                    </th>

                                    <th class="text-end">
                                        After Invest
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($refIncomes as $income)

                                    <tr wire:key="reference-income-{{ $income->id }}">

                                        {{-- SL --}}

                                        <td>

                                            {{
                                                $refIncomes->firstItem()
                                                + $loop->index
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


                                        {{-- Reference Income --}}

                                        <td class="text-end">

                                            {{ number_format($income->amount ?? 0, 2) }}

                                        </td>


                                        {{-- Invest At --}}

                                        <td class="text-center">

                                            {{
                                                $income->created_at?->format(
                                                    'd M Y, h:i A'
                                                ) ?? '-'
                                            }}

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


                                        {{-- Before Invest --}}

                                        <td class="text-end">

                                            {{
                                                number_format(
                                                    $income->investment?->before_invest ?? 0,
                                                    2
                                                )
                                            }}

                                        </td>


                                        {{-- After Invest --}}

                                        <td class="text-end">

                                            {{
                                                number_format(
                                                    $income->investment?->after_invest ?? 0,
                                                    2
                                                )
                                            }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="10"
                                            class="text-center py-4 text-muted"
                                        >

                                            No reference income records found.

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
                                        colspan="5"
                                        class="text-end"
                                    >

                                        TOTAL

                                    </td>

                                    <td class="text-end text-success">

                                        {{
                                            number_format(
                                                $totalIncome,
                                                2
                                            )
                                        }}

                                    </td>

                                    <td colspan="4"></td>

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

                            {{ $refIncomes->firstItem() ?? 0 }}

                            to

                            {{ $refIncomes->lastItem() ?? 0 }}

                            of

                            {{ $refIncomes->total() }}

                            records

                        </div>


                        <div>

                            {{ $refIncomes->links() }}

                        </div>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>