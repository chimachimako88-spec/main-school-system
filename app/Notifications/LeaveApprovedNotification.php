<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class LeaveApprovedNotification extends Notification
{
    public function __construct(
        private readonly string $leaveType,
        private readonly string $startDate,
        private readonly string $endDate,
        private readonly string $url,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Leave request approved',
            'message' => "{$this->leaveType} from {$this->startDate} to {$this->endDate} has been approved.",
            'type' => 'success',
            'priority' => 'normal',
            'event' => 'leave_approved',
            'url' => $this->url,
        ];
    }
}
