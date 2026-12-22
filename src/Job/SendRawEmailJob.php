<?php

namespace DShovchko\ImagesChecker\Job;

use Flarum\Queue\AbstractJob;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Mail\Message;

class SendRawEmailJob extends AbstractJob
{
    public function __construct(
        private string $email,
        private string $subject,
        private string $body
    ) {
        parent::__construct();
    }

    public function handle(Mailer $mailer): void
    {
        $mailer->raw($this->body, function (Message $message) {
            $message->to($this->email);
            $message->subject($this->subject);
        });
    }
}
