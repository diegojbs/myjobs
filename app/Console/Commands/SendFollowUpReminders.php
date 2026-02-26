<?php

namespace App\Console\Commands;

use App\Mail\FollowUpReminderMail;
use App\Models\Application;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendFollowUpReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'applications:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send follow-up reminder emails for applications with pending follow-ups';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $applications = Application::with('user')
            ->pendingFollowUp()
            ->get();

        if ($applications->isEmpty()) {
            $this->info('No pending follow-ups to send.');
            return self::SUCCESS;
        }

        $count = 0;
        foreach ($applications as $application) {
            try {
                Mail::to($application->user->email)
                    ->queue(new FollowUpReminderMail($application->user, $application));
                
                // Update the follow-up date to avoid sending duplicate reminders
                $application->update(['next_follow_up_at' => null]);
                
                $count++;
            } catch (\Exception $e) {
                $this->error("Failed to send reminder for application #{$application->id}: {$e->getMessage()}");
            }
        }

        $this->info("Successfully sent {$count} follow-up reminder(s).");
        return self::SUCCESS;
    }
}
