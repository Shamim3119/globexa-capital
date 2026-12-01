<div>

    <div class="card card-primary card-outline mb-4">

        {{-- Header --}}
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="card-title">Investment Report</div>
                <div><strong>Total: {{ number_format($totalRecords) }}</strong></div>
            </div>
        </div>

        <div class="card-body">

            {{-- Search Filters --}}
            <div class="row g-2 mb-3">
                <div class="col-md-2">
                    <label class="form-label">Investment ID</label>
                    <input
                        type="number"
                        class="form-control"
                        wire:model.live.debounce.400ms="searchId"
                        placeholder="Investment ID"
                        min="1"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Client ID</label>
                    <input
                        type="number"
                        class="form-control"
                        wire:model.live.debounce.400ms="clientId"
                        placeholder="Client ID"
                        min="1"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">From Date</label>
                    <input type="date" class="form-control" wire:model.live="createdFrom">
                </div>

                <div class="col-md-2">
                    <label class="form-label">To Date</label>
                    <input type="date" class="form-control" wire:model.live="createdTo">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Per Page</label>
                    <select class="form-select" wire:model.live="perPage">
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
                        <i class="bi bi-x-lg"></i> Clear
                    </button>
                </div>
            </div>

            {{-- Summary --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="card bg-light border">
                        <div class="card-body py-3">
                            <div class="text-muted small">Total Investment Records</div>
                            <div class="fs-4 fw-bold">{{ number_format($totalRecords) }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card bg-light border">
                        <div class="card-body py-3">
                            <div class="text-muted small">Total Investment Amount</div>
                            <div class="fs-4 fw-bold text-success">{{ number_format($totalInvestment, 2) }}</div>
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
                            <th>Invs. ID</th>
                            <th>Pkg. ID</th>
                            <th>Client</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Before</th>
                            <th class="text-end">After</th>
                            <th>Pkg. Start</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($investments as $investment)
                            <tr wire:key="investment-{{ $investment->id }}">
                                <td>{{ $investments->firstItem() + $loop->index }}</td>
                                <td>{{ $investment->id }}</td>
                                <td>{{ $investment->investment_id }}</td>
                                <td>
                                    {{ $investment->client_id }}
                                    @if($investment->investor)
                                        - {{ $investment->investor->name }}
                                    @endif
                                </td>
                                
                                <td class="text-end">{{ number_format($investment->amount, 2) }}</td>
                                <td class="text-end">{{ number_format($investment->before_invest, 2) }}</td>
                                <td class="text-end">{{ number_format($investment->after_invest, 2) }}</td>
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
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        {{-- Read-only investment status; no status update action. --}}
                                        @if((int) $investment->inactive === 0)
                                            <button
                                                type="button"
                                                class="btn btn-success btn-sm"
                                                style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0;opacity:1;"
                                                title="Active"
                                                aria-label="Investment #{{ $investment->id }}: Active"
                                                disabled
                                            >
                                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm"
                                                style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0;opacity:1;"
                                                title="Inactive"
                                                aria-label="Investment #{{ $investment->id }}: Inactive"
                                                disabled
                                            >
                                                <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
                                            </button>
                                        @endif

                                        {{-- Read-only investment details. --}}
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0;"
                                            wire:click="showDetails({{ $investment->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="showDetails({{ $investment->id }})"
                                            title="View Investment Details"
                                            aria-label="View Investment #{{ $investment->id }} Details"
                                        >
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">No investment records found.</td>
                            </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end">TOTAL</td>
                            <td class="text-end">{{ number_format($totalInvestment, 2) }}</td>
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
                <div>{{ $investments->links() }}</div>
            </div>
        </div>
    </div>

    {{-- Investment Details Modal: read-only; no investment/status/balance changes. --}}
    <div
        class="modal fade"
        id="investmentDetailsModal"
        tabindex="-1"
        aria-labelledby="investmentDetailsModalLabel"
        aria-hidden="true"
        wire:ignore.self
    >
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="investmentDetailsModalLabel">
                        <i class="bi bi-info-circle me-2 text-primary" aria-hidden="true"></i>
                        Investment Details
                        @if($detailInvestment)
                            <span class="text-muted">#{{ $detailInvestment->id }}</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if($detailInvestment)
                        @php
                            $detailClient = $detailInvestment->investor;
                            $detailPackage = $detailInvestment->commission_info;
                            $formatDate = fn ($date) => $date
                                ? \Carbon\Carbon::parse($date)->format('d M Y, h:i A')
                                : '—';
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div class="small text-muted">Investment Record</div>
                                <div class="fw-bold">#{{ $detailInvestment->id }}</div>
                            </div>
                            <div>
                                @if((int) $detailInvestment->inactive === 0)
                                    <span class="badge text-bg-success">
                                        <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> Active
                                    </span>
                                @else
                                    <span class="badge text-bg-danger">
                                        <i class="bi bi-x-circle-fill me-1" aria-hidden="true"></i> Inactive
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-person me-1" aria-hidden="true"></i>
                                        Client Information
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr>
                                                        <th style="width:39%">Client ID</th>
                                                        <td>{{ $detailClient?->id ?? $detailInvestment->client_id ?? '—' }}</td>
                                                    </tr>
                                                    <tr><th>Name</th><td class="text-break">{{ $detailClient?->name ?? '—' }}</td></tr>
                                                    <tr><th>Phone</th><td class="text-break">{{ $detailClient?->phone ?? '—' }}</td></tr>
                                                    <tr><th>Email</th><td class="text-break">{{ $detailClient?->email ?? '—' }}</td></tr>
                                                    <tr><th>Address</th><td class="text-break">{{ $detailClient?->address ?? '—' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-box-seam me-1" aria-hidden="true"></i>
                                        Investment Package
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:39%">Package ID</th><td>{{ $detailInvestment->investment_id ?? '—' }}</td></tr>
                                                    <tr><th>Package Day</th><td>{{ $detailPackage?->day ?? '—' }}</td></tr>
                                                    <tr>
                                                        <th>Commission Rate</th>
                                                        <td>
                                                            @if($detailPackage && $detailPackage->deposite_commission !== null)
                                                                {{ number_format((float) $detailPackage->deposite_commission, 2) }}%
                                                            @else
                                                                —
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr><th>Package Started</th><td>{{ $formatDate($detailInvestment->package_started_at) }}</td></tr>
                                                    <tr>
                                                        <th>Investment Status</th>
                                                        <td>{{ (int) $detailInvestment->inactive === 0 ? 'Active' : 'Inactive' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card mb-0">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-cash-stack me-1" aria-hidden="true"></i>
                                        Investment Transaction Information
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:25%">Investment ID</th><td>{{ $detailInvestment->id }}</td></tr>
                                                    <tr><th>Amount</th><td class="fw-semibold">{{ number_format((float) ($detailInvestment->amount ?? 0), 2) }}</td></tr>
                                                    <tr><th>Before Investment</th><td>{{ number_format((float) ($detailInvestment->before_invest ?? 0), 2) }}</td></tr>
                                                    <tr><th>After Investment</th><td>{{ number_format((float) ($detailInvestment->after_invest ?? 0), 2) }}</td></tr>
                                                    <tr><th>Created At</th><td>{{ $formatDate($detailInvestment->created_at) }}</td></tr>
                                                    <tr><th>Last Updated</th><td>{{ $formatDate($detailInvestment->updated_at) }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Select an investment to view details.</p>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-investment-details-modal', () => {
                const modalElement = document.getElementById('investmentDetailsModal');

                if (modalElement && window.bootstrap && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        });
    </script>

</div>