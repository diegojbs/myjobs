<?php

namespace App\Listeners;

use App\Mail\LoginNotificationMail;
use App\Models\LoginAudit;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Mail;

class LogSuccessfulLogin
{
    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;
        $request = request();

        // Create login audit record
        $loginAudit = LoginAudit::create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'login_method' => session('login_method', 'web'),
            'login_successful' => true,
            'logged_in_at' => now(),
        ]);

        // Send login notification email
        Mail::to($user->email)->queue(new LoginNotificationMail($user, $loginAudit));
    }
}
