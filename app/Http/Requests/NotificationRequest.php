<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\NotificationPriority;
use App\Enums\NotificationRecipient;
use App\Enums\NotificationStatus;
use App\Enums\NotificationType;
use App\Enums\UserRole;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating a Notification.
 * Works for both store and update routes: /notifications/{notification}
 *
 * Note: `sent_at` is NOT accepted from input. Set it with $notification->markAsSent()
 * (or in the controller) when the notification is actually sent.
 */
class NotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Admin, UserRole::Staff) ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(NotificationType::class)],
            'priority' => ['required', Rule::enum(NotificationPriority::class)],
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'recipient' => ['required', Rule::enum(NotificationRecipient::class)],

            // Delivery channels
            'in_app' => ['required', 'boolean'],
            'email_delivery' => ['required', 'boolean'],
            'sms_delivery' => [
                'required',
                'boolean',
                // A notification that is being sent needs at least one channel
                function (string $attribute, mixed $value, Closure $fail) {
                    $isDraft = $this->input('status') === NotificationStatus::Draft->value;
                    $hasChannel = $this->boolean('in_app')
                        || $this->boolean('email_delivery')
                        || $this->boolean('sms_delivery');

                    if (! $isDraft && ! $hasChannel) {
                        $fail('Select at least one delivery channel (in-app, email or SMS).');
                    }
                },
            ],

            // The form can only save a draft or send. Sent/failed results come from the system.
            'status' => [
                'required',
                Rule::in([NotificationStatus::Draft->value, NotificationStatus::Sent->value]),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'in_app' => 'in-app delivery',
            'email_delivery' => 'email delivery',
            'sms_delivery' => 'SMS delivery',
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'A notification can only be saved as a draft or sent.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Unchecked checkboxes are not submitted, so treat missing channels as false
        $this->merge([
            'in_app' => $this->boolean('in_app'),
            'email_delivery' => $this->boolean('email_delivery'),
            'sms_delivery' => $this->boolean('sms_delivery'),
        ]);

        // New notifications start as drafts unless a status is sent
        if (! $this->filled('status')) {
            $this->merge(['status' => NotificationStatus::Draft->value]);
        }
    }
}
