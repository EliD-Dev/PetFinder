<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Report;
use App\Models\Animal;
use App\Notifications\ReportStatusChanged;
use Illuminate\Console\Command;

class TestBroadcast extends Command
{
    protected $signature = 'test:broadcast {userId}';
    protected $description = 'Send a test broadcast notification to a user';

    public function handle()
    {
        $userId = $this->argument('userId');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User {$userId} not found.");
            return;
        }

        $this->info("Sending test notification to user {$user->name}...");

        // Create a fake report/animal in memory if needed, or find existing
        $report = Report::first();
        if (!$report) {
            // fallback if no report exists, mock one?
            // actually easier to just mock the object if report isn't strictly checked by DB in notification
            $this->error("No reports found in DB to use for test.");
            return;
        }

        $user->notify(new ReportStatusChanged($report, 'verified'));

        $this->info("Notification sent! Check the console.");
    }
}
