<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\{Storage, DB, Log};
use Carbon\Carbon;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--type=full} {--compress=true}';
    protected $description = 'Create database backup';

    public function handle()
    {
        $this->info('Starting database backup...');

        try {
            $backupPath = $this->createBackup();
            $this->compressBackup($backupPath);
            $this->uploadToStorage($backupPath);
            $this->cleanupOldBackups();

            $this->info('Database backup completed successfully!');
            Log::info('Database backup completed', ['path' => $backupPath]);

        } catch (\Exception $e) {
            $this->error('Backup failed: ' . $e->getMessage());
            Log::error('Database backup failed', ['error' => $e->getMessage()]);
            return 1;
        }

        return 0;
    }

    private function createBackup(): string
    {
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "backup_{$timestamp}.sql";
        $backupPath = storage_path("backups/{$filename}");

        // Ensure backup directory exists
        if (!file_exists(dirname($backupPath))) {
            mkdir(dirname($backupPath), 0755, true);
        }

        $config = config('database.connections.mysql');
        
        $command = sprintf(
            'mysqldump -h %s -P %s -u %s -p%s %s > %s',
            $config['host'],
            $config['port'],
            $config['username'],
            $config['password'],
            $config['database'],
            $backupPath
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception('mysqldump command failed');
        }

        $this->info("Backup created: {$filename}");
        return $backupPath;
    }

    private function compressBackup(string $backupPath): void
    {
        if ($this->option('compress') === 'false') {
            return;
        }

        $compressedPath = $backupPath . '.gz';
        $command = "gzip {$backupPath}";
        
        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception('Compression failed');
        }

        $this->info('Backup compressed successfully');
    }

    private function uploadToStorage(string $backupPath): void
    {
        $filename = basename($backupPath);
        $compressedPath = $backupPath . '.gz';

        if (file_exists($compressedPath)) {
            $storagePath = "backups/{$filename}.gz";
            Storage::disk('s3')->put($storagePath, file_get_contents($compressedPath));
            $this->info("Backup uploaded to S3: {$storagePath}");
        } else {
            $storagePath = "backups/{$filename}";
            Storage::disk('s3')->put($storagePath, file_get_contents($backupPath));
            $this->info("Backup uploaded to S3: {$storagePath}");
        }
    }

    private function cleanupOldBackups(): void
    {
        $backupDir = storage_path('backups');
        $files = glob($backupDir . '/*');
        $maxAge = 30; // Keep backups for 30 days

        foreach ($files as $file) {
            if (is_file($file)) {
                $fileAge = (time() - filemtime($file)) / (24 * 60 * 60);
                
                if ($fileAge > $maxAge) {
                    unlink($file);
                    $this->info("Deleted old backup: " . basename($file));
                }
            }
        }
    }
}
