<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\NotificationPriority;
use App\Enums\NotificationRecipient;
use App\Enums\NotificationStatus;
use App\Enums\NotificationType;
use App\Http\Requests\NotificationRequest;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\SchoolNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class NotificationController extends Controller
{
    /**
     * Display notifications with searching, filtering and pagination.
     */
    public function index(Request $request): View
    {
        $query = Notification::query()->newestFirst();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $filters = [
            'type' => NotificationType::class,
            'priority' => NotificationPriority::class,
            'recipient' => NotificationRecipient::class,
            'status' => NotificationStatus::class,
        ];

        foreach ($filters as $column => $enumClass) {
            if (! $request->filled($column)) {
                continue;
            }

            $value = $enumClass::tryFrom(
                $request->string($column)->toString()
            );

            if ($value !== null) {
                $query->where($column, $value->value);
            }
        }

        if ($request->boolean('urgent')) {
            $query->urgent();
        }

        return view('admin.notifications.index', [
            'notifications' => $query->paginateForIndex(15),
            'types' => NotificationType::cases(),
            'priorities' => NotificationPriority::cases(),
            'recipients' => NotificationRecipient::cases(),
            'statuses' => NotificationStatus::cases(),
        ]);
    }

    /**
     * Show the notification creation form.
     */
    public function create(): View
    {
        return view('admin.notifications.create', [
            'types' => NotificationType::cases(),
            'priorities' => NotificationPriority::cases(),
            'recipients' => NotificationRecipient::cases(),
        ]);
    }

    /**
     * Store a notification as a draft.
     */
    public function store(NotificationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['in_app'] = $request->boolean('in_app');
        $data['email_delivery'] = $request->boolean('email_delivery');
        $data['sms_delivery'] = $request->boolean('sms_delivery');
        $data['status'] = NotificationStatus::Draft->value;
        $data['sent_at'] = null;

        if (! $this->hasDeliveryChannel($data)) {
            return back()
                ->withInput()
                ->withErrors([
                    'channels' => 'Select at least one delivery channel.',
                ]);
        }

        $notification = Notification::create($data);

        return redirect()
            ->route('admin.notifications.show', $notification)
            ->with('success', 'Notification draft created successfully.');
    }

    /**
     * Display a notification.
     */
    public function show(Notification $notification): View
    {
        return view('admin.notifications.show', compact('notification'));
    }

    /**
     * Show the edit form for a draft notification.
     */
    public function edit(Notification $notification): View|RedirectResponse
    {
        if (! $notification->isDraft()) {
            return redirect()
                ->route('admin.notifications.show', $notification)
                ->with('error', 'Only draft notifications can be edited.');
        }

        return view('admin.notifications.edit', [
            'notification' => $notification,
            'types' => NotificationType::cases(),
            'priorities' => NotificationPriority::cases(),
            'recipients' => NotificationRecipient::cases(),
        ]);
    }

    /**
     * Update a draft notification.
     */
    public function update(
        NotificationRequest $request,
        Notification $notification
    ): RedirectResponse {
        if (! $notification->isDraft()) {
            return redirect()
                ->route('admin.notifications.show', $notification)
                ->with('error', 'Only draft notifications can be edited.');
        }

        $data = $request->validated();

        $data['in_app'] = $request->boolean('in_app');
        $data['email_delivery'] = $request->boolean('email_delivery');
        $data['sms_delivery'] = $request->boolean('sms_delivery');

        if (! $this->hasDeliveryChannel($data)) {
            return back()
                ->withInput()
                ->withErrors([
                    'channels' => 'Select at least one delivery channel.',
                ]);
        }

        // The application controls status and sent_at.
        unset($data['status'], $data['sent_at']);

        $notification->update($data);

        return redirect()
            ->route('admin.notifications.show', $notification)
            ->with('success', 'Notification draft updated successfully.');
    }

    /**
     * Send an in-app notification to the selected user group.
     *
     * Email and SMS delivery are not implemented by this method.
     */
    public function send(Notification $notification): RedirectResponse
    {
        if (! $notification->canBeSent()) {
            return back()->with(
                'error',
                'This notification cannot be sent. Check its status and delivery channels.'
            );
        }

        if ($notification->email_delivery || $notification->sms_delivery) {
            return back()->with(
                'error',
                'Email and SMS delivery are not configured. Select in-app only to send this notification.'
            );
        }

        if (! $notification->in_app) {
            return back()->with(
                'error',
                'Select the in-app delivery channel before sending.'
            );
        }

        try {
            DB::transaction(function () use ($notification): void {
                // Resolve the selected recipient group.
                $recipient = $notification->recipient;

                if (! $recipient instanceof NotificationRecipient) {
                    $recipient = NotificationRecipient::tryFrom(
                        (string) $recipient
                    );
                }

                if ($recipient === null) {
                    throw new \RuntimeException(
                        'The notification recipient group is invalid.'
                    );
                }

                $recipients = $this->recipientUsers($recipient)->get();

                if ($recipients->isEmpty()) {
                    throw new \RuntimeException(
                        'No users were found for the selected recipient group.'
                    );
                }

                // Ensure enum values are handled whether or not the model
                // attributes have already been cast to enums.
                $type = $notification->type;

                if (! $type instanceof NotificationType) {
                    $type = NotificationType::tryFrom((string) $type);
                }

                $priority = $notification->priority;

                if (! $priority instanceof NotificationPriority) {
                    $priority = NotificationPriority::tryFrom(
                        (string) $priority
                    );
                }

                if ($type === null || $priority === null) {
                    throw new \RuntimeException(
                        'The notification type or priority is invalid.'
                    );
                }

                foreach ($recipients as $user) {
                    $user->notify(
                        new SchoolNotification(
                            title: $notification->title,
                            message: $notification->message,
                            type: $type->value,
                            priority: $priority->value,
                        )
                    );
                }

                // Mark the announcement as sent only after recipients
                // have been processed successfully.
                $notification->markAsSent();
            });

        } catch (Throwable $exception) {
            Log::error('School notification delivery failed.', [
                'notification_id' => $notification->getKey(),

                'recipient' => $notification->recipient instanceof NotificationRecipient
                    ? $notification->recipient->value
                    : $notification->recipient,

                'exception' => $exception::class,
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return back()->with(
                'error',
                'Delivery failed. Check storage/logs/laravel.log for the exact error.'
            );
        }

        return redirect()
            ->route('admin.notifications.show', $notification)
            ->with('success', 'In-app notification sent successfully.');
    }

    /**
     * Resolve users for the selected recipient group.
     */
    private function recipientUsers(
        NotificationRecipient $recipient
    ): Builder {
        $query = User::query();

        return match ($recipient) {
            NotificationRecipient::Students => $query->where('role', 'student'),
            NotificationRecipient::Parents => $query->where('role', 'parent'),
            NotificationRecipient::Teachers => $query->where('role', 'teacher'),
            NotificationRecipient::Staff => $query->where('role', 'staff'),
            NotificationRecipient::All => $query,
        };
    }

    /**
     * Check whether at least one delivery channel was selected.
     */
    private function hasDeliveryChannel(array $data): bool
    {
        return (bool) ($data['in_app'] ?? false)
            || (bool) ($data['email_delivery'] ?? false)
            || (bool) ($data['sms_delivery'] ?? false);
    }

    /**
     * Mark a notification as failed.
     */
    public function markFailed(Notification $notification): RedirectResponse
    {
        if ($notification->isSent()) {
            return back()->with(
                'error',
                'A sent notification cannot be marked as failed through this action.'
            );
        }

        if ($notification->status === NotificationStatus::Failed) {
            return back()->with(
                'error',
                'This notification is already marked as failed.'
            );
        }

        $notification->markAsFailed();

        return back()->with('success', 'Notification marked as failed.');
    }

    /**
     * Delete draft notifications only.
     */
    public function destroy(Notification $notification): RedirectResponse
    {
        if (! $notification->isDraft()) {
            return back()->with(
                'error',
                'Only draft notifications can be deleted.'
            );
        }

        $notification->delete();

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Notification draft deleted successfully.');
    }
}
