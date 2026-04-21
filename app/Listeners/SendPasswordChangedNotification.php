<?php

namespace App\Listeners;

use App\Events\PasswordResetSuccess;
use App\Jobs\SendPasswordChangedEmailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendPasswordChangedNotification
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\PasswordResetSuccess  $event
     * @return void
     */
    public function handle(PasswordResetSuccess $event)
    {
        SendPasswordChangedEmailJob::dispatch($event->user);
    }
}
