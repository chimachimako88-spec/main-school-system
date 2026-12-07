<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use App\Models\Payment;
use App\Notifications\SchoolNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentNotificationService
{
    public function notifyIfCompleted(Payment $payment): void
    {
        DB::transaction(function () use ($payment): void {
            $payment = Payment::query()
                ->whereKey($payment->getKey())
                ->lockForUpdate()
                ->with(['paidBy', 'student.user', 'invoice'])
                ->firstOrFail();

            if (! $payment->isCompleted() || $payment->notification_sent_at !== null) {
                return;
            }

            $studentUser = $payment->student?->user;
            $payer = $payment->paidBy;

            if ($studentUser === null) {
                Log::warning('A payment confirmation could not be delivered to the student because no student user account is linked.', [
                    'payment_id' => $payment->id,
                    'student_id' => $payment->student_id,
                ]);
            }

            $studentName = $payment->student?->full_name ?? 'the student';
            $invoiceNumber = $payment->invoice?->invoice_number ?? 'N/A';
            $message = sprintf(
                'Payment %s of %s for invoice %s (%s) has been received.',
                $payment->reference,
                number_format((float) $payment->amount, 2),
                $invoiceNumber,
                $studentName,
            );

            $recipients = collect([$payer, $studentUser])
                ->filter()
                ->unique(fn ($user) => $user->getKey());

            foreach ($recipients as $recipient) {
                $recipient->notify(new SchoolNotification(
                    title: 'Payment received',
                    message: $message,
                    type: NotificationType::Payment->value,
                    priority: NotificationPriority::Normal->value,
                ));
            }

            if ($recipients->isEmpty()) {
                Log::warning('A completed payment has no linked users to notify.', [
                    'payment_id' => $payment->id,
                    'student_id' => $payment->student_id,
                ]);

                return;
            }

            $payment->forceFill(['notification_sent_at' => now()])->save();
        });
    }
}
