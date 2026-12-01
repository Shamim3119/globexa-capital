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


                        {{-- Withdraw ID --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Withdraw ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="withdrawId"
                                class="form-control"
                                placeholder="Withdraw ID"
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
                    {{-- SEND DATE FILTER --}}
                    {{-- ========================================================= --}}

                    <div class="row g-2 mb-3">

                        <div class="col-md-3">

                            <label class="form-label">
                                Send From
                            </label>

                            <input
                                type="date"
                                wire:model.live="sendFrom"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Send To
                            </label>

                            <input
                                type="date"
                                wire:model.live="sendTo"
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
                                        Total Withdraw Amount
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalAmount, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Total Send Amount --}}
                        <div class="col-md-6">

                            <div class="card border">

                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Send Amount
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalSendAmount, 2) }}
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
                                        ID
                                    </th>

                                    <th>
                                        With. By
                                    </th>

                                    <th style="text-align:center">
                                        With. At
                                    </th>

                                    <th style="text-align:center">
                                        Slip
                                    </th>

                                    <th>
                                        TrxID
                                    </th>

                                    <th>
                                        Acc. Info
                                    </th>

                                    <th style="text-align:center">
                                        Send At
                                    </th>

                                    <th style="text-align:right">
                                        Amount
                                    </th>

                                    <th style="text-align:center">
                                        Currency
                                    </th>

                                    <th style="text-align:right">
                                        Rate
                                    </th>

                                    <th style="text-align:right">
                                        Send Amt.
                                    </th>

                                    <th style="text-align:center; min-width:100px;">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($withdraws as $withdraw)

                                    <tr wire:key="withdraw-{{ $withdraw->id }}">

                                        {{-- ID --}}
                                        <td>
                                            {{ $withdraw->id ?? '' }}
                                        </td>


                                        {{-- Client --}}
                                         <td style="text-align:center; width:150px;">

                                            {{ $withdraw->withdrawer->id ?? '' }}

                                            /

                                            {{ $withdraw->withdrawer->name ?? '' }}

                                        </td>


                                        {{-- Created --}}
                                        <td style="text-align:center; width:100px;">

                                            {{ $withdraw->created_at?->format('d M y, h:i A') }}

                                        </td>


                                        {{-- Slip --}}
                                        <td style="text-align:center">

                                            @if($withdraw->withdraw_doc)

                                                <img
                                                    src="{{ asset($withdraw->withdraw_doc) }}"
                                                    width="40"
                                                    height="40"
                                                    style="
                                                        cursor:pointer;
                                                        border-radius:5px;
                                                        object-fit:cover
                                                    "
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#slipModal"
                                                    onclick="showSlip('{{ asset($withdraw->withdraw_doc) }}')"
                                                >

                                            @else

                                                -

                                            @endif

                                        </td>


                                        {{-- Trx ID --}}
                                        <td
                                            style="
                                                width:150px;
                                                text-align:left;
                                                word-break:break-word;
                                                white-space:normal;
                                            "
                                        >

                                            {{ $withdraw->trxid ?? '' }}

                                        </td>


                                        {{-- Account --}}
                                        <td
                                            style="
                                                width:200px;
                                                text-align:left;
                                                word-break:break-word;
                                                white-space:normal;
                                            "
                                        >

                                            {{ $withdraw->account->account_no ?? '' }}

                                            /

                                            {{ $withdraw->account->operator->name ?? '' }}

                                        </td>


                                        {{-- Send At --}}
                                        <td style="text-align:center; width:100px;">

                                            {{ $withdraw->send_at?->format('d M y, h:i A') ?? '-' }}

                                        </td>


                                        {{-- Amount --}}
                                        <td style="text-align:right">

                                            {{ number_format($withdraw->amount ?? 0, 2) }}

                                        </td>


                                        {{-- Currency --}}
                                        <td style="text-align:center">

                                            {{ $withdraw->account->operator->currency->name ?? '' }}

                                        </td>


                                        {{-- Rate --}}
                                        <td style="text-align:right">

                                            {{ number_format($withdraw->rate ?? 0, 2) }}

                                        </td>


                                        {{-- Send Amount --}}
                                        <td style="text-align:right">

                                            {{ number_format($withdraw->send_amount ?? 0, 2) }}

                                        </td>

                                        {{-- Actions: status icon and read-only details button --}}
                                        <td class="text-center align-middle" style="min-width:100px;">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2">

                                                {{-- Existing status action: editable only when pending --}}
                                                @if((int) $withdraw->status_id === 1)
                                                    <button
                                                        type="button"
                                                        class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        wire:click="openStatusModal({{ $withdraw->id }})"
                                                        wire:loading.attr="disabled"
                                                        wire:target="openStatusModal({{ $withdraw->id }})"
                                                        title="Pending — Update Withdraw Status"
                                                        aria-label="Update pending withdraw #{{ $withdraw->id }}"
                                                    >
                                                        <i class="bi bi-clock-history"></i>
                                                    </button>
                                                @elseif((int) $withdraw->status_id === 2)
                                                    <button
                                                        type="button"
                                                        class="btn btn-success btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $withdraw->status?->name ?? 'Success' }}"
                                                        aria-label="Withdraw #{{ $withdraw->id }}: {{ $withdraw->status?->name ?? 'Success' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                @elseif((int) $withdraw->status_id === 3)
                                                    <button
                                                        type="button"
                                                        class="btn btn-danger btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $withdraw->status?->name ?? 'Cancelled' }}"
                                                        aria-label="Withdraw #{{ $withdraw->id }}: {{ $withdraw->status?->name ?? 'Cancelled' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                @else
                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary btn-sm d-inline-flex align-items-center justify-content-center"
                                                        style="width:34px; height:34px; padding:0;"
                                                        title="{{ $withdraw->status?->name ?? 'Unknown status' }}"
                                                        aria-label="Withdraw #{{ $withdraw->id }}: {{ $withdraw->status?->name ?? 'Unknown status' }}"
                                                        disabled
                                                    >
                                                        <i class="bi bi-question-lg"></i>
                                                    </button>
                                                @endif

                                                {{-- Always available: read-only details --}}
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center"
                                                    style="width:34px; height:34px; padding:0;"
                                                    wire:click="showDetails({{ $withdraw->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="showDetails({{ $withdraw->id }})"
                                                    title="View Withdraw & Banking Details"
                                                    aria-label="View details of withdraw #{{ $withdraw->id }}"
                                                >
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="12"
                                            class="text-center py-4"
                                        >
                                            No withdraw records found.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>


                            {{-- ================================================= --}}
                            {{-- TOTAL --}}
                            {{-- ================================================= --}}

                            <tfoot>

                                <tr class="fw-bold">

                                    <td colspan="7" class="text-end">
                                        TOTAL
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($totalAmount, 2) }}
                                    </td>

                                    <td></td>

                                    <td></td>

                                    <td class="text-end">
                                        {{ number_format($totalSendAmount, 2) }}
                                    </td>

                                    <td></td>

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
                            {{ $withdraws->firstItem() ?? 0 }}

                            to

                            {{ $withdraws->lastItem() ?? 0 }}

                            of

                            {{ $withdraws->total() }}

                            withdraws

                        </div>


                        <div>

                            {{ $withdraws->links() }}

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
                    <h5 class="modal-title">Withdraw Slip</h5>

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
                    <h5>Update Withdraw Status</h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    @if($selectedwithdraw)

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered">

                            <tr>
                                <th width="35%">Withdraw By</th>
                                <td>
                                    {{ $selectedwithdraw->withdrawer->id ?? '' }}
                                    /
                                    {{ $selectedwithdraw->withdrawer->name ?? '' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Withdraw At</th>
                                <td>
                                    {{ $selectedwithdraw->created_at->format('d M y, h:i A') }}
                                </td>
                            </tr>
                            {{-- Account Number --}}
                            <tr>
                                <th width="35%">Account Number</th>
                                <td class="fw-bold">
                                    {{ $selectedwithdraw->account?->account_no ?? '-' }}
                                </td>
                            </tr>

                            {{-- Account Name --}}
                            <tr>
                                <th>Account Name</th>
                                <td class="fw-bold">
                                    {{ $selectedwithdraw->account?->account_name ?? '-' }}
                                </td>
                            </tr>

                            {{-- Bank Operator Name --}}
                            <tr>
                                <th>Bank Operator</th>
                                <td class="fw-bold text-primary">
                                    {{ $selectedwithdraw->account?->operator?->name ?? '-' }}
                                </td>
                            </tr>

                            {{-- Conversion Rate --}}
                            <tr>
                                <th>Conversion Rate</th>
                                <td class="fw-bold">
                                    {{ number_format((float) ($selectedwithdraw->rate ?? 0), 2) }}
                                </td>
                            </tr>

                            {{-- Withdraw Amount in USD --}}
                            <tr>
                                <th>Amount ($)</th>

                                <td style="text-align:left">
                                    $ {{ number_format($selectedwithdraw->amount ?? 0, 2) }}
                                </td>
                            </tr>

                            {{-- Payout Amount in BDT --}}
                            <tr>
                                <th>Payout Amount (BDT)</th>

                                <td style="text-align:left" class="fw-bold text-success">
                                    ৳ {{ number_format(
                                        ($selectedwithdraw->amount ?? 0) *
                                        ($selectedwithdraw->rate ?? 0),
                                        2
                                    ) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Currency</th>
                                <td>
                                    {{ $selectedwithdraw->account->operator->currency->name ?? '' }}
                                </td>
                            </tr>

                        </table>
                    </div>

                    @endif

                    <div class="mb-3">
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
                    </div>

                    <div class="mb-3">

                        <label class="form-label">Current Slip</label><br>

                        @if($selectedwithdraw?->withdraw_doc)
                            <img src="{{ asset($selectedwithdraw->withdraw_doc) }}"
                                width="120"
                                class="img-thumbnail mb-2">
                        @endif

                    </div>

                    <div class="mb-3">

                        <label class="form-label">New Slip</label>

                        <input
                            type="file"
                            class="form-control"
                            wire:model="withdraw_doc">

                        @error('withdraw_doc')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Transaction ID</label>
                        <input
                            type="text"
                            class="form-control"
                            wire:model="trxid">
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
         Withdraw Details Modal (read-only)
         =========================================================== --}}
    <div
        class="modal fade"
        id="withdrawDetailsModal"
        tabindex="-1"
        aria-labelledby="withdrawDetailsModalLabel"
        aria-hidden="true"
        wire:ignore.self
    >
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="withdrawDetailsModalLabel">
                        <i class="bi bi-receipt-cutoff me-2 text-primary"></i>
                        Withdraw Details
                        @if($detailWithdraw)
                            <span class="text-muted">#{{ $detailWithdraw->id }}</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if($detailWithdraw)
                        @php
                            $detailClient = $detailWithdraw->withdrawer;
                            $detailAccount = $detailWithdraw->account;
                            $detailOperator = $detailAccount?->operator;
                            $detailCurrency = $detailOperator?->currency?->name ?? '—';
                            $detailStatus = $detailWithdraw->status?->name ?? 'Unknown';
                            $dateOrDash = fn ($date) => $date ? \Carbon\Carbon::parse($date)->format('d M Y, h:i A') : '—';
                            $moneyOrDash = fn ($amount) => $amount === null ? '—' : number_format((float) $amount, 2);
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div class="small text-muted">Transaction status</div>
                                <span class="badge {{ (int) $detailWithdraw->status_id === 1 ? 'text-bg-warning' : ((int) $detailWithdraw->status_id === 2 ? 'text-bg-success' : ((int) $detailWithdraw->status_id === 3 ? 'text-bg-danger' : 'text-bg-secondary')) }}">
                                    {{ $detailStatus }}
                                </span>
                            </div>
                            <div class="text-md-end">
                                <div class="small text-muted">Withdraw ID</div>
                                <div class="fw-bold">#{{ $detailWithdraw->id }}</div>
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
                                        <i class="bi bi-bank me-1"></i> Banking / Payout Account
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
                                        <i class="bi bi-cash-coin me-1"></i> Withdraw Transaction
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:26%">Withdraw Amount</th><td class="fw-semibold">{{ $moneyOrDash($detailWithdraw->amount) }} USD</td></tr>
                                                    <tr><th>Conversion Rate</th><td>{{ $moneyOrDash($detailWithdraw->rate) }}</td></tr>
                                                    <tr><th>Send Amount</th><td class="fw-semibold text-success">{{ $moneyOrDash($detailWithdraw->send_amount) }} {{ $detailCurrency !== '—' ? $detailCurrency : '' }}</td></tr>
                                                    <tr><th>Transaction ID</th><td class="text-break">{{ $detailWithdraw->trxid ?: '—' }}</td></tr>
                                                    <tr><th>Withdraw Created At</th><td>{{ $dateOrDash($detailWithdraw->created_at) }}</td></tr>
                                                    <tr><th>Sent At</th><td>{{ $dateOrDash($detailWithdraw->send_at) }}</td></tr>
                                                    <tr><th>Last Updated At</th><td>{{ $dateOrDash($detailWithdraw->updated_at) }}</td></tr>
                                                    <tr><th>Status</th><td>{{ $detailStatus }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="card mb-0">
                                    <div class="card-header fw-semibold">
                                        <i class="bi bi-image me-1"></i> Withdraw Slip
                                    </div>
                                    <div class="card-body text-center">
                                        @if($detailWithdraw->withdraw_doc)
                                            <a
                                                href="{{ asset($detailWithdraw->withdraw_doc) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                title="Open withdraw slip"
                                            >
                                                <img
                                                    src="{{ asset($detailWithdraw->withdraw_doc) }}"
                                                    class="img-fluid rounded border"
                                                    style="max-height:320px; object-fit:contain;"
                                                    alt="Withdraw slip for transaction #{{ $detailWithdraw->id }}"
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
                        <p class="text-muted mb-0">Loading withdraw details...</p>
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

            Livewire.on('open-withdraw-details-modal', () => {
                const modal = document.getElementById('withdrawDetailsModal');
                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });

        });
    </script>


</div>