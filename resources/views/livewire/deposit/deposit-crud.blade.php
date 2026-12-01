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
                                placeholder="Client / Phone / TrxID / Account"
                            >

                        </div>


                        {{-- Deposit ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Deposit ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="depositId"
                                class="form-control"
                                placeholder="Deposit ID"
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
                    {{-- ACCEPT DATE FILTER --}}
                    {{-- ========================================================= --}}

                    <div class="row g-2 mb-3">

                        <div class="col-md-3">

                            <label class="form-label">
                                Accept From
                            </label>

                            <input
                                type="date"
                                wire:model.live="acceptFrom"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Accept To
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

                        {{-- Total Amount --}}
                        <div class="col-md-6">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Deposit Amount
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalAmount, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Total Exchange Amount --}}
                        <div class="col-md-6">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Exchange Amount
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalExchangeAmount, 2) }}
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
                                        Deposit By
                                    </th>

                                    <th style="text-align:center">
                                        Deposit At
                                    </th>

                                    <th style="text-align:right">
                                        Amount
                                    </th>

                                    <th style="text-align:right">
                                        Exch. Amt.
                                    </th>

                                    <th style="text-align:center">
                                        Currency
                                    </th>

                                    <th style="text-align:center">
                                        Slip
                                    </th>

                                    <th style="text-align:center">
                                        Trx ID
                                    </th>

                                    <th style="text-align:center">
                                        Account
                                    </th>

                                    <th style="text-align:center">
                                        Accept At
                                    </th>

                                    <th style="text-align:center">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($deposits as $deposit)

                                    <tr wire:key="deposit-{{ $deposit->id }}">

                                        {{-- SL --}}
                                        <td>
                                            {{ $deposits->firstItem() + $loop->index }}
                                        </td>


                                        {{-- Client --}}
                                        <td>

                                            {{ $deposit->depositer->id ?? '' }}

                                            /

                                            {{ $deposit->depositer->name ?? '' }}

                                        </td>


                                        {{-- Deposit At --}}
                                        <td style="text-align:center">

                                            {{ $deposit->created_at?->format('d M y, h:i A') }}

                                        </td>


                                        {{-- Amount --}}
                                        <td style="text-align:right">

                                            {{ number_format($deposit->amount ?? 0, 2) }}

                                        </td>


                                        {{-- Exchange Amount --}}
                                        <td style="text-align:right">

                                            {{ number_format($deposit->exchange_amount ?? 0, 2) }}

                                        </td>


                                        {{-- Currency --}}
                                        <td style="text-align:center">

                                            {{ $deposit->account->operator->currency->name ?? '' }}

                                        </td>


                                        {{-- Slip --}}
                                        <td style="text-align:center">

                                            @if($deposit->deposit_doc)

                                                <img
                                                    src="{{ asset($deposit->deposit_doc) }}"
                                                    width="40"
                                                    height="40"
                                                    style="
                                                        cursor:pointer;
                                                        border-radius:5px;
                                                        object-fit:cover
                                                    "
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#slipModal"
                                                    onclick="showSlip('{{ asset($deposit->deposit_doc) }}')"
                                                >

                                            @else

                                                -

                                            @endif

                                        </td>


                                        {{-- Trx ID --}}
                                        <td
                                            style="
                                                width:150px;
                                                text-align:center;
                                                word-break:break-word;
                                                white-space:normal;
                                            "
                                        >

                                            {{ $deposit->trxid ?? '' }}

                                        </td>


                                        {{-- Account --}}
                                        <td
                                            style="
                                                width:200px;
                                                text-align:center;
                                                word-break:break-word;
                                                white-space:normal;
                                            "
                                        >

                                            {{ $deposit->account->account_no ?? '' }}

                                        </td>


                                        {{-- Accept At --}}
                                        <td style="text-align:center">

                                            {{ $deposit->accept_at?->format('d M y, h:i A') ?? '-' }}

                                        </td>


                                        {{-- Actions: compact status icon + read-only details --}}
                                        <td class="text-center align-middle" style="min-width:100px;">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2">

                                                @if((int) $deposit->status_id === 1)
                                                    <button
                                                        type="button"
                                                        class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        wire:click="openStatusModal({{ $deposit->id }})"
                                                        wire:loading.attr="disabled"
                                                        wire:target="openStatusModal({{ $deposit->id }})"
                                                        title="Pending — Update Deposit Status"
                                                        aria-label="Update pending deposit #{{ $deposit->id }}"
                                                    >
                                                        <i class="bi bi-clock-history"></i>
                                                    </button>
                                                @elseif((int) $deposit->status_id === 2)
                                                    <button
                                                        type="button"
                                                        class="btn btn-success btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $deposit->status?->name ?? 'Success' }}"
                                                        aria-label="Deposit #{{ $deposit->id }}: {{ $deposit->status?->name ?? 'Success' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                @elseif((int) $deposit->status_id === 3)
                                                    <button
                                                        type="button"
                                                        class="btn btn-danger btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $deposit->status?->name ?? 'Cancelled' }}"
                                                        aria-label="Deposit #{{ $deposit->id }}: {{ $deposit->status?->name ?? 'Cancelled' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                @else
                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $deposit->status?->name ?? 'Unknown status' }}"
                                                        aria-label="Deposit #{{ $deposit->id }}: {{ $deposit->status?->name ?? 'Unknown status' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-question-lg"></i>
                                                    </button>
                                                @endif

                                                <button
                                                    type="button"
                                                    class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center"
                                                    style="width:34px; height:34px; padding:0;"
                                                    wire:click="showDetails({{ $deposit->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="showDetails({{ $deposit->id }})"
                                                    title="View Deposit & Banking Details"
                                                    aria-label="View details of deposit #{{ $deposit->id }}"
                                                >
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="11"
                                            class="text-center py-4"
                                        >
                                            No deposit records found.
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

                                    <td class="text-end">
                                        {{ number_format($totalExchangeAmount, 2) }}
                                    </td>

                                    <td colspan="6"></td>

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
                            {{ $deposits->firstItem() ?? 0 }}

                            to

                            {{ $deposits->lastItem() ?? 0 }}

                            of

                            {{ $deposits->total() }}

                            deposits

                        </div>


                        <div>

                            {{ $deposits->links() }}

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="slipModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Deposit Slip</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body text-center">

                    <img id="slipImage"
                        src=""
                        class="img-fluid rounded">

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
                    <h5>Update Deposit Status</h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">



                    @if($selectedDeposit)

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered">

                            <tr>
                                <th width="35%">Deposit By</th>
                                <td>
                                    {{ $selectedDeposit->depositer->id ?? '' }}
                                    /
                                    {{ $selectedDeposit->depositer->name ?? '' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Deposit At</th>
                                <td>
                                    {{ $selectedDeposit->created_at->format('d M y, h:i A') }}
                                </td>
                            </tr>

                            <tr>
                                <th>Amount</th>
                                <td style="text-align:right">
                                    {{ number_format($selectedDeposit->amount,2) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Currency</th>
                                <td>
                                    {{ $selectedDeposit->account->operator->currency->name ?? '' }}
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
                            Accept
                        </option>

                        <option value="3">
                            Reject
                        </option>

                    </select>

                    <div class="mt-3">
                        <label for="depositStatusRemarks" class="form-label">Remarks (optional)</label>
                        <input
                            type="text"
                            id="depositStatusRemarks"
                            wire:model="selectedRemarks"
                            class="form-control @error('selectedRemarks') is-invalid @enderror"
                            maxlength="1000"
                            placeholder="Enter remarks"
                        >
                        @error('selectedRemarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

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
         Deposit Details Modal (read-only)
         =========================================================== --}}
    <div
        class="modal fade"
        id="depositDetailsModal"
        tabindex="-1"
        aria-labelledby="depositDetailsModalLabel"
        aria-hidden="true"
        wire:ignore.self
    >
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="depositDetailsModalLabel">
                        <i class="bi bi-receipt-cutoff me-2 text-primary"></i>
                        Deposit Details
                        @if($detailDeposit)
                            <span class="text-muted">#{{ $detailDeposit->id }}</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if($detailDeposit)
                        @php
                            $detailClient = $detailDeposit->depositer;
                            $detailAccount = $detailDeposit->account;
                            $detailOperator = $detailAccount?->operator;
                            $detailCurrency = $detailOperator?->currency?->name ?? '—';
                            $detailStatus = $detailDeposit->status?->name ?? 'Unknown';
                            $dateOrDash = fn ($date) => $date ? \Carbon\Carbon::parse($date)->format('d M Y, h:i A') : '—';
                            $moneyOrDash = fn ($amount) => $amount === null ? '—' : number_format((float) $amount, 2);
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div class="small text-muted">Transaction status</div>
                                <span class="badge {{ (int) $detailDeposit->status_id === 1 ? 'text-bg-warning' : ((int) $detailDeposit->status_id === 2 ? 'text-bg-success' : ((int) $detailDeposit->status_id === 3 ? 'text-bg-danger' : 'text-bg-secondary')) }}">
                                    {{ $detailStatus }}
                                </span>
                            </div>
                            <div class="text-md-end">
                                <div class="small text-muted">Deposit ID</div>
                                <div class="fw-bold">#{{ $detailDeposit->id }}</div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-person me-1"></i> Client Information
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm table-bordered mb-0 align-middle">
                                            <tbody>
                                                <tr><th style="width:38%">Client ID</th><td>{{ $detailClient?->id ?? '—' }}</td></tr>
                                                <tr><th>Client Name</th><td class="text-break">{{ $detailClient?->name ?? '—' }}</td></tr>
                                                <tr><th>Phone</th><td class="text-break">{{ $detailClient?->phone ?? '—' }}</td></tr>
                                                <tr><th>Email</th><td class="text-break">{{ $detailClient?->email ?? '—' }}</td></tr>
                                                <tr><th>Address</th><td class="text-break">{{ $detailClient?->address ?? '—' }}</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-bank me-1"></i> Banking / Receiving Account
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm table-bordered mb-0 align-middle">
                                            <tbody>
                                                <tr><th style="width:38%">Account ID</th><td>{{ $detailAccount?->id ?? '—' }}</td></tr>
                                                <tr><th>Account Name</th><td class="text-break fw-semibold">{{ $detailAccount?->account_name ?? '—' }}</td></tr>
                                                <tr><th>Account Number</th><td class="text-break fw-semibold">{{ $detailAccount?->account_no ?? '—' }}</td></tr>
                                                <tr><th>Bank / Operator</th><td class="text-break">{{ $detailOperator?->name ?? '—' }}</td></tr>
                                                <tr><th>Currency</th><td>{{ $detailCurrency }}</td></tr>
                                                <tr><th>Account Status</th><td>
                                                    @if($detailAccount && $detailAccount->inactive !== null)
                                                        {{ (int) $detailAccount->inactive === 1 ? 'Inactive' : 'Active' }}
                                                    @else
                                                        —
                                                    @endif
                                                </td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-cash-coin me-1"></i> Deposit Transaction
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:26%">Deposit Amount</th><td class="fw-semibold">{{ $moneyOrDash($detailDeposit->amount) }}</td></tr>
                                                    <tr><th>Exchange Amount</th><td class="fw-semibold text-success">{{ $moneyOrDash($detailDeposit->exchange_amount) }} {{ $detailCurrency !== '—' ? $detailCurrency : '' }}</td></tr>
                                                    <tr><th>Transaction ID</th><td class="text-break">{{ $detailDeposit->trxid ?: '—' }}</td></tr>
                                                    <tr><th>Deposit Created At</th><td>{{ $dateOrDash($detailDeposit->created_at) }}</td></tr>
                                                    <tr><th>Accepted At</th><td>{{ $dateOrDash($detailDeposit->accept_at) }}</td></tr>
                                                    <tr><th>Last Updated At</th><td>{{ $dateOrDash($detailDeposit->updated_at) }}</td></tr>
                                                    <tr><th>Status</th><td>{{ $detailStatus }}</td></tr>
                                                    <tr><th>Remarks</th><td class="text-break" style="white-space:pre-wrap">{{ $detailDeposit->remarks ?: '—' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="card mb-0">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-image me-1"></i> Deposit Slip
                                    </div>
                                    <div class="card-body text-center">
                                        @if($detailDeposit->deposit_doc)
                                            <a
                                                href="{{ asset($detailDeposit->deposit_doc) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                title="Open deposit slip"
                                            >
                                                <img
                                                    src="{{ asset($detailDeposit->deposit_doc) }}"
                                                    class="img-fluid rounded border"
                                                    style="max-height:320px; object-fit:contain;"
                                                    alt="Deposit slip for transaction #{{ $detailDeposit->id }}"
                                                >
                                            </a>
                                            <div class="small text-muted mt-2">Click the image to open the full-size slip.</div>
                                        @else
                                            <span class="text-muted">No slip uploaded.</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Loading deposit details...</p>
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
        function showSlip(image){
            document.getElementById('slipImage').src = image;
        }
    </script>

    <script>
        document.addEventListener('livewire:init', () => {

            Livewire.on('openStatusModal', () => {
                new bootstrap.Modal(document.getElementById('statusModal')).show();
            });

            Livewire.on('closeStatusModal', () => {
                bootstrap.Modal.getInstance(document.getElementById('statusModal'))?.hide();
            });

            Livewire.on('open-deposit-details-modal', () => {
                const modal = document.getElementById('depositDetailsModal');
                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });

        });
    </script>


</div>