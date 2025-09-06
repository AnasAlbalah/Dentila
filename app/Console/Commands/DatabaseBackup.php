<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DatabaseBackUp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup {--keep=7 : Number of backups to keep}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a database backup and keep only the last N backups';

    public function handle()
    {
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');
        $host     = env('DB_HOST', '127.0.0.1');

        $backupPath = storage_path('app/backup');

        // إنشاء مجلد backup إذا ما كان موجود
        if (!File::exists($backupPath)) {
            File::makeDirectory($backupPath, 0755, true);
        }

        // إنشاء اسم ملف فريد
        $filename = sprintf(
            "backup_%s.sql",
            Carbon::now()->format('Y-m-d_H-i-s')
        );

        $filePath = $backupPath . '/' . $filename;

        // الأمر
        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($host),
            escapeshellarg($database),
            escapeshellarg($filePath)
        );

        exec($command, $output, $resultCode);

        if ($resultCode !== 0) {
            $this->error("❌ Database backup failed!");
            return Command::FAILURE;
        }

        $this->info("✅ Database backup created successfully: $filePath");

        // تنظيف النسخ القديمة
        $this->cleanOldBackups($backupPath, (int)$this->option('keep'));

        return Command::SUCCESS;
    }

    protected function cleanOldBackups(string $backupPath, int $keep)
    {
        $files = collect(File::files($backupPath))
            ->sortByDesc(fn($file) => $file->getCTime()) // ترتيب حسب تاريخ الإنشاء
            ->values();

        if ($files->count() <= $keep) {
            return;
        }

        $toDelete = $files->slice($keep); // أبقي فقط آخر N نسخة

        foreach ($toDelete as $file) {
            File::delete($file->getPathname());
            $this->info("🗑 Deleted old backup: " . $file->getFilename());
        }
    }
}
