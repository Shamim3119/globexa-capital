<div>
    @can('manage-client-passwords')
        @teleport('body')
        <div
            wire:ignore.self
            class="modal fade"
            id="databaseBackupConfirmModal"
            tabindex="-1"
            aria-labelledby="databaseBackupConfirmModalLabel"
            aria-hidden="true"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="databaseBackupConfirmModalLabel">
                            <i class="bi bi-database-down me-2"></i>
                            Database Backup
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                            wire:loading.attr="disabled"
                            wire:target="createBackup"
                        ></button>
                    </div>

                    <div class="modal-body">
                        <p class="mb-2">
                            Are you sure you want to create a new backup of the current MySQL database?
                        </p>
                        <div class="alert alert-warning small">
                            The SQL backup contains private client and financial data.
                            Store it securely. Large backups may require a queued process.
                        </div>

                        @if ($successMessage)
                            <div class="alert alert-success mb-0" role="status">
                                <div>{{ $successMessage }}</div>
                                <div class="small text-break mt-1">{{ $lastFilename }}</div>
                                @if ($downloadUrl)
                                    <a
                                        href="{{ $downloadUrl }}"
                                        class="btn btn-success btn-sm mt-2"
                                    >
                                        <i class="bi bi-download me-1"></i>
                                        Download SQL (link valid 15 minutes)
                                    </a>
                                @endif
                            </div>
                        @endif

                        @if ($errorMessage)
                            <div class="alert alert-danger mb-0" role="alert">
                                {{ $errorMessage }}
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="createBackup"
                        >
                            Close
                        </button>

                        <button
                            type="button"
                            class="btn btn-primary"
                            wire:click="createBackup"
                            wire:loading.attr="disabled"
                            wire:target="createBackup"
                        >
                            <span wire:loading.remove wire:target="createBackup">
                                <i class="bi bi-check-circle me-1"></i>
                                Confirm &amp; Backup
                            </span>
                            <span wire:loading wire:target="createBackup">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Creating Backup...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endteleport
    @endcan

    @script
    <script>
        // Clear stale success/error feedback only after the modal is closed.
        const modal = document.getElementById('databaseBackupConfirmModal');
        if (modal) {
            modal.addEventListener('hidden.bs.modal', () => {
                $wire.resetBackupFeedback();
            });
        }
    </script>
    @endscript
</div>
