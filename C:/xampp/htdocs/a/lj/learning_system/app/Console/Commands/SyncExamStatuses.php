<?php

namespace App\Console\Commands;

use App\Models\CollegeExam;
use Illuminate\Console\Command;

class SyncExamStatuses extends Command
{
    protected $signature   = 'exams:sync-statuses';
    protected $description = 'Auto-update college exam statuses: scheduled→live→closed→results_progress';

    public function handle(): int
    {
        try {
            CollegeExam::syncStatuses(); // null = all colleges
            $this->info('Exam statuses synced at ' . now()->toDateTimeString());
        } catch (\Throwable $e) {
            $this->error('Exam sync failed: ' . $e->getMessage());
        }
        return 0;
    }
}
