<?php

namespace App\Listeners;

use App\Events\PasswordResetRequested;
use App\Jobs\SendResetPasswordEmailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendResetPasswordEmailListener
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
     * @param  \App\Events\PasswordResetRequested  $event
     * @return void
     */
    public function handle(PasswordResetRequested $event)
    {
        SendResetPasswordEmailJob::dispatch($event->user, $event->token);
    }
}
