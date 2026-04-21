<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendEmailVerification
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
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $token = Str::random(64);

        DB::table('email_verifications')->insert([
            'user_id' => $event->user->id,
            'token' => hash('sha256', $token),
            'created_at' => now()
        ]);

        $link = url("/api/user/verify-email?token=$token");

        dispatch(function () use ($event, $link) {
            Mail::raw("Verify: $link", function ($msg) use ($event) {
                $msg->to($event->user->email)
                    ->subject('Verify Email');
            });
        });
    }
}
