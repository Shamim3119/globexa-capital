<div>
    <br>

    <div class="row">

        <div class="col-12">

            <div class="card card-primary card-outline mb-4">

                {{-- ================================================= --}}
                {{-- HEADER --}}
                {{-- ================================================= --}}

                <div class="card-header">

                    <div class="card-title">
                        {{ ucfirst($activeTab) }} List
                    </div>

                </div>


                <div class="card-body">

                    {{-- ================================================= --}}
                    {{-- FILTERS --}}
                    {{-- ================================================= --}}

                    <div class="row g-2 mb-3">

                        {{-- General Search --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Search
                            </label>

                            <input
                                type="text"
                                wire:model.live.debounce.400ms="search"
                                class="form-control"
                                placeholder="Client Name / Phone"
                            >

                        </div>


                        {{-- Transfer ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Transfer ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="transferId"
                                class="form-control"
                                placeholder="Transfer ID"
                            >

                        </div>


                        {{-- Client ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Client ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="clientId"
                                class="form-control"
                                placeholder="Client ID"
                            >

                        </div>


                        {{-- Created From --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Created From
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdFrom"
                                class="form-control"
                            >

                        </div>


                        {{-- Created To --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Created To
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdTo"
                                class="form-control"
                            >

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- CLEAR FILTER --}}
                    {{-- ================================================= --}}

                    <div class="mb-3">

                        <button
                            type="button"
                            wire:click="clearFilters"
                            class="btn btn-secondary"
                        >
                            <i class="bi bi-x-lg"></i>
                            Clear Filters
                        </button>

                    </div>


                    {{-- ================================================= --}}
                    {{-- SUMMARY --}}
                    {{-- ================================================= --}}

                    <div class="row mb-3">

                        <div class="col-md-4">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Transfer Amount
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalAmount, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- TABLE --}}
                    {{-- ================================================= --}}

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead>

                                <tr>

                                    <th style="width:2%">
                                        SL
                                    </th>

                                    <th>
                                        Transfer By
                                    </th>

                                    <th style="text-align:center">
                                        Transfer At
                                    </th>

                                    <th style="text-align:right">
                                        Amount
                                    </th>

                                    <th style="text-align:right">
                                        Before Income
                                    </th>

                                    <th style="text-align:right">
                                        After Income
                                    </th>

                                    <th style="text-align:right">
                                        Before Deposit
                                    </th>

                                    <th style="text-align:right">
                                        After Deposit
                                    </th>

                                    <th class="text-center" style="min-width: 100px;">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($transfers as $transfer)

                                    <tr wire:key="transfer-{{ $transfer->id }}">

                                        {{-- SL --}}
                                        <td>
                                            {{ $transfers->firstItem() + $loop->index }}
                                        </td>


                                        {{-- Client --}}
                                        <td>

                                            {{ $transfer->member->id ?? '' }}

                                            /

                                            {{ $transfer->member->name ?? '' }}

                                        </td>


                                        {{-- Transfer At --}}
                                        <td style="text-align:center">

                                            {{ $transfer->created_at?->format('d M y, h:i A') }}

                                        </td>


                                        {{-- Amount --}}
                                        <td style="text-align:right">

                                            {{ number_format($transfer->amount ?? 0, 2) }}

                                        </td>


                                        {{-- Before Income --}}
                                        <td style="text-align:right">

                                            {{ number_format($transfer->bofore_incom ?? 0, 2) }}

                                        </td>


                                        {{-- After Income --}}
                                        <td style="text-align:right">

                                            {{ number_format($transfer->after_incom ?? 0, 2) }}

                                        </td>


                                        {{-- Before Deposit --}}
                                        <td style="text-align:right">

                                            {{ number_format($transfer->before_deposit ?? 0, 2) }}

                                        </td>


                                        {{-- After Deposit --}}
                                        <td style="text-align:right">

                                            {{ number_format($transfer->after_deposit ?? 0, 2) }}

                                        </td>


                                        {{-- Action: existing Success indicator and new read-only Details --}}
                                        <td class="text-center align-middle">
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                {{-- Existing status display, now icon-only. No editable status exists. --}}
                                                <span
                                                    class="btn btn-success btn-sm d-inline-flex align-items-center justify-content-center"
                                                    style="width:34px;height:34px;padding:0;cursor:default;"
                                                    title="Success"
                                                    aria-label="Success"
                                                >
                                                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                                </span>

                                                {{-- Transfer details (read-only) --}}
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center"
                                                    style="width:34px;height:34px;padding:0;"
                                                    wire:click="showDetails({{ $transfer->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="showDetails({{ $transfer->id }})"
                                                    title="View Transfer Details"
                                                    aria-label="View details for Transfer #{{ $transfer->id }}"
                                                >
                                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="9"
                                            class="text-center py-4"
                                        >
                                            No transfer records found.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>


                            {{-- ================================================= --}}
                            {{-- TOTAL --}}
                            {{-- ================================================= --}}

                            <tfoot>

                                <tr class="fw-bold">

                                    <td colspan="3" class="text-end">
                                        TOTAL
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($totalAmount, 2) }}
                                    </td>

                                    <td colspan="5"></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>


                    {{-- ================================================= --}}
                    {{-- PAGINATION --}}
                    {{-- ================================================= --}}

                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <div class="text-muted">

                            Showing
                            {{ $transfers->firstItem() ?? 0 }}

                            to

                            {{ $transfers->lastItem() ?? 0 }}

                            of

                            {{ $transfers->total() }}

                            transfers

                        </div>


                        <div>

                            {{ $transfers->links() }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         TRANSFER DETAILS MODAL - READ ONLY
         ========================================================= --}}
    <div
        wire:ignore.self
        class="modal fade"
        id="transferDetailsModal"
        tabindex="-1"
        aria-labelledby="transferDetailsModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="transferDetailsModalLabel">
                        <i class="bi bi-arrow-left-right me-2 text-primary"></i>
                        Transfer Details
                        @if($detailTransfer)
                            <span class="text-muted">#{{ $detailTransfer->id }}</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if($detailTransfer)
                        @php
                            $detailMember = $detailTransfer->member;
                            $dateOrDash = fn ($value) => $value
                                ? \Carbon\Carbon::parse($value)->format('d M Y, h:i A')
                                : '—';
                            $money = fn ($value) => number_format((float) ($value ?? 0), 2);
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div class="small text-muted">Transfer ID</div>
                                <div class="fw-bold">#{{ $detailTransfer->id }}</div>
                            </div>
                            <span class="badge text-bg-success">
                                <i class="bi bi-check-circle-fill me-1"></i> Success (list status)
                            </span>
                        </div>

                        <div class="row g-3">
                            {{-- Client information --}}
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-person-vcard me-1"></i> Client Information
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:36%">Client ID</th><td>{{ $detailMember?->id ?? $detailTransfer->client_id ?? '—' }}</td></tr>
                                                    <tr><th>Name</th><td class="text-break">{{ $detailMember?->name ?? '—' }}</td></tr>
                                                    <tr><th>Phone</th><td class="text-break">{{ $detailMember?->phone ?? '—' }}</td></tr>
                                                    <tr><th>Email</th><td class="text-break">{{ $detailMember?->email ?? '—' }}</td></tr>
                                                    <tr><th>Address</th><td class="text-break">{{ $detailMember?->address ?? '—' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Transfer record metadata --}}
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-receipt me-1"></i> Transaction Information
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:36%">Transfer ID</th><td>#{{ $detailTransfer->id }}</td></tr>
                                                    <tr><th>Client ID</th><td>{{ $detailTransfer->client_id }}</td></tr>
                                                    <tr><th>Amount</th><td class="fw-semibold text-primary">{{ $money($detailTransfer->amount) }}</td></tr>
                                                    <tr><th>Transfer At</th><td>{{ $dateOrDash($detailTransfer->created_at) }}</td></tr>
                                                    <tr><th>Updated At</th><td>{{ $dateOrDash($detailTransfer->updated_at) }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Snapshot of balances stored on this transfer record --}}
                            <div class="col-12">
                                <div class="card mb-0">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-wallet2 me-1"></i> Balance Before &amp; After Transfer
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:30%">Balance</th>
                                                        <th class="text-end">Before Transfer</th>
                                                        <th class="text-end">After Transfer</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th>Income Balance</th>
                                                        <td class="text-end">{{ $money($detailTransfer->bofore_incom) }}</td>
                                                        <td class="text-end">{{ $money($detailTransfer->after_incom) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Deposit Balance</th>
                                                        <td class="text-end">{{ $money($detailTransfer->before_deposit) }}</td>
                                                        <td class="text-end">{{ $money($detailTransfer->after_deposit) }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <p class="small text-muted mt-2 mb-0">
                                            These values are the historical balances saved with this transfer,
                                            not the client's current balances.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-muted py-3">Loading transfer details...</div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-transfer-details-modal', () => {
                const modalElement = document.getElementById('transferDetailsModal');
                if (modalElement && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        });
    </script>

</div>