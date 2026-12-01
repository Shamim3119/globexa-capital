@php
    use App\Helpers\Toast;
@endphp


<div>
    <br>
    <div class='row'>
        <div class='col-12 col-md-12 col-lg-12'>


            <div class="card card-primary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">{{ ucfirst($activeTab) }} List</div>
                </div>
                <div class="card-body">

                    {{-- ========================================================= --}}
                    {{-- FILTERS --}}
                    {{-- ========================================================= --}}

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
                                placeholder="Client Name / Phone"
                            >

                        </div>


                        {{-- Refund ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Refund ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="refundId"
                                class="form-control"
                                placeholder="Refund ID"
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


                        {{-- Investment ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Investment ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="investmentId"
                                class="form-control"
                                placeholder="Investment ID"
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


                    {{-- ========================================================= --}}
                    {{-- CREATED DATE --}}
                    {{-- ========================================================= --}}

                    <div class="row g-2 mb-3">

                        <div class="col-md-3">

                            <label class="form-label">
                                Created From
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdFrom"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Created To
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdTo"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Refund From
                            </label>

                            <input
                                type="date"
                                wire:model.live="acceptFrom"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Refund To
                            </label>

                            <input
                                type="date"
                                wire:model.live="acceptTo"
                                class="form-control"
                            >

                        </div>

                    </div>


                    {{-- ========================================================= --}}
                    {{-- SUMMARY --}}
                    {{-- ========================================================= --}}

                    <div class="row g-3 mb-3">

                        {{-- Amount --}}
                        <div class="col-md-3">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Amount
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalAmount, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Charge --}}
                        <div class="col-md-3">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Charge
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalCharge, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Deduct --}}
                        <div class="col-md-3">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Deduct
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalDeduct, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Return --}}
                        <div class="col-md-3">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Return
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalReturn, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ========================================================= --}}
                    {{-- TABLE --}}
                    {{-- ========================================================= --}}

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead>

                                <tr>

                                    <th style="width:2%">
                                        SL
                                    </th>

                                    <th>
                                        Apply By
                                    </th>

                                    <th style="text-align:center">
                                        Apply At
                                    </th>

                                    <th style="text-align:center">
                                        Charge
                                    </th>

                                    <th style="text-align:center">
                                        Pass Day
                                    </th>

                                    <th style="text-align:right">
                                        Amount
                                    </th>

                                    <th style="text-align:right">
                                        Deduct
                                    </th>

                                    <th style="text-align:right">
                                        Return
                                    </th>

                                    <th style="text-align:center">
                                        Refund At
                                    </th>

                                    <th style="text-align:center">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($refunds as $refund)

                                    <tr wire:key="refund-{{ $refund->id }}">

                                        {{-- SL --}}
                                        <td>
                                            {{ $refunds->firstItem() + $loop->index }}
                                        </td>


                                        {{-- Client --}}
                                        <td>

                                            {{ $refund->member->id ?? '' }}

                                            /

                                            {{ $refund->member->name ?? '' }}

                                        </td>


                                        {{-- Apply At --}}
                                        <td style="text-align:center">

                                            {{ $refund->created_at?->format('d M y, h:i A') }}

                                        </td>


                                        {{-- Charge --}}
                                        <td style="text-align:center">

                                            {{ number_format($refund->charge ?? 0, 2) }}

                                        </td>


                                        {{-- Pass Day --}}
                                        <td style="text-align:center">

                                            {{ $refund->pass_day ?? 0 }}

                                        </td>


                                        {{-- Amount --}}
                                        <td style="text-align:right">

                                            {{ number_format($refund->amount ?? 0, 2) }}

                                        </td>


                                        {{-- Deduct --}}
                                        <td style="text-align:right">

                                            {{ number_format($refund->deduct ?? 0, 2) }}

                                        </td>


                                        {{-- Return --}}
                                        <td style="text-align:right">

                                            {{ number_format($refund->return_amount ?? 0, 2) }}

                                        </td>


                                        {{-- Refund At --}}
                                        <td style="text-align:center">

                                            {{ $refund->accept_at?->format('d M y, h:i A') ?? '-' }}

                                        </td>


                                        {{-- Actions: compact status indicator + read-only details --}}
                                        <td class="text-center align-middle" style="min-width:100px;">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2">

                                                @if((int) $refund->status_id === 1)
                                                    <button
                                                        type="button"
                                                        class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        wire:click="openStatusModal({{ $refund->id }})"
                                                        wire:loading.attr="disabled"
                                                        wire:target="openStatusModal({{ $refund->id }})"
                                                        title="Pending — Update Refund Status"
                                                        aria-label="Update pending refund #{{ $refund->id }}"
                                                    >
                                                        <i class="bi bi-clock-history"></i>
                                                    </button>
                                                @elseif((int) $refund->status_id === 2)
                                                    <button
                                                        type="button"
                                                        class="btn btn-success btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $refund->status?->name ?? 'Success' }}"
                                                        aria-label="Refund #{{ $refund->id }}: {{ $refund->status?->name ?? 'Success' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                @elseif((int) $refund->status_id === 3)
                                                    <button
                                                        type="button"
                                                        class="btn btn-danger btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $refund->status?->name ?? 'Cancelled' }}"
                                                        aria-label="Refund #{{ $refund->id }}: {{ $refund->status?->name ?? 'Cancelled' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                @else
                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $refund->status?->name ?? 'Unknown status' }}"
                                                        aria-label="Refund #{{ $refund->id }}: {{ $refund->status?->name ?? 'Unknown status' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-question-lg"></i>
                                                    </button>
                                                @endif

                                                <button
                                                    type="button"
                                                    class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center"
                                                    style="width:34px; height:34px; padding:0;"
                                                    wire:click="showDetails({{ $refund->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="showDetails({{ $refund->id }})"
                                                    title="View Refund Details"
                                                    aria-label="View details of refund #{{ $refund->id }}"
                                                >
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="10"
                                            class="text-center py-4"
                                        >
                                            No refund records found.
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

                                    <td class="text-center">
                                        {{ number_format($totalCharge, 2) }}
                                    </td>

                                    <td></td>

                                    <td class="text-end">
                                        {{ number_format($totalAmount, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($totalDeduct, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($totalReturn, 2) }}
                                    </td>

                                    <td colspan="2"></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>


                    {{-- ========================================================= --}}
                    {{-- PAGINATION --}}
                    {{-- ========================================================= --}}

                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <div class="text-muted">

                            Showing
                            {{ $refunds->firstItem() ?? 0 }}

                            to

                            {{ $refunds->lastItem() ?? 0 }}

                            of

                            {{ $refunds->total() }}

                            refunds

                        </div>


                        <div>

                            {{ $refunds->links() }}

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

 
    <div class="modal fade"
        id="statusModal"
        tabindex="-1"
        wire:ignore.self>

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">
                    <h5>Update Refund Status</h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">



                    @if($selectedRefund)

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered">

                            <tr>
                                <th width="35%">Refund By</th>
                                <td>
                                    {{ $selectedRefund->member->id ?? '' }}
                                    /
                                    {{ $selectedRefund->member->name ?? '' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Refund At</th>
                                <td>
                                    {{ $selectedRefund->created_at->format('d M y, h:i A') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Charge</th>
                                <td style="text-align:left">
                                    {{ number_format($selectedRefund->charge,2) }}
                                </td>
                            </tr>
                            <tr>
                                <th>Pass Day</th>
                                <td style="text-align:left">
                                    {{ number_format($selectedRefund->pass_day) }}
                                </td>
                            </tr>
                            
            
                              
        
                            <tr>
                                <th>Amount</th>
                                <td style="text-align:left">
                                    {{ number_format($selectedRefund->amount,2) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Deduct</th>
                                <td style="text-align:left">
                                    {{ number_format($selectedRefund->deduct,2) }}
                                </td>
                            </tr>
                            
                            <tr>
                                <th>Return</th>
                                <td style="text-align:left">
                                    {{ number_format($selectedRefund->return_amount,2) }}
                                </td>
                            </tr>

                        </table>
                    </div>

                    @endif


                    <select
                        class="form-select"
                        wire:model="selectedStatus">

                        <option value="">Select Status</option>

                        <option value="2">
                            Success
                        </option>
 

                    </select>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-primary"
                        wire:click="updateStatus">
                        Save
                    </button>

                </div>

            </div>

        </div>

    </div>

    {{-- ===========================================================
         Refund Details Modal (read-only)
         =========================================================== --}}
    <div
        class="modal fade"
        id="refundDetailsModal"
        tabindex="-1"
        aria-labelledby="refundDetailsModalLabel"
        aria-hidden="true"
        wire:ignore.self
    >
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="refundDetailsModalLabel">
                        <i class="bi bi-receipt me-2 text-primary"></i>
                        Refund Details
                        @if($detailRefund)
                            <span class="text-muted">#{{ $detailRefund->id }}</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if($detailRefund)
                        @php
                            $detailClient = $detailRefund->member;
                            $detailStatus = $detailRefund->status?->name ?? 'Unknown';
                            $dateOrDash = fn ($date) => $date ? \Carbon\Carbon::parse($date)->format('d M Y, h:i A') : '—';
                            $moneyOrDash = fn ($amount) => $amount === null ? '—' : number_format((float) $amount, 2);
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div class="small text-muted">Refund Status</div>
                                <span class="badge {{ (int) $detailRefund->status_id === 1 ? 'text-bg-warning' : ((int) $detailRefund->status_id === 2 ? 'text-bg-success' : ((int) $detailRefund->status_id === 3 ? 'text-bg-danger' : 'text-bg-secondary')) }}">
                                    {{ $detailStatus }}
                                </span>
                            </div>
                            <div class="text-md-end">
                                <div class="small text-muted">Refund ID</div>
                                <div class="fw-bold">#{{ $detailRefund->id }}</div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-person me-1"></i> Client Information
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:38%">Client ID</th><td>{{ $detailClient?->id ?? $detailRefund->client_id ?? '—' }}</td></tr>
                                                    <tr><th>Client Name</th><td class="text-break">{{ $detailClient?->name ?? '—' }}</td></tr>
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
                                        <i class="bi bi-diagram-3 me-1"></i> Refund / Investment Reference
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:38%">Refund ID</th><td>#{{ $detailRefund->id }}</td></tr>
                                                    <tr><th>Investment ID</th><td>{{ $detailRefund->investment_id ?? '—' }}</td></tr>
                                                    <tr><th>Pass Day</th><td>{{ $detailRefund->pass_day ?? '—' }}</td></tr>
                                                    <tr><th>Status</th><td>{{ $detailStatus }}</td></tr>
                                                    <tr><th>Status ID</th><td>{{ $detailRefund->status_id ?? '—' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-cash-coin me-1"></i> Refund Financial Breakdown
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:26%">Refund Amount</th><td class="fw-semibold">{{ $moneyOrDash($detailRefund->amount) }}</td></tr>
                                                    <tr><th>Charge</th><td>{{ $moneyOrDash($detailRefund->charge) }}</td></tr>
                                                    <tr><th>Deduct</th><td>{{ $moneyOrDash($detailRefund->deduct) }}</td></tr>
                                                    <tr><th>Return Amount</th><td class="fw-semibold text-success">{{ $moneyOrDash($detailRefund->return_amount) }}</td></tr>
                                                    <tr><th>Pass Day</th><td>{{ $detailRefund->pass_day ?? '—' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="card mb-0">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-clock-history me-1"></i> Refund Timeline
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:26%">Applied At</th><td>{{ $dateOrDash($detailRefund->created_at) }}</td></tr>
                                                    <tr><th>Refund Processed At</th><td>{{ $dateOrDash($detailRefund->accept_at) }}</td></tr>
                                                    <tr><th>Last Updated At</th><td>{{ $dateOrDash($detailRefund->updated_at) }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Loading refund details...</p>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {!! Toast::get_toast_message() !!}

    <script>
        document.addEventListener('livewire:init', () => {

            Livewire.on('openStatusModal', () => {
                new bootstrap.Modal(document.getElementById('statusModal')).show();
            });

            Livewire.on('closeStatusModal', () => {
                bootstrap.Modal.getInstance(document.getElementById('statusModal'))?.hide();
            });

            Livewire.on('open-refund-details-modal', () => {
                const modal = document.getElementById('refundDetailsModal');
                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });

        });
    </script>


</div>