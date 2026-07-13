<?php

namespace App\Notifications;

use App\Models\Alert;
use App\Models\Refrigerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalTemperatureNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Alert $alert,
        public Refrigerator $refrigerator,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Critical Temperature Alert: '.$this->refrigerator->code)
            ->line($this->alert->message)
            ->line('Blood Bank: '.($this->refrigerator->bloodBank?->name ?? 'N/A'))
            ->line('Trigger temperature: '.$this->alert->trigger_temperature.'°C')
            ->line('Duration: '.$this->alert->duration_minutes.' minutes');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'alert_id' => $this->alert->id,
            'refrigerator_id' => $this->refrigerator->id,
            'refrigerator_code' => $this->refrigerator->code,
            'blood_bank' => $this->refrigerator->bloodBank?->name,
            'severity' => $this->alert->severity->value,
            'message' => $this->alert->message,
            'trigger_temperature' => $this->alert->trigger_temperature,
            'duration_minutes' => $this->alert->duration_minutes,
            'started_at' => $this->alert->started_at?->toIso8601String(),
        ];
    }
}
