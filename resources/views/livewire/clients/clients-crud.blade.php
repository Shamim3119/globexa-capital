@php
    use App\Helpers\Toast;
@endphp


<div>
    <br>
    <div class='row'>
        <div class='col-12 col-md-12 col-lg-12'>

            @include('livewire.clients.clients-form')

            <div @if($updateMode) style="display:none;" @endif
                id="boxView"
                class="card card-primary card-outline mb-4">

                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="card-title">
                            {{ ucfirst($activeTab) }} List
                        </div>

                        <div>
                            <strong>
                                Total: {{ $clients->total() }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Filters --}}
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
                                placeholder="Name / Phone / Email"
                            >
                        </div>

                        {{-- Client ID --}}
                        <div class="col-md-2">
                            <label class="form-label">
                                Client ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="searchId"
                                class="form-control"
                                placeholder="Client ID"
                            >
                        </div>

                        {{-- Parent ID --}}
                        <div class="col-md-2">
                            <label class="form-label">
                                Parent ID
                            </label>

                            <input
                                type="number"
                                wire:model.live="parentId"
                                class="form-control"
                                placeholder="Parent ID"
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

                        {{-- Investment Commission Filter (ALL = no package restriction) --}}
                        <div class="col-md-3">
                            <label for="investmentCommissionFilter" class="form-label">
                                Investment Commission
                            </label>

                            <select
                                id="investmentCommissionFilter"
                                class="form-select"
                                wire:model.live="investmentCommission"
                            >
                                <option value="">ALL</option>

                                @foreach($investmentCommissions as $commission)
                                    <option value="{{ $commission->id }}">
                                        {{ $commission->day }} day / {{ $commission->deposite_commission }} %
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Clear --}}
                        <div class="col-md-1 d-flex align-items-end ms-md-auto">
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


                    {{-- Summary --}}
                    <div class="row g-3 mb-3">

                        <div class="col-md-4">
                            <div class="card bg-light border">
                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Deposit
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalDeposit, 2) }}
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="card bg-light border">
                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Investment
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalInvestment, 2) }}
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="card bg-light border">
                                <div class="card-body py-3">

                                    <div class="text-muted small">
                                        Total Income
                                    </div>

                                    <div class="fs-4 fw-bold">
                                        {{ number_format($totalIncome, 2) }}
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Table --}}
                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead>
                                <tr>

                                    <th style="width:2%">
                                        SL
                                    </th>

                                    <th>
                                       Client
                                        Name
                                    </th>

                                    <th>
                                        Parent
                                    </th>

                                    <th style="text-align:center">
                                        Team
                                    </th>

                                    <th>
                                        Phone
                                    </th>

                                    <th>
                                        Created
                                    </th>

                                    <th>
                                        Update
                                    </th>

                                    

                                    <th style="text-align:right">
                                        Deposit
                                    </th>

                                    <th style="text-align:right">
                                        Investment
                                    </th>

                                    <th style="text-align:right">
                                        Income
                                    </th>
                                    <th class="text-center"  >
                                     ST
                                    </th>

                                    <th style="text-align:center; width:200px;">
                                        Action
                                    </th>

                                </tr>
                            </thead>


                            <tbody>

                                @forelse($clients as $client)

                                    <tr
                                        wire:key="client-row-{{ $client->id }}"
                                        class="{{ $client->inactive ? 'table-danger' : '' }}"
                                    >

                                        {{-- SL --}}
                                        <td>
                                            {{ $clients->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $client->id }}-{{ $client->name }}
                                
                                        </td>


                                        {{-- Parent --}}
                                        <td>

                                            @if($client->ref_id == 0)

                                                Root

                                            @else

                                                {{ $client->ref_id }}

                                                @if($client->parent)
                                                    -{{ $client->parent->name }}
                                                @endif

                                            @endif

                                        </td>


                                        {{-- Team --}}
                                        <td style="text-align:center">

                                            @if($client->ref_id == 0)

                                                -

                                            @else

                                                @if($client->site == 0)
                                                    A
                                                @else
                                                    B
                                                @endif

                                            @endif

                                        </td>


                                        {{-- Phone --}}
                                        <td>
                                            {{ $client->phone }}
                                        </td>


                                        {{-- Created --}}
                                        <td>
                                            {{ \Carbon\Carbon::parse($client->created_at)->format('j M y g:i A') }}
                                        </td>


                                        {{-- Updated --}}
                                        <td>
                                            {{ \Carbon\Carbon::parse($client->updated_at)->format('j M y g:i A') }}
                                        </td>

                                        {{-- Deposit --}}
                                        <td style="text-align:right">
                                            {{ number_format($client->deposit_balance, 2) }}
                                        </td>


                                        {{-- Investment --}}
                                        <td style="text-align:right">
                                            {{ number_format($client->investment_balance, 2) }}
                                        </td>


                                        {{-- Income --}}
                                        <td style="text-align:right">
                                            {{ number_format($client->income_balance, 2) }}
                                        </td>


                                        {{-- Status --}}
                                        <td class="text-center">
                                            @if($client->inactive == 0)
                                                <i class="bi bi-check-circle-fill text-success"
                                                title="Active"
                                                style="font-size:18px;"></i>
                                            @else
                                                <i class="bi bi-x-circle-fill text-danger"
                                                title="Inactive"
                                                style="font-size:18px;"></i>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="text-center align-middle" style="min-width: 160px;">

                                            <div class="d-flex flex-column align-items-center justify-content-center gap-2"
                                                style="min-height: 86px;">

                                                {{-- ================= FIRST ROW ================= --}}
                                                <div class="d-flex justify-content-center align-items-center gap-2">

                                                    {{-- Edit Button --}}
                                                    <button
                                                        type="button"
                                                        wire:click="edit({{ $client->id }})"
                                                        class="btn btn-primary btn-sm"
                                                        title="Edit"
                                                    >
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>

                                                    {{-- Change Password Button --}}
                                                    @can('manage-client-passwords')
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-outline-warning"
                                                            wire:click="showChangePassword({{ $client->id }})"
                                                            wire:loading.attr="disabled"
                                                            wire:target="showChangePassword({{ $client->id }})"
                                                            title="Change Client Password"
                                                        >
                                                            <i class="bi bi-key-fill"></i>
                                                        </button>
                                                    @endcan

                                                    {{-- Client Access Control --}}
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-outline-primary"
                                                        wire:click="showAccessControl({{ $client->id }})"
                                                        title="Client Access Control"
                                                    >
                                                        <i class="bi bi-shield-lock"></i>
                                                    </button>

                                                </div>


                                                {{-- ================= SECOND ROW ================= --}}
                                                <div class="d-flex justify-content-center align-items-center gap-2">

                                                    {{-- Client Income Control --}}
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-outline-success"
                                                        wire:click="showIncomeControl({{ $client->id }})"
                                                        wire:loading.attr="disabled"
                                                        wire:target="showIncomeControl({{ $client->id }})"
                                                        title="Client Income Control"
                                                        aria-label="Income Control for client {{ $client->id }}"
                                                    >
                                                        <i class="bi bi-cash-stack"></i>
                                                    </button>

                                                    {{-- Client Details --}}
                                                    <button
                                                        type="button"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ModalClient"
                                                        wire:click="showDetails({{ $client->id }})"
                                                        class="btn btn-success btn-sm"
                                                        title="Details"
                                                    >
                                                        <i class="bi bi-eye"></i>
                                                    </button>

                                                    {{-- Verification --}}
                                                    @if($client->verification_status == 1)

                                                        <button
                                                            type="button"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#ModalVerification"
                                                            wire:click="showVerification({{ $client->id }})"
                                                            class="btn btn-success btn-sm"
                                                            title="Verified"
                                                        >
                                                            <i class="bi bi-shield-check"></i>
                                                        </button>

                                                    @elseif($client->verification_status == 2)

                                                        <button
                                                            type="button"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#ModalVerification"
                                                            wire:click="showVerification({{ $client->id }})"
                                                            class="btn btn-warning btn-sm"
                                                            title="Pending Verification"
                                                        >
                                                            <i class="bi bi-shield-exclamation"></i>
                                                        </button>

                                                    @else

                                                        <button
                                                            type="button"
                                                            class="btn btn-danger btn-sm"
                                                            title="Not Verified"
                                                            disabled
                                                        >
                                                            <i class="bi bi-shield-x"></i>
                                                        </button>

                                                    @endif

                                                </div>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="13" class="text-center py-4">
                                            No clients found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>


                            {{-- Total --}}
                            <tfoot>

                                <tr class="fw-bold">

                                    <td colspan="6" class="text-end">
                                        TOTAL
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($totalDeposit, 0) }}
                                    </td>

                                    
                                    <td class="text-end">
                                        <br >
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($totalInvestment, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($totalIncome, 2) }}
                                    </td>

                                    <td></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>


                    {{-- Pagination --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <div class="text-muted">
                            Showing
                            {{ $clients->firstItem() ?? 0 }}
                            to
                            {{ $clients->lastItem() ?? 0 }}
                            of
                            {{ $clients->total() }}
                            clients
                        </div>

                        <div>
                            {{ $clients->links() }}
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

 {!! Toast::get_toast_message() !!}

    {{-- Client Details Modal --}}
    <div wire:ignore.self class="modal fade" id="ModalClient" tabindex="-1" aria-labelledby="ModalLiveLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="ModalLiveLabel">
                        <i class="bi bi-person-vcard me-2"></i> Client Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($selectedClient)
                        @php
                            $client = $selectedClient;
                            $slot = $selectedSalarySlot;
                            $dateFormat = fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('d M Y, h:i A') : '—';
                            $money = fn ($value) => number_format((float) ($value ?? 0), 2);
                        @endphp
                        <div class="row g-3 mb-3">
                            <div class="col-md-3 text-center">
                                @if($client->photo)
                                    <img src="{{ asset('storage/' . $client->photo) }}" class="img-fluid rounded border" alt="Client photo" style="max-height:180px; object-fit:contain;">
                                @else
                                    <div class="border rounded bg-light py-5"><i class="bi bi-person-circle text-secondary" style="font-size:5rem"></i></div>
                                @endif
                                <div class="fw-semibold mt-2">{{ $client->name }}</div>
                                <div class="text-muted small">Client #{{ $client->id }}</div>
                                <span class="badge {{ $client->inactive ? 'bg-danger' : 'bg-success' }} mt-1">{{ $client->inactive ? 'Inactive' : 'Active' }}</span>
                            </div>
                            <div class="col-md-9">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold">Account Information</div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                <tbody>
                                                    <tr><th style="width:28%">Email</th><td>{{ $client->email ?: '—' }}</td></tr>
                                                    <tr><th>Phone</th><td>{{ $client->phone ?: '—' }}</td></tr>
                                                    <tr><th>Address</th><td>{{ $client->address ?: '—' }}</td></tr>
                                                    <tr><th>Account Level</th><td>{{ $client->level ?? '—' }}</td></tr>
                                                    <tr><th>Verification</th><td>
                                                        @if((int) $client->verification_status === 1)
                                                            <span class="badge bg-success">Verified</span>
                                                        @elseif((int) $client->verification_status === 2)
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                        @else
                                                            <span class="badge bg-secondary">Not Verified</span>
                                                        @endif
                                                    </td></tr>
                                                    <tr><th>Registered At</th><td>{{ $dateFormat($client->created_at) }}</td></tr>
                                                    <tr><th>Account Updated</th><td>{{ $dateFormat($client->updated_at) }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-lg-6">
                                <div class="card h-100 border-primary">
                                    <div class="card-header fw-semibold"><i class="bi bi-award me-1"></i> Rank & Salary Slot</div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 align-middle">
                                                 
                                                <tr><th>Rank Name</th><td>{{ $slot?->name ?? 'Not assigned' }}</td></tr>
                                                <tr><th>Rank Code / Level</th><td>{{ $slot?->rank ?? '—' }}</td></tr>
                                                <tr><th>Rank Assigned At</th><td>{{ $dateFormat($client->rank_create_at) }}</td></tr>
                                                <tr><th>Rank Updated At</th><td>{{ $dateFormat($client->rank_update_at) }}</td></tr>
                                                <tr><th>Required Left Amount</th><td class="text-end">{{ $slot ? $money($slot->left_amount) : '—' }}</td></tr>
                                                <tr><th>Required Right Amount</th><td class="text-end">{{ $slot ? $money($slot->right_amount) : '—' }}</td></tr>
                                                <tr><th>Salary Slot Amount</th><td class="text-end">{{ $slot ? $money($slot->salary_amount) : '—' }}</td></tr>
                                                <tr><th>Minimum Sales</th><td class="text-end">{{ $slot ? $money($slot->minimum_sales) : '—' }}</td></tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header fw-semibold"><i class="bi bi-diagram-3 me-1"></i> Referral Network</div>
                                    <div class="card-body">
                                        <table class="table table-sm table-bordered align-middle">
                                            <tr><th style="width:40%">Referrer</th><td>
                                                @if($client->parent)
                                                    #{{ $client->parent->id }} — {{ $client->parent->name }}
                                                @else
                                                    Root / None
                                                @endif
                                            </td></tr>
                                            <tr><th>Referrer Side</th><td>{{ $client->site === null ? '—' : ((int) $client->site === 0 ? 'Team A (Left)' : 'Team B (Right)') }}</td></tr>
                                            <tr><th>Team A Members</th><td>{{ $leftCount }}</td></tr>
                                            <tr><th>Team B Members</th><td>{{ $rightCount }}</td></tr>
                                        </table>
                                        <label class="form-label small fw-semibold">Team A Referral Link</label>
                                        <div class="input-group input-group-sm mb-2">
                                            <input type="text" class="form-control" readonly value="{{ $client->left_side ? url('/?ref=' . $client->left_side) : '' }}">
                                            <button type="button" class="btn btn-outline-primary" onclick="copyText(@js($client->left_side ? url('/?ref=' . $client->left_side) : ''))" title="Copy Team A link"><i class="bi bi-copy"></i></button>
                                        </div>
                                        <label class="form-label small fw-semibold">Team B Referral Link</label>
                                        <div class="input-group input-group-sm">
                                            <input type="text" class="form-control" readonly value="{{ $client->right_side ? url('/?ref=' . $client->right_side) : '' }}">
                                            <button type="button" class="btn btn-outline-primary" onclick="copyText(@js($client->right_side ? url('/?ref=' . $client->right_side) : ''))" title="Copy Team B link"><i class="bi bi-copy"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header fw-semibold"><i class="bi bi-wallet2 me-1"></i> Financial Summary</div>
                            <div class="card-body">
                                <div class="row g-2 text-center">
                                    @foreach([
                                        'Main Balance' => $client->balance,
                                        'Deposit Balance' => $client->deposit_balance,
                                        'Investment Balance' => $client->investment_balance,
                                        'Income Balance' => $client->income_balance,
                                        'Left Balance' => $client->left_balance,
                                        'Right Balance' => $client->right_balance,
                                    ] as $label => $amount)
                                        <div class="col-6 col-md-4 col-lg-2">
                                            <div class="border rounded bg-light p-2 h-100">
                                                <div class="text-muted small">{{ $label }}</div>
                                                <div class="fw-bold text-break">{{ $money($amount) }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">Loading client details...</div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    {{-- Verification Modal --}}
    <div
        wire:ignore.self
        class="modal fade"
        id="ModalVerification"
        tabindex="-1"
        aria-labelledby="ModalVerificationLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="ModalVerificationLabel">
                        Client Verification
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>


                <div class="modal-body">

                    @if($verificationClient)

                        <div class="row g-4">

                            {{-- Document Image --}}
                            {{-- Document Image --}}
                            <div class="col-md-6">

                                <div class="card border">

                                    <div class="card-header">
                                        <strong>
                                            Verification Document
                                        </strong>
                                    </div>

                                    <div class="card-body text-center">

                                        @if(count($verificationDocImg) > 0)

                                            <div class="row g-2">

                                                @foreach($verificationDocImg as $docImg)

                                                    <div class="col-12">
                                                        <img
                                                            src="{{ asset('storage/' . $docImg) }}"
                                                            class="img-fluid rounded border"
                                                            style="
                                                                max-height:280px;
                                                                width:100%;
                                                                object-fit:contain;
                                                                cursor:pointer;
                                                            "
                                                            alt="Verification Document"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#ImagePreviewModal"
                                                            onclick="document.getElementById('previewImg').src = this.src"
                                                        >
                                                    </div>

                                                @endforeach

                                            </div>

                                        @else

                                            <div class="text-muted py-5">
                                                No verification document uploaded.
                                            </div>

                                        @endif

                                    </div>

                                </div>

                            </div>


                            {{-- Verification Information --}}
                            <div class="col-md-6">

                                <div class="card border">

                                    <div class="card-header">
                                        <strong>
                                            Client Information
                                        </strong>
                                    </div>

                                    <div class="card-body">

                                        <table class="table table-bordered">

                                            <tr>
                                                <th width="40%">
                                                    Client ID
                                                </th>
                                                <td>
                                                    {{ $verificationClient->id }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    First Name
                                                </th>
                                                <td>
                                                    {{ $verificationFirstName }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Last Name
                                                </th>
                                                <td>
                                                    {{ $verificationLastName }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Date of Birth
                                                </th>
                                                <td>
                                                    {{ $verificationDob }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Address
                                                </th>
                                                <td>
                                                    {{ $verificationAddress }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Post Code
                                                </th>
                                                <td>
                                                    {{ $verificationPostCode }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    City
                                                </th>
                                                <td>
                                                    {{ $verificationCity }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Document Type
                                                </th>
                                                <td>
                                                    {{ $verificationDocType }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Current Status
                                                </th>
                                                <td>

                                                    @if($verificationClient->verification_status == 1)

                                                        <span class="badge bg-success">
                                                            Success
                                                        </span>

                                                    @elseif($verificationClient->verification_status == 2)

                                                        <span class="badge bg-warning text-dark">
                                                            Pending
                                                        </span>

                                                    @else

                                                        <span class="badge bg-danger">
                                                            Cancel
                                                        </span>

                                                    @endif

                                                </td>
                                            </tr>

                                        </table>


                                        {{-- Status --}}
                                        <div class="mt-4">

                                            <label class="form-label fw-bold">
                                                Verification Status
                                            </label>

                                            @if($verificationClient->verification_status == 1)

                                                {{-- Already verified --}}
                                                <div>
                                                    <span class="badge bg-success fs-6">
                                                        <i class="bi bi-shield-check me-1"></i>
                                                        Success
                                                    </span>
                                                </div>

                                                <div class="text-muted small mt-2">
                                                    This client has already been verified and cannot be changed.
                                                </div>

                                            @else

                                                {{-- Pending --}}
                                                <select
                                                    wire:model="verificationStatus"
                                                    class="form-select"
                                                >
                                                    <option value="0">
                                                        Cancel
                                                    </option>

                                                    <option value="1">
                                                        Success
                                                    </option>
                                                </select>

                                                @error('verificationStatus')
                                                    <div class="text-danger mt-1">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                {{-- Description / Reason --}}
                                                <div class="mt-3">

                                                    <label class="form-label fw-bold">
                                                        Verification Description
                                                    </label>

                                                    <textarea
                                                        wire:model.defer="verification_description"
                                                        class="form-control"
                                                        rows="3"
                                                        placeholder="Add a note or reason for this status (optional)"
                                                    ></textarea>

                                                    @error('verificationDescription')
                                                        <div class="text-danger mt-1">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror

                                                </div>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @else

                        <div class="text-center py-5">
                            Loading verification information...
                        </div>

                    @endif

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Close
                    </button>

                    @if($verificationClient && $verificationClient->verification_status != 1)

                        <button
                            type="button"
                            wire:click="updateVerificationStatus"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-check-circle me-1"></i>
                            Update Status
                        </button>

                    @endif

                </div>

            </div>

        </div>
    </div>


    {{-- =====================================================
        CLIENT ACCESS CONTROL MODAL
    ===================================================== --}}

    <div
        wire:ignore.self
        class="modal fade"
        id="clientAccessModal"
        tabindex="-1"
        aria-labelledby="clientAccessModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                {{-- Header --}}

                <div class="modal-header">

                    <h5
                        class="modal-title"
                        id="clientAccessModalLabel"
                    >
                        <i class="bi bi-shield-lock me-2"></i>
                        Client Access Control
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                {{-- Body --}}

                <div class="modal-body">

                    <div class="mb-3">

                        <div class="fw-bold">
                            {{ $accessClientName }}
                        </div>

                        <div class="text-muted small">
                            Client ID: {{ $accessClientId }}
                        </div>

                    </div>

                    <div class="alert alert-light border small">
                        Enable or disable individual client operations.
                        Changes take effect after saving.
                    </div>

                    @php
                        $accessItems = [
                            [
                                'label' => 'Deposit',
                                'field' => 'can_deposit',
                            ],
                            [
                                'label' => 'Withdraw',
                                'field' => 'can_withdraw',
                            ],
                            [
                                'label' => 'Investment',
                                'field' => 'can_investment',
                            ],
                            [
                                'label' => 'P2P',
                                'field' => 'can_p2p',
                            ],
                            [
                                'label' => 'Transfer',
                                'field' => 'can_transfer',
                            ],
                            [
                                'label' => 'Account',
                                'field' => 'can_account',
                            ],
                        ];
                    @endphp

                    @foreach($accessItems as $item)

                        <div
                            class="d-flex justify-content-between align-items-center border-bottom py-3"
                            wire:key="access-{{ $item['field'] }}"
                        >

                            <label
                                class="fw-semibold mb-0"
                                for="access-{{ $item['field'] }}"
                            >
                                {{ $item['label'] }}
                            </label>

                            <div class="form-check form-switch">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="access-{{ $item['field'] }}"
                                    wire:model="{{ $item['field'] }}"
                                >

                            </div>

                        </div>

                    @endforeach

                    @error('accessClientId')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Footer --}}

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="button"
                        class="btn btn-primary"
                        wire:click="updateAccessControl"
                        wire:loading.attr="disabled"
                        wire:target="updateAccessControl"
                    >
                        <span
                            wire:loading.remove
                            wire:target="updateAccessControl"
                        >
                            <i class="bi bi-check-circle me-1"></i>
                            Save Access
                        </span>

                        <span
                            wire:loading
                            wire:target="updateAccessControl"
                        >
                            Saving...
                        </span>

                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
        CLIENT INCOME CONTROL MODAL
    ===================================================== --}}
    <div
        wire:ignore.self
        class="modal fade"
        id="clientIncomeControlModal"
        tabindex="-1"
        aria-labelledby="clientIncomeControlModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="clientIncomeControlModalLabel">
                        <i class="bi bi-cash-stack me-2 text-success"></i>
                        Client Income Control
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <div class="fw-bold">{{ $incomeClientName }}</div>
                        <div class="text-muted small">Client ID: {{ $incomeClientId }}</div>
                    </div>
                    <div class="alert alert-light border small">
                        Enable or disable the five income categories for this client.
                        Settings apply to future income credits only after the income
                        processing procedures/controllers enforce these permissions.
                        Existing credited income is not reversed.
                    </div>

                    @php
                        $incomeItems = [
                            ['label' => 'Reference Income', 'field' => 'can_reference_income'],
                            ['label' => 'Daily Income (Investment)', 'field' => 'can_daily_income'],
                            ['label' => 'Generation Income', 'field' => 'can_generation_income'],
                            ['label' => 'Monthly Salary', 'field' => 'can_monthly_salary'],
                            ['label' => 'IB Commission', 'field' => 'can_ib_commission'],
                        ];
                    @endphp

                    @foreach($incomeItems as $item)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-3"
                             wire:key="income-{{ $item['field'] }}">
                            <label class="fw-semibold mb-0" for="income-{{ $item['field'] }}">
                                {{ $item['label'] }}
                            </label>
                            <div class="form-check form-switch">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="income-{{ $item['field'] }}"
                                    wire:model="{{ $item['field'] }}"
                                >
                            </div>
                        </div>
                    @endforeach

                    @error('incomeClientId')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-success"
                            wire:click="updateIncomeControl"
                            wire:loading.attr="disabled"
                            wire:target="updateIncomeControl">
                        <span wire:loading.remove wire:target="updateIncomeControl">
                            <i class="bi bi-check-circle me-1"></i> Save Income Control
                        </span>
                        <span wire:loading wire:target="updateIncomeControl">
                            Saving...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================
        CLIENT CHANGE PASSWORD MODAL
    ===================================================== --}}

    <div
        wire:ignore.self
        class="modal fade"
        id="clientPasswordModal"
        tabindex="-1"
        aria-labelledby="clientPasswordModalLabel"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                {{-- =========================================
                    MODAL HEADER
                ========================================= --}}

                <div class="modal-header">

                    <h5
                        class="modal-title fw-bold"
                        id="clientPasswordModalLabel"
                    >

                        <i class="bi bi-key-fill me-2 text-warning"></i>

                        Change Client Password

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>


                {{-- =========================================
                    MODAL BODY
                ========================================= --}}

                <div class="modal-body">

                    {{-- Client Information --}}

                    <div class="card border mb-3">

                        <div class="card-body">

                            <div class="d-flex align-items-center">

                                <div class="me-3">

                                    <i
                                        class="bi bi-person-circle text-primary"
                                        style="font-size:36px;"
                                    ></i>

                                </div>

                                <div>

                                    <div class="fw-bold">

                                        {{ $passwordClientName }}

                                    </div>

                                    <div class="text-muted small">

                                        Client ID:
                                        {{ $passwordClientId }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Security Notice --}}

                    <div class="alert alert-warning small">

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Changing this password will revoke the client's
                        existing login tokens.

                        The client must sign in again using the new password.

                    </div>


                    {{-- =====================================
                        PASSWORD FORM
                    ===================================== --}}

                    <form
                        id="clientPasswordForm"
                        wire:submit.prevent="updateClientPassword"
                    >

                        {{-- New Password --}}

                        <div class="mb-3">

                            <label
                                for="clientNewPassword"
                                class="form-label fw-semibold"
                            >

                                New Password

                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="password"
                                id="clientNewPassword"
                                wire:model="newPassword"
                                class="form-control
                                    @error('newPassword') is-invalid @enderror"
                                placeholder="Enter new password"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="255"
                                required
                            >

                            @error('newPassword')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div class="form-text">

                                Password must contain at least 8 characters.

                            </div>

                        </div>


                        {{-- Confirm Password --}}

                        <div class="mb-3">

                            <label
                                for="clientConfirmPassword"
                                class="form-label fw-semibold"
                            >

                                Confirm New Password

                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="password"
                                id="clientConfirmPassword"
                                wire:model="newPasswordConfirmation"
                                class="form-control
                                    @error('newPasswordConfirmation') is-invalid @enderror"
                                placeholder="Confirm new password"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="255"
                                required
                            >

                            @error('newPasswordConfirmation')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                    </form>

                </div>


                {{-- =========================================
                    MODAL FOOTER
                ========================================= --}}

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >

                        <i class="bi bi-x-circle me-1"></i>

                        Cancel

                    </button>


                    <button
                        type="submit"
                        form="clientPasswordForm"
                        class="btn btn-warning"
                        wire:loading.attr="disabled"
                        wire:target="updateClientPassword"
                    >

                        <span
                            wire:loading.remove
                            wire:target="updateClientPassword"
                        >

                            <i class="bi bi-key-fill me-1"></i>

                            Change Password

                        </span>


                        <span
                            wire:loading
                            wire:target="updateClientPassword"
                        >

                            <span
                                class="spinner-border spinner-border-sm me-1"
                            ></span>

                            Updating...

                        </span>

                    </button>

                </div>

            </div>

        </div>

    </div>

<script>
    function copyText(text) {
        navigator.clipboard.writeText(text)
            .catch(error => console.error('Copy failed:', error));
    }

    document.addEventListener('livewire:init', () => {

        // Existing verification modal
        Livewire.on('close-verification-modal', () => {

            const element = document.getElementById('ModalVerification');

            if (element) {
                bootstrap.Modal.getInstance(element)?.hide();
            }
        });

        // Open Client Access Control modal
        Livewire.on('open-client-access-modal', () => {

            const element = document.getElementById('clientAccessModal');

            if (!element) {
                console.error('Client Access modal not found');
                return;
            }

            bootstrap.Modal.getOrCreateInstance(element).show();
        });

        // Close Client Access Control modal
        Livewire.on('close-client-access-modal', () => {

            const element = document.getElementById('clientAccessModal');

            if (element) {
                bootstrap.Modal.getInstance(element)?.hide();
            }
        });

    });

</script>


<script>
    /*
    |--------------------------------------------------------------------------
    | Copy Text
    |--------------------------------------------------------------------------
    */
    function copyText(text) {
        navigator.clipboard.writeText(text)
            .catch(error => console.error('Copy failed:', error));
    }

    /*
    |--------------------------------------------------------------------------
    | Livewire Modal Events
    |--------------------------------------------------------------------------
    */
    document.addEventListener('livewire:init', () => {

        /*
        |--------------------------------------------------------------------------
        | Verification Modal
        |--------------------------------------------------------------------------
        */

        Livewire.on('close-verification-modal', () => {

            const element = document.getElementById('ModalVerification');

            if (element) {
                bootstrap.Modal.getInstance(element)?.hide();
            }

        });


        /*
        |--------------------------------------------------------------------------
        | Client Access Control Modal
        |--------------------------------------------------------------------------
        */

        Livewire.on('open-client-access-modal', () => {

            const element = document.getElementById('clientAccessModal');

            if (!element) {
                console.error('Client Access Modal not found');
                return;
            }

            bootstrap.Modal.getOrCreateInstance(element).show();

        });


        Livewire.on('close-client-access-modal', () => {

            const element = document.getElementById('clientAccessModal');

            if (element) {
                bootstrap.Modal.getInstance(element)?.hide();
            }

        });


        /*
        |--------------------------------------------------------------------------
        | Client Income Control Modal
        |--------------------------------------------------------------------------
        */
        Livewire.on('open-client-income-modal', () => {
            const element = document.getElementById('clientIncomeControlModal');
            if (element) {
                bootstrap.Modal.getOrCreateInstance(element).show();
            }
        });

        Livewire.on('close-client-income-modal', () => {
            const element = document.getElementById('clientIncomeControlModal');
            if (element) {
                bootstrap.Modal.getInstance(element)?.hide();
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Client Change Password Modal
        |--------------------------------------------------------------------------
        */

        Livewire.on('open-client-password-modal', () => {

            console.log('Password Modal Open Event Received');

            const element = document.getElementById('clientPasswordModal');

            if (!element) {
                console.error('Client Password Modal not found');
                return;
            }

            bootstrap.Modal.getOrCreateInstance(element).show();

        });


        Livewire.on('close-client-password-modal', () => {

            const element = document.getElementById('clientPasswordModal');

            if (element) {
                bootstrap.Modal.getInstance(element)?.hide();
            }

        });

    });
</script>

</div>