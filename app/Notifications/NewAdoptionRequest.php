<?php

namespace App\Notifications;

use App\Models\AdoptionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class NewAdoptionRequest extends Notification implements ShouldBroadcastNow
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public AdoptionRequest $adoptionRequest
    ) {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        $animal = $this->adoptionRequest->animal;
        $requester = $this->adoptionRequest->user;

        return [
            'type' => 'adoption_request',
            'adoption_request_id' => $this->adoptionRequest->id,
            'animal_id' => $animal->id,
            'animal_name' => $animal->name,
            'animal_slug' => $animal->slug,
            'requester_id' => $requester->id,
            'requester_name' => $requester->name,
            'message' => "{$requester->name} souhaite adopter {$animal->name}",
            'url' => route('adoptions.show', $this->adoptionRequest),
        ];
    }

    /**
     * Get the broadcastable representation of the notification.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }

    /**
     * Get the type of the notification being broadcast.
     */
    public function broadcastType(): string
    {
        return 'adoption.request.new';
    }
}

