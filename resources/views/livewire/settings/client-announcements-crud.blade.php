<div>

    <br>

    {{-- Success Message --}}

    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif


    {{-- Active Announcement Preview --}}

    <div class="card card-success card-outline mb-4">

        <div class="card-header">

            <h5 class="card-title mb-0">
                <i class="bi bi-megaphone me-2"></i>
                Active Announcement Preview
            </h5>

        </div>

        <div class="card-body">

            @if($activeMessage)

                <div class="announcement-preview">

                    <div class="announcement-label">
                        <i class="bi bi-megaphone-fill"></i>
                        Announcement
                    </div>

                    <div class="announcement-scroll-area">

                        <div class="announcement-scroll-text">
                            {{ $activeMessage->message }}
                        </div>

                    </div>

                </div>

                <div class="mt-3">

                    <span class="badge bg-success">
                        Active
                    </span>

                    <span class="text-muted ms-2">
                        Announcement ID:
                        {{ $activeMessage->id }}
                    </span>

                </div>

            @else

                <div class="alert alert-warning mb-0">

                    <i class="bi bi-exclamation-triangle me-2"></i>

                    No active announcement available.

                </div>

            @endif

        </div>

    </div>


    {{-- Add / Edit Form --}}

    <div class="card card-primary card-outline mb-4">

        <div class="card-header">

            <h5 class="card-title mb-0">

                <i class="bi bi-pencil-square me-2"></i>

                {{ $updateMode ? 'Edit Announcement' : 'Add Announcement' }}

            </h5>

        </div>

        <div class="card-body">

            <form wire:submit.prevent="store">

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Announcement Message
                    </label>

                    <textarea
                        wire:model="message"
                        rows="4"
                        maxlength="5000"
                        class="form-control @error('message') is-invalid @enderror"
                        placeholder="Write announcement message here..."
                    ></textarea>

                    @error('message')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        This message will scroll in the client panel
                        when the announcement is active.
                    </div>

                </div>


                {{-- Active Switch --}}

                <div class="form-check form-switch mb-4">

                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="announcementActive"
                        wire:model="is_active"
                    >

                    <label
                        class="form-check-label fw-semibold"
                        for="announcementActive"
                    >
                        Activate this announcement
                    </label>

                </div>


                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary"
                        wire:loading.attr="disabled"
                        wire:target="store"
                    >

                        <span
                            wire:loading.remove
                            wire:target="store"
                        >
                            <i class="bi bi-save me-1"></i>

                            {{ $updateMode ? 'Update Announcement' : 'Save Announcement' }}
                        </span>

                        <span
                            wire:loading
                            wire:target="store"
                        >
                            Saving...
                        </span>

                    </button>


                    @if($updateMode)

                        <button
                            type="button"
                            class="btn btn-secondary"
                            wire:click="cancel"
                        >
                            Cancel
                        </button>

                    @endif

                </div>

            </form>

        </div>

    </div>


    {{-- Announcement List --}}

    <div class="card card-secondary card-outline">

        <div class="card-header">

            <h5 class="card-title mb-0">

                <i class="bi bi-list-ul me-2"></i>

                Announcement List

            </h5>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>

                            <th style="width:70px">
                                ID
                            </th>

                            <th>
                                Message
                            </th>

                            <th style="width:110px">
                                Status
                            </th>

                            <th style="width:160px">
                                Created
                            </th>

                            <th style="width:240px">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($announcements as $announcement)

                            <tr wire:key="announcement-{{ $announcement->id }}">

                                <td>
                                    {{ $announcement->id }}
                                </td>


                                <td style="max-width:450px; white-space:normal; overflow-wrap:anywhere;">

                                    {{ $announcement->message }}

                                </td>


                                <td>

                                    @if($announcement->is_active)

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    {{ $announcement->created_at
                                        ? \Carbon\Carbon::parse($announcement->created_at)->format('d M Y')
                                        : '-' }}

                                </td>


                                <td>

                                    <div class="d-flex flex-wrap gap-1">

                                        {{-- Edit --}}

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary"
                                            wire:click="edit({{ $announcement->id }})"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </button>


                                        {{-- Activate / Deactivate --}}

                                        @if($announcement->is_active)

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning"
                                                wire:click="deactivate({{ $announcement->id }})"
                                                wire:confirm="Deactivate this announcement?"
                                                title="Deactivate"
                                            >
                                                <i class="bi bi-pause-circle"></i>
                                            </button>

                                        @else

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success"
                                                wire:click="activate({{ $announcement->id }})"
                                                title="Activate"
                                            >
                                                <i class="bi bi-play-circle"></i>
                                            </button>

                                        @endif


                                        {{-- Delete --}}

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger"
                                            wire:click="delete({{ $announcement->id }})"
                                            wire:confirm="Are you sure you want to delete this announcement?"
                                            title="Delete"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-4 text-muted">

                                    No announcements found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}

            <div class="mt-3">

                {{ $announcements->links() }}

            </div>

        </div>

    </div>


    {{-- Scrolling Preview CSS --}}

    <style>

        .announcement-preview {
            display: flex;
            align-items: center;
            overflow: hidden;
            border-radius: 6px;
            background: #123b68;
            color: #ffffff;
            min-height: 48px;
        }

        .announcement-label {
            background: #ffc107;
            color: #212529;
            font-weight: 700;
            padding: 12px 16px;
            white-space: nowrap;
            z-index: 2;
        }

        .announcement-scroll-area {
            flex: 1;
            min-width: 0;
            overflow: hidden;
        }

        .announcement-scroll-text {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: announcement-scroll 20s linear infinite;
        }

        .announcement-preview:hover .announcement-scroll-text {
            animation-play-state: paused;
        }

        @keyframes announcement-scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-100%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .announcement-scroll-text {
                animation: none;
                padding-left: 12px;
                white-space: normal;
            }
        }

    </style>

</div>