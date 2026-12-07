<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\SchoolNotification;
use Illuminate\Support\Facades\Log;

class InvoiceNotificationService
{
    public function notifyCreated(Invoice $invoice): void
    {
        $invoice->loadMissing(['student.user', 'student.parentGuardian.user']);

        $student = $invoice->student;
        $studentName = $student?->full_name ?? 'Student #'.$invoice->student_id;
        $invoiceNumber = $invoice->invoice_number;
        $amount = number_format((float) $invoice->total_amount, 2);
        $dueDate = $invoice->due_date?->format('d M Y') ?? 'not specified';

        $recipients = [];

        $administrators = User::query()
            ->where('role', UserRole::Admin->value)
            ->where('status', UserStatus::Active->value)
            ->get();

        foreach ($administrators as $administrator) {
            $recipients[$administrator->getKey()] = [
                $administrator,
                sprintf(
                    'Invoice %s for %s was created for %s. Due date: %s.',
                    $invoiceNumber,
                    $studentName,
                    $amount,
                    $dueDate,
                ),
            ];
        }

        $studentUser = $student?->user;
        if ($studentUser !== null) {
            $recipients[$studentUser->getKey()] = [
                $studentUser,
                sprintf(
                    'A new invoice (%s) for %s has been created for you. Due date: %s.',
                    $invoiceNumber,
                    $amount,
                    $dueDate,
                ),
            ];
        } else {
            Log::warning('A new invoice could not be sent to a student because no user account is linked.', [
                'invoice_id' => $invoice->getKey(),
                'student_id' => $invoice->student_id,
            ]);
        }

        $parentUser = $student?->parentGuardian?->user;
        if ($parentUser !== null) {
            $recipients[$parentUser->getKey()] = [
                $parentUser,
                sprintf(
                    'A new invoice (%s) for %s has been created for %s. Due date: %s.',
                    $invoiceNumber,
                    $studentName,
                    $amount,
                    $dueDate,
                ),
            ];
        } else {
            Log::warning('A new invoice could not be sent to a parent because no linked parent user account exists.', [
                'invoice_id' => $invoice->getKey(),
                'student_id' => $invoice->student_id,
            ]);
        }

        if ($administrators->isEmpty()) {
            Log::warning('A new invoice has no active administrator accounts to notify.', [
                'invoice_id' => $invoice->getKey(),
            ]);
        }

        foreach ($recipients as [$recipient, $message]) {
            $recipient->notify(new SchoolNotification(
                title: 'New invoice created',
                message: $message,
                type: NotificationType::Invoice->value,
                priority: NotificationPriority::Important->value,
            ));
        }
    }
}
