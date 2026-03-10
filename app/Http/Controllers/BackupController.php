<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Exception;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class BackupController extends Controller
{
    public function index()
    {
        $backupFiles = $this->getBackupFiles();

        return view('admin.backup-restore', [
            'backupFiles' => $backupFiles,
            'diskSpace' => $this->getDiskSpaceInfo(),
            'databaseSize' => $this->getDatabaseSize(),
        ]);
    }

    // Create Database Backup - 100% SAFE
    public function createBackup(Request $request)
    {
        set_time_limit(0); // No time limit for backups

        try {
            $type = $request->get('type', 'database');

            // Ensure backups directory exists
            $backupPath = storage_path('app/backups');
            if (!File::exists($backupPath)) {
                File::makeDirectory($backupPath, 0755, true, true);
            }

            if ($type === 'full') {
                $result = $this->createFullBackup();
                $message = 'Full system backup created successfully!';
            } else {
                $result = $this->createDatabaseBackup();
                $message = 'Database backup created successfully!';
            }

            return redirect()->back()->with('success', $message);

        } catch (Exception $e) {
            \Log::error('Backup failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    // 100% SAFE DATABASE BACKUP USING pg_dump
    private function createDatabaseBackup()
    {
        $dbHost = config('database.connections.pgsql.host');
        $dbPort = config('database.connections.pgsql.port');
        $dbName = config('database.connections.pgsql.database');
        $dbUser = config('database.connections.pgsql.username');
        $dbPass = config('database.connections.pgsql.password');

        $filename = 'backup_database_' . date('Y-m-d_H-i-s') . '.sql';
        $filePath = storage_path('app/backups/' . $filename);

        // Verify pg_dump exists
        $pgDumpCheck = new Process(['which', 'pg_dump']);
        $pgDumpCheck->run();

        if (!$pgDumpCheck->isSuccessful()) {
            throw new Exception('pg_dump command not found. Install PostgreSQL client tools.');
        }

        // Set password in environment
        putenv("PGPASSWORD=" . $dbPass);

        // Build pg_dump command with proper flags
        $command = [
            'pg_dump',
            '--host=' . $dbHost,
            '--port=' . $dbPort,
            '--username=' . $dbUser,
            '--dbname=' . $dbName,
            '--format=plain',
            '--encoding=UTF8',
            '--verbose',
            '--no-password',
            '--file=' . $filePath,
            '--clean',           // Drop objects before creating
            '--if-exists',       // Use IF EXISTS when dropping
            '--create',          // Include CREATE DATABASE
            '--serializable-deferrable', // Consistent backup
        ];

        $process = new Process($command);
        $process->setTimeout(3600); // 1 hour timeout
        $process->run();

        // Clear password from environment
        putenv("PGPASSWORD=");

        if (!$process->isSuccessful()) {
            // Clean up failed backup file
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            throw new ProcessFailedException($process);
        }

        // Verify backup was created successfully
        if (!file_exists($filePath) || filesize($filePath) === 0) {
            throw new Exception('Backup file was not created or is empty.');
        }

        // Compress the backup to save space
        $this->compressBackup($filePath);

        return true;
    }

    // 100% SAFE FULL BACKUP
    private function createFullBackup()
    {
        // First create database backup
        $this->createDatabaseBackup();

        // Get the latest database backup file
        $backupFiles = $this->getBackupFiles();
        $latestDbBackup = null;

        foreach ($backupFiles as $file) {
            if (strpos($file['name'], 'backup_database_') === 0) {
                $latestDbBackup = $file['name'];
                break;
            }
        }

        if (!$latestDbBackup) {
            throw new Exception('Could not find database backup file');
        }

        // Create zip file
        $zipFilename = 'full_backup_' . date('Y-m-d_H-i-s') . '.zip';
        $zipPath = storage_path('app/backups/' . $zipFilename);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
            throw new Exception('Failed to create zip file');
        }

        try {
            // Add database backup
            $dbBackupPath = storage_path('app/backups/' . $latestDbBackup);
            $zip->addFile($dbBackupPath, 'database/' . $latestDbBackup);

            // Add compressed database backup if exists
            $compressedDbBackup = $latestDbBackup . '.gz';
            $compressedDbPath = storage_path('app/backups/' . $compressedDbBackup);
            if (file_exists($compressedDbPath)) {
                $zip->addFile($compressedDbPath, 'database/' . $compressedDbBackup);
            }

            // Add important directories safely
            $this->addDirectoryToZipSafely($zip, storage_path('app/public'), 'storage');

            if (file_exists(base_path('config'))) {
                $this->addDirectoryToZipSafely($zip, base_path('config'), 'config');
            }

            // Add .env file if it exists
            if (file_exists(base_path('.env'))) {
                $zip->addFile(base_path('.env'), '.env');
            }

            if (!$zip->close()) {
                throw new Exception('Failed to close zip file');
            }

            // Verify zip file
            if (!file_exists($zipPath) || filesize($zipPath) === 0) {
                throw new Exception('Zip file was not created or is empty');
            }

            // Clean up individual backup files after successful zip creation
            if (file_exists($dbBackupPath)) {
                unlink($dbBackupPath);
            }
            if (file_exists($compressedDbPath)) {
                unlink($compressedDbPath);
            }

        } catch (Exception $e) {
            // Clean up on error
            $zip->close();
            if (file_exists($zipPath)) {
                unlink($zipPath);
            }
            throw $e;
        }

        return true;
    }

    // SAFE DIRECTORY ADDITION TO ZIP
    private function addDirectoryToZipSafely($zip, $path, $zipPath)
    {
        if (!file_exists($path)) {
            return;
        }

        if (is_file($path)) {
            // Skip if file is too large (>100MB)
            if (filesize($path) > 100 * 1024 * 1024) {
                return;
            }
            $zip->addFile($path, $zipPath . '/' . basename($path));
        } else {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );

            foreach ($files as $file) {
                if ($file->isDir()) {
                    continue;
                }

                // Skip large files (>100MB)
                if ($file->getSize() > 100 * 1024 * 1024) {
                    continue;
                }

                // Skip binary and potentially dangerous files
                $extension = strtolower($file->getExtension());
                $skipExtensions = ['exe', 'dll', 'so', 'bin'];
                if (in_array($extension, $skipExtensions)) {
                    continue;
                }

                $filePath = $file->getRealPath();
                $relativePath = $zipPath . '/' . $files->getSubPathName();

                $zip->addFile($filePath, $relativePath);
            }
        }
    }

    // COMPRESS BACKUP FILE
    private function compressBackup($filePath)
    {
        $compressedPath = $filePath . '.gz';

        // Read the file and compress it
        $data = file_get_contents($filePath);
        $compressed = gzencode($data, 9); // Maximum compression

        if (file_put_contents($compressedPath, $compressed) === false) {
            throw new Exception('Failed to compress backup file');
        }

        // Verify compressed file
        if (!file_exists($compressedPath) || filesize($compressedPath) === 0) {
            throw new Exception('Compressed file was not created or is empty');
        }

        // Remove original uncompressed file
        unlink($filePath);

        return true;
    }

    // 100% SAFE RESTORE USING psql
    public function restoreBackup(Request $request)
    {
        $request->validate([
            'backup_file' => 'required'
        ]);

        set_time_limit(0); // No time limit for restore

        try {
            $filename = $request->backup_file;
            $filePath = storage_path('app/backups/' . $filename);

            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'Backup file not found.');
            }

            // Verify it's a valid backup file
            if (!$this->isValidBackupFile($filePath)) {
                return redirect()->back()->with('error', 'Invalid backup file format.');
            }

            // Create restore process
            $this->restoreDatabase($filePath);

            return redirect()->back()->with('success', 'Database restored successfully!');

        } catch (Exception $e) {
            \Log::error('Restore failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    // 100% SAFE DATABASE RESTORE
    private function restoreDatabase($backupPath)
    {
        $dbHost = config('database.connections.pgsql.host');
        $dbPort = config('database.connections.pgsql.port');
        $dbName = config('database.connections.pgsql.database');
        $dbUser = config('database.connections.pgsql.username');
        $dbPass = config('database.connections.pgsql.password');

        // Verify psql exists
        $psqlCheck = new Process(['which', 'psql']);
        $psqlCheck->run();

        if (!$psqlCheck->isSuccessful()) {
            throw new Exception('psql command not found. Install PostgreSQL client tools.');
        }

        // Set password in environment
        putenv("PGPASSWORD=" . $dbPass);

        // Handle compressed backups
        if (pathinfo($backupPath, PATHINFO_EXTENSION) === 'gz') {
            $decompressedPath = tempnam(sys_get_temp_dir(), 'decompressed_backup_');
            $data = gzdecode(file_get_contents($backupPath));
            file_put_contents($decompressedPath, $data);
            $backupPath = $decompressedPath;
        }

        // Build psql command
        $command = [
            'psql',
            '--host=' . $dbHost,
            '--port=' . $dbPort,
            '--username=' . $dbUser,
            '--dbname=' . $dbName,
            '--file=' . $backupPath,
            '--echo-errors',
            '--single-transaction', // All or nothing restore
            '--no-password',
        ];

        $process = new Process($command);
        $process->setTimeout(7200); // 2 hour timeout for restore
        $process->run();

        // Clear password from environment
        putenv("PGPASSWORD=");

        // Clean up temporary file
        if (isset($decompressedPath) && file_exists($decompressedPath)) {
            unlink($decompressedPath);
        }

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return true;
    }

    // VALIDATE BACKUP FILE
    private function isValidBackupFile($filePath)
    {
        // Check file exists and has content
        if (!file_exists($filePath) || filesize($filePath) === 0) {
            return false;
        }

        // For SQL files, check if it starts with PostgreSQL header
        if (pathinfo($filePath, PATHINFO_EXTENSION) === 'sql') {
            $header = file_get_contents($filePath, false, null, 0, 100);
            return strpos($header, 'PostgreSQL database dump') !== false;
        }

        // For compressed files, check if it's valid gzip
        if (pathinfo($filePath, PATHINFO_EXTENSION) === 'gz') {
            return $this->isValidGzipFile($filePath);
        }

        // For zip files, check if it's valid zip
        if (pathinfo($filePath, PATHINFO_EXTENSION) === 'zip') {
            return $this->isValidZipFile($filePath);
        }

        return false;
    }

    private function isValidGzipFile($filePath)
    {
        try {
            $content = gzdecode(file_get_contents($filePath));
            return $content !== false && strpos($content, 'PostgreSQL database dump') !== false;
        } catch (Exception $e) {
            return false;
        }
    }

    private function isValidZipFile($filePath)
    {
        $zip = new ZipArchive;
        if ($zip->open($filePath) === TRUE) {
            $zip->close();
            return true;
        }
        return false;
    }

    // Download Backup
    public function downloadBackup($filename)
    {
        $filePath = storage_path('app/backups/' . $filename);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Backup file not found.');
        }

        if (!$this->isValidBackupFile($filePath)) {
            return redirect()->back()->with('error', 'Invalid backup file.');
        }

        return response()->download($filePath);
    }

    // Delete Backup
    public function deleteBackup($filename)
    {
        try {
            $filePath = 'backups/' . $filename;

            if (!Storage::disk('local')->exists($filePath)) {
                return redirect()->back()->with('error', 'Backup file not found.');
            }

            Storage::disk('local')->delete($filePath);
            return redirect()->back()->with('success', 'Backup deleted successfully!');

        } catch (Exception $e) {
            \Log::error('Delete backup failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete backup: ' . $e->getMessage());
        }
    }

    // Get list of backup files
    private function getBackupFiles()
    {
        $files = [];

        if (Storage::disk('local')->exists('backups')) {
            $fileList = Storage::disk('local')->files('backups');

            foreach ($fileList as $file) {
                // Skip temporary files
                if (substr(basename($file), 0, 1) === '.') {
                    continue;
                }

                $files[] = [
                    'name' => basename($file),
                    'size' => $this->formatBytes(Storage::disk('local')->size($file)),
                    'modified' => Storage::disk('local')->lastModified($file),
                    'type' => pathinfo($file, PATHINFO_EXTENSION)
                ];
            }

            // Sort by modification time (newest first)
            usort($files, function($a, $b) {
                return $b['modified'] - $a['modified'];
            });
        }

        return $files;
    }

    // Get disk space information
    private function getDiskSpaceInfo()
    {
        $total = disk_total_space(storage_path());
        $free = disk_free_space(storage_path());
        $used = $total - $free;

        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'percent_used' => round(($used / $total) * 100, 2)
        ];
    }

    // Get database size for PostgreSQL
    private function getDatabaseSize()
    {
        try {
            $databaseName = config('database.connections.pgsql.database');
            $result = DB::select("SELECT pg_database_size(?) as size", [$databaseName]);

            if (empty($result)) {
                return 'Unknown';
            }

            return $this->formatBytes($result[0]->size);
        } catch (Exception $e) {
            return 'Error calculating size';
        }
    }

    // Format bytes to human readable
    private function formatBytes($bytes, $precision = 2)
    {
        if (!is_numeric($bytes) || $bytes < 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
