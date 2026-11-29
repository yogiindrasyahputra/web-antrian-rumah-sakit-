<?php

namespace App\Console\Commands;

use App\Models\QueueTicket;
use Illuminate\Console\Command;

class PruneExpiredQueueTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:prune-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete queue tickets and personal data older than 24 hours';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $deleted = QueueTicket::pruneExpired();
        $this->info("Deleted {$deleted} expired queue ticket(s).");

        return self::SUCCESS;
    }
}
