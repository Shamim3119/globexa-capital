<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadDatabaseBackupController extends Controller
{
    // Downloading stays an HTTP action, while the backup UI/creation stays Livewire.
    public function __invoke(string $filename): BinaryFileResponse
    {
        Gate::authorize('manage-client-passwords');

        abort_unless(
            preg_match('/\Aglobexa_\d{8}_\d{6}_[a-f0-9]{8}\.sql\z/', $filename),
            404
        );

        $path = storage_path('app/private/database-backups/' . $filename);
        abort_unless(is_file($path), 404);

        Log::info('Database backup downloaded', [
            'admin_id' => auth()->id(),
            'file' => $filename,
        ]);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/sql',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
