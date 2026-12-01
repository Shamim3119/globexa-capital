<?php

namespace App\Livewire\Admin;

use App\Services\DatabaseBackupService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Livewire\Component;
use Throwable;

class DatabaseBackup extends Component
{
    public ?string $successMessage = null;
    public ?string $errorMessage = null;
    public ?string $downloadUrl = null;
    public ?string $lastFilename = null;

    public function createBackup(DatabaseBackupService $service): void
    {
        // This authorization MUST run on the server (a hidden sidebar is not sufficient).
        Gate::authorize('manage-client-passwords');

        $this->reset('successMessage', 'errorMessage', 'downloadUrl', 'lastFilename');

        try {
            $filename = $service->create();

            $this->lastFilename = $filename;
            $this->downloadUrl = URL::temporarySignedRoute(
                'admin.database-backups.download',
                now()->addMinutes(15),
                ['filename' => $filename]
            );
            $this->successMessage = 'Database backup created successfully.';
        } catch (Throwable $exception) {
            Log::error('Database backup Livewire request failed', [
                'admin_id' => auth()->id(),
                'message' => $exception->getMessage(),
            ]);
            $this->errorMessage = 'Backup failed. Check Laravel logs, MySQL client installation, database privileges and private storage permissions.';
        }
    }

    public function resetBackupFeedback(): void
    {
        Gate::authorize('manage-client-passwords');
        $this->reset('successMessage', 'errorMessage', 'downloadUrl', 'lastFilename');
    }

    public function render()
    {
        // Layouts also render this component for non-privileged users.
        // Keep the modal hidden with @can; authorize actual actions on the server.
        return view('livewire.admin.database-backup');
    }
}
