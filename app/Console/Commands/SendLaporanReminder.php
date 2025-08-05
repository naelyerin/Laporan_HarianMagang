<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\LaporanReminder;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendLaporanReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'laporan:send-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder to users who haven\'t submitted daily reports';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending laporan reminders...');

        // Get all users
        $users = User::all();
        $sentCount = 0;

        foreach ($users as $user) {
            // Check if user has submitted report today
            $todayReport = $user->laporans()
                ->whereDate('tanggal', Carbon::today())
                ->exists();

            if (!$todayReport) {
                // Send reminder
                $user->notify(new LaporanReminder());
                $sentCount++;
                $this->line("Reminder sent to: {$user->name} ({$user->email})");
            }
        }

        $this->info("Reminders sent to {$sentCount} users.");
        return Command::SUCCESS;
    }
}