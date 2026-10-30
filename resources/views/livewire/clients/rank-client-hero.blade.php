<div>

    <br>

    <div class="row">

        <div class="col-12 col-md-12 col-lg-12">

            {{-- =====================================================
                 RANK CLIENT HERO LIST
            ===================================================== --}}

            <div class="card card-primary card-outline mb-4">

                {{-- Card Header --}}
                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center">

                        <div class="card-title">

                            <i class="bi bi-trophy me-2"></i>

                            Rank Client Hero List

                        </div>

                        <div>

                            <strong>
                                Total: {{ number_format($total) }}
                            </strong>

                        </div>

                    </div>

                </div>


                {{-- Card Body --}}
                <div class="card-body">

                    {{-- =====================================================
                         SEARCH / FILTER
                    ===================================================== --}}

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
                                placeholder="Name / Phone / Email / Rank"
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


                        {{-- Rank Filter --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Rank
                            </label>

                            <select
                                wire:model.live="rankFilter"
                                class="form-select"
                            >

                                <option value="">
                                    All Ranks
                                </option>

                                @foreach($slots as $slot)

                                    <option value="{{ $slot->id }}">
                                        {{ $slot->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- Rank Created From --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Rank From
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdFrom"
                                class="form-control"
                            >

                        </div>


                        {{-- Rank Created To --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Rank To
                            </label>

                            <input
                                type="date"
                                wire:model.live="createdTo"
                                class="form-control"
                            >

                        </div>


                        {{-- Clear Filters --}}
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


                    {{-- =====================================================
                         RANKED CLIENT TABLE
                    ===================================================== --}}

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead>

                                <tr>

                                    <th style="width:50px;">
                                        SL
                                    </th>

                                    <th>
                                        Client
                                    </th>

                                    <th>
                                        Phone
                                    </th>

                                    <th>
                                        Email
                                    </th>

                                    <th>
                                        Rank
                                    </th>

                                    <th class="text-end">
                                        Salary Amount
                                    </th>

                                    <th>
                                        Rank Created
                                    </th>

                                    <th>
                                        Rank Updated
                                    </th>

                                    <th class="text-center">
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($clients as $client)

                                    <tr
                                        wire:key="rank-client-{{ $client->id }}"
                                        class="{{ $client->inactive ? 'table-danger' : '' }}"
                                    >

                                        {{-- Serial Number --}}
                                        <td>

                                            {{ $clients->firstItem() + $loop->index }}

                                        </td>


                                        {{-- Client --}}
                                        <td>

                                            <strong>
                                                {{ $client->id }}
                                            </strong>

                                            -

                                            {{ $client->name }}

                                        </td>


                                        {{-- Phone --}}
                                        <td>

                                            {{ $client->phone }}

                                        </td>


                                        {{-- Email --}}
                                        <td>

                                            {{ $client->email }}

                                        </td>


                                        {{-- Rank --}}
                                        <td>

                                            <span class="badge bg-primary">

                                                {{ $client->slot_name ?? 'Unknown Rank' }}

                                            </span>

                                            <div class="text-muted small">

                                                Rank:
                                                {{ $client->slot_rank ?? '-' }}

                                            </div>

                                        </td>


                                        {{-- Salary Amount --}}
                                        <td class="text-end">

                                            {{ number_format(
                                                (float) ($client->slot_salary_amount ?? 0),
                                                2
                                            ) }}

                                        </td>


                                        {{-- Rank Created --}}
                                        <td>

                                            @if($client->rank_create_at)

                                                {{ \Carbon\Carbon::parse(
                                                    $client->rank_create_at
                                                )->format('d M Y, h:i A') }}

                                            @else

                                                -

                                            @endif

                                        </td>


                                        {{-- Rank Updated --}}
                                        <td>

                                            @if($client->rank_update_at)

                                                {{ \Carbon\Carbon::parse(
                                                    $client->rank_update_at
                                                )->format('d M Y, h:i A') }}

                                            @else

                                                -

                                            @endif

                                        </td>


                                        {{-- Status --}}
                                        <td class="text-center">

                                            @if(!$client->inactive)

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

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="9"
                                            class="text-center py-4 text-muted"
                                        >

                                            <i class="bi bi-search me-1"></i>

                                            No ranked clients found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- =====================================================
                         PAGINATION
                    ===================================================== --}}

                    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

                        <div class="text-muted">

                            Showing

                            {{ $clients->firstItem() ?? 0 }}

                            to

                            {{ $clients->lastItem() ?? 0 }}

                            of

                            {{ $clients->total() }}

                            ranked clients

                        </div>

                        <div>

                            {{ $clients->links() }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>