<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'organisation', 'phone', 'enquiry_area', 'subject', 'message', 'locale', 'ip_address', 'user_agent', 'status', 'internal_notes', 'notification_status', 'notified_at'];

    protected function casts(): array
    {
        return ['notified_at' => 'datetime'];
    }
}
