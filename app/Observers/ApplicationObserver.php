<?php

namespace App\Observers;

use App\Models\Application;
use App\Models\ApplicationStatusLog;
use Illuminate\Support\Facades\Auth;

class ApplicationObserver
{
    /**
     * Handle the Application "updating" event.
     */
    public function updating(Application $application): void
    {
        // Check if status has changed
        if ($application->isDirty('status')) {
            $oldStatus = $application->getOriginal('status');
            $newStatus = $application->status;

            // Create status log
            ApplicationStatusLog::create([
                'application_id' => $application->id,
                'changed_by_user_id' => Auth::id() ?? $application->user_id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_at' => now(),
            ]);
        }
    }

    /**
     * Handle the Application "created" event.
     */
    public function created(Application $application): void
    {
        // Log initial status
        ApplicationStatusLog::create([
            'application_id' => $application->id,
            'changed_by_user_id' => Auth::id() ?? $application->user_id,
            'old_status' => null,
            'new_status' => $application->status,
            'note' => 'Postulación creada',
            'changed_at' => now(),
        ]);
    }
}
