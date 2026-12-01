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
                        <div class="col-md-3">

                            <label class="form-label">
                                Search
                            </label>

                            <input
                                type="text"
                                wire:model.live.debounce.400ms="search"
                                class="form-control"
                                placeholder="Sender / Receiver / Phone"
                            >

                        </div>


                        {{-- P2P ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                P2P ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="p2pId"
                                class="form-control"
                                placeholder="P2P ID"
                            >

                        </div>


                        {{-- Sender ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Sender ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="senderId"
                                class="form-control"
                                placeholder="Sender ID"
                            >

                        </div>


                        {{-- Receiver ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Receiver ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="receiverId"
                                class="form-control"
                                placeholder="Receiver ID"
                            >

                        </div>


                        {{-- Clear --}}
                        <div class="col-md-1 d-flex align-items-end">

                            <button
                                type="button"
                                wire:click="clearFilters"
                                class="btn btn-secondary w-100"
                                title="Clear Filters"
                            >
                                <i class="bi bi-x-lg"></i>
                            </button>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- DATE FILTER --}}
                    {{-- ================================================= --}}

                    <div class="row g-2 mb-3">

                        <div class="col-md-3">

                            <label class="form-label">
                                P2P From
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdFrom"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                P2P To
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdTo"
                                class="form-control"
                            >

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- SUMMARY --}}
                    {{-- ================================================= --}}

                    <div class="row g-3 mb-3">

                        <div class="col-md-3">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total P2P Amount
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

                                    <th style="text-align:center">
                                        P2P At
                                    </th>

                                    <th style="text-align:left">
                                        From
                                    </th>

                                    <th style="text-align:left">
                                        To
                                    </th>

                                    <th style="text-align:right">
                                        Amount
                                    </th>

                                    <th class="text-center" style="min-width: 100px;">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($p2ps as $p2p)

                                    <tr wire:key="p2p-{{ $p2p->id }}">

                                        {{-- SL --}}
                                        <td>
                                            {{ $p2ps->firstItem() + $loop->index }}
                                        </td>


                                        {{-- P2P At --}}
                                        <td style="text-align:center">

                                            {{ $p2p->created_at?->format('d M y, h:i A') }}

                                        </td>


                                        {{-- Sender --}}
                                        <td>

                                            {{ $p2p->sender->id ?? '' }}

                                            /

                                            {{ $p2p->sender->name ?? '' }}

                                        </td>


                                        {{-- Receiver --}}
                                        <td>

                                            {{ $p2p->receiver->id ?? '' }}

                                            /

                                            {{ $p2p->receiver->name ?? '' }}

                                        </td>


                                        {{-- Amount --}}
                                        <td style="text-align:right">

                                            {{ number_format($p2p->amount ?? 0, 2) }}

                                        </td>


                                        {{-- Action: existing success indicator + details --}}
                                        <td class="text-center align-middle">
                                            <div class="d-flex align-items-center justify-content-center gap-2">

                                                {{-- P2P records currently have no editable status field. --}}
                                                <span title="Success" aria-label="Success">
                                                    <button
                                                        type="button"
                                                        class="btn btn-success btn-sm"
                                                        style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0;"
                                                        disabled
                                                    >
                                                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                                    </button>
                                                </span>

                                                {{-- Read-only P2P details --}}
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-primary btn-sm"
                                                    style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0;"
                                                    wire:click="showDetails({{ $p2p->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="showDetails({{ $p2p->id }})"
                                                    title="View P2P Details"
                                                    aria-label="View details for P2P #{{ $p2p->id }}"
                                                >
                                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="text-center py-4"
                                        >
                                            No P2P records found.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>


                            {{-- ================================================= --}}
                            {{-- TOTAL --}}
                            {{-- ================================================= --}}

                            <tfoot>

                                <tr class="fw-bold">

                                    <td
                                        colspan="4"
                                        class="text-end"
                                    >
                                        TOTAL
                                    </td>

                                    <td style="text-align:right">

                                        {{ number_format($totalAmount, 2) }}

                                    </td>

                                    <td></td>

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

                            {{ $p2ps->firstItem() ?? 0 }}

                            to

                            {{ $p2ps->lastItem() ?? 0 }}

                            of

                            {{ $p2ps->total() }}

                            P2P records

                        </div>


                        <div>

                            {{ $p2ps->links() }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         P2P Details Modal (Read Only)
         ========================================================= --}}
    <div
        class="modal fade"
        id="p2pDetailsModal"
        tabindex="-1"
        aria-labelledby="p2pDetailsModalLabel"
        aria-hidden="true"
        wire:ignore.self
    >
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="p2pDetailsModalLabel">
                        <i class="bi bi-arrow-left-right me-2 text-primary"></i>
                        P2P Transaction Details
                        @if($detailP2P)
                            <span class="text-muted">#{{ $detailP2P->id }}</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if($detailP2P)
                        @php
                            $detailSender = $detailP2P->sender;
                            $detailReceiver = $detailP2P->receiver;
                            $dateOrDash = fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('d M Y, h:i A') : '—';
                        @endphp

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <div class="small text-muted">P2P Transaction</div>
                                <div class="fw-bold">#{{ $detailP2P->id }}</div>
                            </div>
                            <div class="text-md-end">
                                <div class="small text-muted">Status (current list display)</div>
                                <span class="badge text-bg-success">
                                    <i class="bi bi-check-circle-fill me-1"></i> Success
                                </span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-box-arrow-up-right me-1 text-danger"></i>
                                        Sender (From)
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:38%">Client ID</th><td>{{ $detailSender?->id ?? $detailP2P->from_id ?? '—' }}</td></tr>
                                                    <tr><th>Name</th><td class="text-break">{{ $detailSender?->name ?? '—' }}</td></tr>
                                                    <tr><th>Phone</th><td class="text-break">{{ $detailSender?->phone ?? '—' }}</td></tr>
                                                    <tr><th>Email</th><td class="text-break">{{ $detailSender?->email ?? '—' }}</td></tr>
                                                    <tr><th>Address</th><td class="text-break">{{ $detailSender?->address ?? '—' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-box-arrow-in-down-left me-1 text-success"></i>
                                        Receiver (To)
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:38%">Client ID</th><td>{{ $detailReceiver?->id ?? $detailP2P->to_id ?? '—' }}</td></tr>
                                                    <tr><th>Name</th><td class="text-break">{{ $detailReceiver?->name ?? '—' }}</td></tr>
                                                    <tr><th>Phone</th><td class="text-break">{{ $detailReceiver?->phone ?? '—' }}</td></tr>
                                                    <tr><th>Email</th><td class="text-break">{{ $detailReceiver?->email ?? '—' }}</td></tr>
                                                    <tr><th>Address</th><td class="text-break">{{ $detailReceiver?->address ?? '—' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card mb-0">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-cash-stack me-1"></i> Transaction Information
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:26%">P2P ID</th><td>#{{ $detailP2P->id }}</td></tr>
                                                    <tr><th>Amount</th><td class="fw-semibold text-success">{{ number_format((float) ($detailP2P->amount ?? 0), 2) }}</td></tr>
                                                    <tr><th>From Client ID</th><td>{{ $detailP2P->from_id }}</td></tr>
                                                    <tr><th>To Client ID</th><td>{{ $detailP2P->to_id }}</td></tr>
                                                    <tr><th>Created At</th><td>{{ $dateOrDash($detailP2P->created_at) }}</td></tr>
                                                    <tr><th>Updated At</th><td>{{ $dateOrDash($detailP2P->updated_at) }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Loading P2P details...</p>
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
            Livewire.on('open-p2p-details-modal', () => {
                const modal = document.getElementById('p2pDetailsModal');
                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        });
    </script>

</div>