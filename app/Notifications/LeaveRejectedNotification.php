<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class LeaveRejectedNotification extends Notification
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
            'title' => 'Leave request rejected',
            'message' => "{$this->leaveType} from {$this->startDate} to {$this->endDate} has been rejected.",
            'type' => 'error',
            'priority' => 'normal',
            'event' => 'leave_rejected',
            'url' => $this->url,
        ];
    }
}
