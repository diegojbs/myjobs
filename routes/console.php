<?php

use Illuminate\Support\Facades\Schedule;

// Send follow-up reminders for applications
Schedule::command('applications:send-reminders')->daily();
