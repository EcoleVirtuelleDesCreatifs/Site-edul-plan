<?php

namespace App\Channels;

use App\Services\Sms\SmsSender;
use Illuminate\Notifications\Notification;

/** Canal de notification « sms » : utilise la méthode toSms() de la notification. */
class SmsChannel
{
    public function __construct(private SmsSender $sms) {}

    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toSms')) {
            return;
        }
        $tel = $notifiable->routeNotificationFor('sms', $notification);
        $texte = $notification->toSms($notifiable);
        if ($tel && $texte) {
            $this->sms->envoyer($tel, $texte);
        }
    }
}
