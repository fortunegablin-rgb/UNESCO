<?php

namespace App\Jobs;

use App\Mail\ContactEnquiryReceived;
use App\Models\ContactMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class DeliverContactEnquiry implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(public int $messageId, public string $recipient) {}

    public function backoff(): array
    {
        return [60, 300];
    }

    public function handle(): void
    {
        $message = ContactMessage::findOrFail($this->messageId);
        if ($message->notified_at) {
            return;
        }
        Mail::to($this->recipient)->send(new ContactEnquiryReceived($message));
        $message->update(['notification_status' => 'sent', 'notified_at' => now()]);
    }

    public function failed(?Throwable $exception): void
    {
        ContactMessage::whereKey($this->messageId)->update(['notification_status' => 'failed']);
    }
}
