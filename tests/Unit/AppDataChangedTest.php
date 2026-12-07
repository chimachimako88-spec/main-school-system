<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Events\AppDataChanged;
use App\Models\AcademicYear;
use Illuminate\Broadcasting\BroadcastEvent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Mockery;
use Tests\TestCase;

class AppDataChangedTest extends TestCase
{
    public function test_model_saves_queue_an_authenticated_app_update_broadcast(): void
    {
        Queue::fake();

        $model = Mockery::mock(AcademicYear::class)->makePartial();
        $model->shouldReceive('getChanges')->once()->andReturn(['name' => 'Updated']);

        Event::dispatch('eloquent.saved: '.AcademicYear::class, [$model]);

        Queue::assertPushed(
            BroadcastEvent::class,
            fn (BroadcastEvent $job): bool => $job->event instanceof AppDataChanged
                && $job->event->broadcastOn()[0]->name === 'private-app-updates',
        );
    }
}
