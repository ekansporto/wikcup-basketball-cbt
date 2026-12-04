<?php

namespace App\Console\Commands;

use App\Services\PlayerNotificationService;
use Illuminate\Console\Command;

class SendMatchReminderNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-match-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send due player notifications for upcoming matches';

    public function handle(PlayerNotificationService $notifications): int
    {
        $count = $notifications->sendDueMatchReminders();

        $this->info("Processed {$count} match reminder notification(s).");

        return self::SUCCESS;
    }
}
