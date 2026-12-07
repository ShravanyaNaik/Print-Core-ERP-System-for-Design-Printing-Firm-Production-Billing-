<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ERPNotification extends Notification
{
    use Queueable;

    protected $message;
    protected $type;

    public function __construct($message, $type = 'general')
    {
        $this->message = $message;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message,
            'type'    => $this->type,
        ];
    }
}