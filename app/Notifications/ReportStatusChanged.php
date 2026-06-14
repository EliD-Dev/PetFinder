<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class ReportStatusChanged extends Notification implements ShouldQueue, ShouldBroadcastNow
{
    use Queueable;

    public function __construct(
        public Report $report,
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
            'verified' => 'vérifié',
            'resolved' => 'résolu',
            'rejected' => 'rejeté',
            'archived' => 'archivé',
        ];

        $statusLabel = $statusLabels[$this->newStatus] ?? $this->newStatus;
        $typeLabel = $this->report->type === 'lost' ? 'animal perdu' : 'animal trouvé';

        return [
            'type' => 'report_status',
            'report_id' => $this->report->id,
            'animal_id' => $this->report->animal_id,
            'status' => $this->newStatus,
            'message' => "Votre signalement ({$typeLabel}) a été {$statusLabel}.",
            'url' => route('reports.show', $this->report),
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
        return 'report.status.changed';
    }
}
