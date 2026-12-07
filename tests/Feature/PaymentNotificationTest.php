<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\Term;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AcademicYear;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use App\Services\PaymentNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_completed_payment_notifies_the_payer_and_invoiced_student_once(): void
    {
        $payer = $this->createUser(UserRole::Accountant, 'payer');
        $studentUser = $this->createUser(UserRole::Student, 'student');
        $student = $this->createStudent($studentUser);
        $invoice = $this->createInvoice($student);
        $this->assertSame(InvoiceStatus::Pending, $invoice->status);

        $this->actingAs($payer)
            ->post(route('accountant.payments.store'), [
                'student_id' => $student->id,
                'invoice_id' => $invoice->id,
                'amount' => '125.50',
                'payment_date' => today()->toDateString(),
                'payment_method' => PaymentMethod::Cash->value,
                'description' => 'Invoice payment',
            ])
            ->assertSessionHas('success');

        $payment = Payment::query()->firstOrFail();
        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);

        $this->assertSame($payer->id, $payment->paid_by_user_id);
        $this->assertNotNull($payment->notification_sent_at);
        $this->assertDatabaseCount('notifications', 2);

        foreach ([$payer, $studentUser] as $recipient) {
            $notification = $recipient->notifications()->firstOrFail();
            $this->assertSame('Payment received', $notification->data['title']);
            $this->assertSame('payment', $notification->data['type']);
            $this->assertStringContainsString($invoice->invoice_number, $notification->data['message']);
            $this->assertStringContainsString($student->full_name, $notification->data['message']);
        }

        app(PaymentNotificationService::class)->notifyIfCompleted($payment);

        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_invoice_status_tracks_completed_payment_totals(): void
    {
        $payer = $this->createUser(UserRole::Accountant, 'partialpayer');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'partialstudent'));
        $invoice = $this->createInvoice($student);

        foreach (['50.00', '75.50'] as $index => $amount) {
            $this->actingAs($payer)
                ->post(route('accountant.payments.store'), [
                    'student_id' => $student->id,
                    'invoice_id' => $invoice->id,
                    'amount' => $amount,
                    'payment_date' => today()->addDays($index)->toDateString(),
                    'payment_method' => PaymentMethod::Cash->value,
                    'description' => 'Invoice payment '.$index,
                ])
                ->assertSessionHas('success');

            $this->assertSame(
                $index === 0 ? InvoiceStatus::PartiallyPaid : InvoiceStatus::Paid,
                $invoice->fresh()->status
            );
        }
    }

    public function test_paystack_initialization_persists_the_payer_on_the_pending_payment(): void
    {
        config([
            'services.paystack.secret_key' => 'sk_test',
            'services.paystack.payment_url' => 'https://api.paystack.co',
        ]);
        Http::fake([
            'api.paystack.co/transaction/initialize' => Http::response([
                'status' => true,
                'data' => [
                    'authorization_url' => 'https://checkout.example.test/pay',
                    'access_code' => 'test-access-code',
                ],
            ]),
        ]);

        $payer = $this->createUser(UserRole::Admin, 'payer');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'student'));
        $invoice = $this->createInvoice($student);

        $this->actingAs($payer)
            ->post(route('payments.paystack.initialize'), [
                'invoice_id' => $invoice->id,
            ])
            ->assertRedirect('https://checkout.example.test/pay');

        $this->assertDatabaseHas('payments', [
            'student_id' => $student->id,
            'paid_by_user_id' => $payer->id,
            'invoice_id' => $invoice->id,
            'status' => PaymentStatus::Pending->value,
            'gateway' => 'paystack',
        ]);

        Http::assertSent(fn ($request): bool => $request->url() === 'https://api.paystack.co/transaction/initialize'
            && $request['amount'] === 12550);
    }

    public function test_successful_paystack_callback_redirects_to_the_payment_receipt(): void
    {
        config([
            'services.paystack.secret_key' => 'sk_test',
            'services.paystack.payment_url' => 'https://api.paystack.co',
        ]);

        $payer = $this->createUser(UserRole::Admin, 'payer');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'student'));
        $invoice = $this->createInvoice($student);
        $payment = new Payment;
        $payment->forceFill([
            'student_id' => $student->id,
            'paid_by_user_id' => $payer->id,
            'invoice_id' => $invoice->id,
            'amount' => 125.50,
            'payment_date' => today(),
            'payment_method' => PaymentMethod::Paystack,
            'status' => PaymentStatus::Pending,
            'description' => 'Online invoice payment',
            'gateway' => 'paystack',
        ]);
        $payment->save();

        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'amount' => 12550,
                    'currency' => 'NGN',
                    'reference' => $payment->reference,
                    'channel' => 'card',
                    'paid_at' => now()->toIso8601String(),
                ],
            ]),
        ]);

        $this->actingAs($payer)
            ->get(route('payments.paystack.callback', ['reference' => $payment->reference]))
            ->assertRedirect(route('payments.receipt.show', $payment));

        $this->assertSame(PaymentStatus::Completed, $payment->fresh()->status);
        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
    }

    private function createUser(UserRole $role, string $suffix): User
    {
        return User::create([
            'first_name' => ucfirst($suffix),
            'last_name' => 'User',
            'email' => "{$suffix}@example.test",
            'password' => 'password',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }

    private function createStudent(User $user): Student
    {
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'status' => 'active',
            'start_date' => '2026-09-01',
            'end_date' => '2027-07-31',
            'is_current' => true,
        ]);

        return Student::create([
            'user_id' => $user->id,
            'student_no' => 'STU-001',
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'gender' => Gender::Male,
            'date_of_birth' => '2012-01-01',
            'place_of_birth' => '2012-01-01',
            'username' => 'student001',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'academic_year_id' => $year->id,
            'relation_with_guardian' => 'Parent',
        ]);
    }

    private function createInvoice(Student $student): Invoice
    {
        return Invoice::create([
            'student_id' => $student->id,
            'academic_year_id' => $student->academic_year_id,
            'term' => Term::FirstTerm,
            'invoice_date' => today(),
            'due_date' => today()->addMonth(),
            'subtotal' => 125.50,
            'discount' => 0,
        ]);
    }
}
