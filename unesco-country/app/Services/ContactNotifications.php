<?php

namespace App\Services;

use App\Jobs\DeliverContactEnquiry;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Support\Site;

class ContactNotifications
{
    public function recipient(): ?string
    {
        $address = Setting::getValue('contact_notification_email') ?: config('contact.notification_email') ?: data_get(Site::content(), 'contact.email');

        return is_string($address) && filter_var($address, FILTER_VALIDATE_EMAIL) ? $address : null;
    }

    public function dispatch(ContactMessage $message): bool
    {
        $recipient = $this->recipient();
        if (! $recipient || in_array(config('mail.default'), ['log', 'array'], true)) {
            $message->update(['notification_status' => 'not_configured']);

            return false;
        }
        $message->update(['notification_status' => 'pending']);
        try {
            DeliverContactEnquiry::dispatch($message->id, $recipient)->afterCommit();
        } catch (\Throwable $exception) {
            $message->update(['notification_status' => 'failed']);
            report($exception);

            return false;
        }

        return true;
    }
}
