<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendVerificationEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    protected $user;
    protected $token;

    public function __construct($user, $token)
        {
            $this->user = $user;
            $this->token = $token;
        }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
         $link = url("/api/user/verify-email?token={$this->token}");

        Mail::raw("Click to verify your email: $link", function ($mail) {
            $mail->to($this->user->email)
                 ->subject('Verify Your Email');
        });
    }
}
