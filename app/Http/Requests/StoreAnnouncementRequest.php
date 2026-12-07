<?php

namespace App\Http\Requests;

use App\Enums\AnnouncementStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating an Announcement.
 * Works for both store and update routes: /announcements/{announcement}
 *
 * Note: `created_by` is NOT accepted from input. Set it in the controller:
 *   $data['created_by'] = $request->user()->id;
 */
class StoreAnnouncementRequest extends FormRequest
{
    /**
     * Staff-side roles may write announcements. Parents and students may not.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(
            UserRole::Admin,
            UserRole::Accountant,
            UserRole::Staff,
            UserRole::Teacher,
        ) ?? false;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        // Audience is "all" or one of the user roles
        $audiences = array_merge(['all'], array_map(fn (UserRole $r) => $r->value, UserRole::cases()));

        // Only admins can approve/publish; everyone else can save a draft or submit for approval
        $statuses = $this->user()?->isAdmin()
            ? array_map(fn (AnnouncementStatus $s) => $s->value, AnnouncementStatus::cases())
            : [AnnouncementStatus::Draft->value, AnnouncementStatus::Pending->value];

        return [
            'title' => ['required', 'string', 'max:150'],
            'audience' => ['required', 'string', Rule::in($audiences)],
            'priority' => ['required', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:5000'],

            // Allow past dates on update so existing announcements can still be edited
            'publish_date' => ['nullable', 'date', $isUpdate ? 'date' : 'after_or_equal:today'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:publish_date'],

            'channels' => ['required', 'array', 'min:1'],
            'channels.*' => ['required', 'string', 'max:30', 'distinct'],

            'status' => ['required', Rule::in($statuses)],
        ];
    }

    public function attributes(): array
    {
        return [
            'publish_date' => 'publish date',
            'expiry_date' => 'expiry date',
            'channels.*' => 'channel',
        ];
    }

    public function messages(): array
    {
        return [
            'expiry_date.after_or_equal' => 'The expiry date cannot be before the publish date.',
            'channels.required' => 'Select at least one channel.',
            'channels.min' => 'Select at least one channel.',
            'status.in' => 'You are not allowed to set this status.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // New announcements start as drafts unless a status is sent
        if (! $this->filled('status')) {
            $this->merge(['status' => AnnouncementStatus::Draft->value]);
        }
    }
}
