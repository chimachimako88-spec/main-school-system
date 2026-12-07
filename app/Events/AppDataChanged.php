<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class AppDataChanged implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    public function broadcastOn(): array
    {
        return [new PrivateChannel('app-updates')];
    }

    public function broadcastAs(): string
    {
        return 'app.data.changed';
    }

    public function broadcastWith(): array
    {
        return [];
    }
}
