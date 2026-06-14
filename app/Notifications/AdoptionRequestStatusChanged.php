<?php

namespace App\Notifications;

use App\Models\AdoptionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class AdoptionRequestStatusChanged extends Notification implements ShouldBroadcastNow
{
    use Queueable;

    public function __construct(
        public AdoptionRequest $adoptionRequest,
        public string $newStatus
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
        $statusLabels = [
            'approved' => 'approuvée',
            'rejected' => 'refusée',
            'cancelled' => 'annulée',
        ];

        $statusLabel = $statusLabels[$this->newStatus] ?? $this->newStatus;

        return [
            'type' => 'adoption_status',
            'adoption_request_id' => $this->adoptionRequest->id,
            'animal_id' => $this->adoptionRequest->animal_id,
            'animal_name' => $this->adoptionRequest->animal->name ?? 'l\'animal',
            'status' => $this->newStatus,
            'message' => "Votre demande d'adoption pour {$this->adoptionRequest->animal->name} a été {$statusLabel}.",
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
        return 'adoption.status.changed';
    }
}
