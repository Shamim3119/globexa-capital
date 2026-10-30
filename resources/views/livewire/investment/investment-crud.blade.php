<div>

    <div class="card card-primary card-outline mb-4">

        {{-- Header --}}

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <div class="card-title">
                    Investment Report
                </div>

                <div>
                    <strong>
                        Total: {{ number_format($totalRecords) }}
                    </strong>
                </div>

            </div>

        </div>

        <div class="card-body">

            {{-- Search Filters --}}

            <div class="row g-2 mb-3">

                <div class="col-md-2">

                    <label class="form-label">
                        Investment ID
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        wire:model.live.debounce.400ms="searchId"
                        placeholder="Investment ID"
                        min="1"
                    >

                </div>

                <div class="col-md-2">

                    <label class="form-label">
                        Client ID
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        wire:model.live.debounce.400ms="clientId"
                        placeholder="Client ID"
                        min="1"
                    >

                </div>

                <div class="col-md-2">

                    <label class="form-label">
                        From Date
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        wire:model.live="createdFrom"
                    >

                </div>

                <div class="col-md-2">

                    <label class="form-label">
                        To Date
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        wire:model.live="createdTo"
                    >

                </div>

                <div class="col-md-2">

                    <label class="form-label">
                        Per Page
                    </label>

                    <select
                        class="form-select"
                        wire:model.live="perPage"
                    >
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>

                </div>

                <div class="col-md-2 d-flex align-items-end">

                    <button
                        type="button"
                        class="btn btn-secondary w-100"
                        wire:click="clearFilters"
                    >
                        <i class="bi bi-x-lg"></i>
                        Clear
                    </button>

                </div>

            </div>

            {{-- Summary --}}

            <div class="row g-3 mb-3">

                <div class="col-md-6">

                    <div class="card bg-light border">

                        <div class="card-body py-3">

                            <div class="text-muted small">
                                Total Investment Records
                            </div>

                            <div class="fs-4 fw-bold">
                                {{ number_format($totalRecords) }}
                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card bg-light border">

                        <div class="card-body py-3">

                            <div class="text-muted small">
                                Total Investment Amount
                            </div>

                            <div class="fs-4 fw-bold text-success">
                                {{ number_format($totalInvestment, 2) }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Report Table --}}

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Investment ID</th>
                            <th>Client</th>
                            <th>Package ID</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Before Investment</th>
                            <th class="text-end">After Investment</th>
                            <th class="text-center">ST</th>
                            <th>Package Started</th>
                            <th>Created</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($investments as $investment)

                            <tr wire:key="investment-{{ $investment->id }}">

                                <td>
                                    {{ $investments->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $investment->id }}
                                </td>

                                <td>
                                    {{ $investment->client_id }}

                                    @if($investment->investor)
                                        - {{ $investment->investor->name }}
                                    @endif
                                </td>

                                <td>
                                    {{ $investment->investment_id }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($investment->amount, 2) }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($investment->before_invest, 2) }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($investment->after_invest, 2) }}
                                </td>

                                <td class="text-center">

                                    @if($investment->inactive == 0)

                                        <i
                                            class="bi bi-check-circle-fill text-success"
                                            title="Active"
                                            style="font-size:18px;"
                                        ></i>

                                    @else

                                        <i
                                            class="bi bi-x-circle-fill text-danger"
                                            title="Inactive"
                                            style="font-size:18px;"
                                        ></i>

                                    @endif

                                </td>

                                <td>
                                    {{ $investment->package_started_at
                                        ? $investment->package_started_at->format('d M Y, h:i A')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $investment->created_at
                                        ? $investment->created_at->format('d M Y, h:i A')
                                        : '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    No investment records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr class="fw-bold">

                            <td colspan="4" class="text-end">
                                TOTAL
                            </td>

                            <td class="text-end">
                                {{ number_format($totalInvestment, 2) }}
                            </td>

                            <td colspan="5"></td>

                        </tr>

                    </tfoot>

                </table>

            </div>

            {{-- Pagination --}}

            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">

                <div class="text-muted">

                    Showing
                    {{ $investments->firstItem() ?? 0 }}
                    to
                    {{ $investments->lastItem() ?? 0 }}
                    of
                    {{ $investments->total() }}
                    investments

                </div>

                <div>
                    {{ $investments->links() }}
                </div>

            </div>

        </div>

    </div>

</div>