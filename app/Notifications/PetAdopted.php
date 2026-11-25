<?php

namespace App\Notifications;

use App\Models\Pet;
use App\Models\User;
use App\Services\PetService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PetAdopted extends Notification
{
    use Queueable;

    public function __construct(public Pet $pet) {}

    /**
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $name = $this->pet->name;
        $minutes = PetService::DECAY_TICK_MINUTES;
        $satietyDecay = PetService::DECAY_PER_TICK['satiety'];

        return (new MailMessage)
            ->subject("Say hi to {$name}!")
            ->greeting("Hi {$notifiable->name}!")
            ->line("{$name} became your cat on {$this->pet->created_at->format('j F Y')}. It is waiting for you in the game.")
            ->line("Its needs go down while you are away: satiety by {$satietyDecay} and the other needs by 1 every {$minutes} minutes. Feed it, play with it, put it to bed and give it a bath.")
            ->action("Visit {$name}", route('game'))
            ->line('Every care action gives '.PetService::ACTION_EXPERIENCE.' XP and '.PetService::ACTION_COINS.' coins that you can spend in the shop.');
    }
}
