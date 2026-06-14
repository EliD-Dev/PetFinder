<?php

namespace App\Console\Commands;

use App\Models\Animal;
use Illuminate\Console\Command;

class ArchiveOldAnnouncements extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'announcements:archive {--days=30 : Number of days after which to archive}';

    /**
     * The console command description.
     */
    protected $description = 'Archive adoption announcements older than 30 days';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoffDate = now()->subDays($days);

        $this->info("Archiving adoptable animals created before {$cutoffDate->format('Y-m-d')}...");

        $query = Animal::where('status', 'adoptable')
            ->where('created_at', '<', $cutoffDate);

        $count = $query->count();

        if ($count === 0) {
            $this->info('No announcements to archive.');
            return Command::SUCCESS;
        }

        $this->info("Found {$count} announcements to archive.");

        $query->update([
            'status' => 'archived',
            'updated_at' => now(),
        ]);

        $this->info("Successfully archived {$count} announcements.");

        return Command::SUCCESS;
    }
}
