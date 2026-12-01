<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;

class DatabaseBackupService
{
    private function escapeOptionValue(string $value): string
    {
        return str_replace(
            ['\\', '"', "\n", "\r"],
            ['\\\\', '\\"', '\\n', '\\r'],
            $value
        );
    }

    public function create(): string
    {
        $connection = config('database.default');
        $db = config("database.connections.{$connection}", []);

        if (($db['driver'] ?? null) !== 'mysql') {
            throw new RuntimeException('The configured default database is not MySQL.');
        }

        $database = (string) ($db['database'] ?? '');
        $username = (string) ($db['username'] ?? '');

        if ($database === '' || $username === '' || preg_match('/[\r\n\x00]/', $database)) {
            throw new RuntimeException('MySQL connection configuration is incomplete.');
        }

        $directory = storage_path('app/private/database-backups');
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create private backup directory.');
        }

        $filename = 'globexa_' . now()->format('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.sql';
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        $credentialsFile = null;

        try {
            // The temporary MySQL option file keeps the password out of argv and logs.
            $credentialsFile = tempnam($directory, '.mysql_');
            if ($credentialsFile === false || !chmod($credentialsFile, 0600)) {
                throw new RuntimeException('Cannot create secure temporary credential file.');
            }

            $lines = ['[client]'];
            foreach ([
                'host' => 'host',
                'port' => 'port',
                'username' => 'user',
                'password' => 'password',
                'unix_socket' => 'socket',
            ] as $configName => $optionName) {
                $value = $db[$configName] ?? null;
                if ($value !== null && $value !== '') {
                    $lines[] = $optionName . '="' . $this->escapeOptionValue((string) $value) . '"';
                }
            }

            if (file_put_contents($credentialsFile, implode("\n", $lines) . "\n", LOCK_EX) === false) {
                throw new RuntimeException('Cannot write temporary MySQL credential file.');
            }

            $binary = (string) config('database_backup.mysqldump_binary', 'mysqldump');
            $timeout = max(30, (int) config('database_backup.timeout', 300));

            // Use an argv array: Process does NOT invoke a shell.
            // --defaults-extra-file must be the first mysqldump option.
            $command = [
                $binary,
                '--defaults-extra-file=' . $credentialsFile,
                '--single-transaction',
                '--quick',
                '--routines',
                '--triggers',
                '--events',
                '--hex-blob',
                '--no-tablespaces',
                '--result-file=' . $path,
                '--',
                $database,
            ];

            $process = new Process($command);
            $process->setTimeout($timeout);
            $process->run();

            if (!$process->isSuccessful()) {
                Log::error('mysqldump exited unsuccessfully', [
                    'admin_id' => auth()->id(),
                    'exit_code' => $process->getExitCode(),
                    'stderr' => substr($process->getErrorOutput(), 0, 2000),
                ]);
                throw new RuntimeException('mysqldump exited with an error.');
            }

            if (!is_file($path) || filesize($path) === 0) {
                throw new RuntimeException('mysqldump produced an empty backup file.');
            }
            @chmod($path, 0600);

            Log::info('Database backup created', [
                'admin_id' => auth()->id(),
                'file' => $filename,
                'bytes' => filesize($path),
            ]);

            return $filename;
        } catch (Throwable $exception) {
            if (is_file($path)) {
                @unlink($path); // Never leave behind a failed/partial backup.
            }
            throw $exception;
        } finally {
            if ($credentialsFile !== null && is_file($credentialsFile)) {
                @unlink($credentialsFile);
            }
        }
    }
}
