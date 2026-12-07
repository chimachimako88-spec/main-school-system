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
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_a_pdf_receipt_with_payment_and_invoice_details(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $payer = $this->createUser(UserRole::Accountant, 'Payer');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'ReceiptStudent'));
        $invoice = $this->createInvoice($student);
        $payment = Payment::create([
            'student_id' => $student->id,
            'paid_by_user_id' => $payer->id,
            'invoice_id' => $invoice->id,
            'amount' => 125.50,
            'payment_date' => today(),
            'payment_method' => PaymentMethod::Cash,
            'status' => PaymentStatus::Completed,
            'description' => 'Term tuition payment',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('payments.receipt.download', $payment));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=payment-receipt-'.$payment->reference.'.pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());

        $this->assertSame('ReceiptStudent Learner', $student->full_name);
    }

    public function test_student_can_download_only_their_own_payment_receipt(): void
    {
        $studentUser = $this->createUser(UserRole::Student, 'StudentUser');
        $student = $this->createStudent($studentUser);
        $payment = $this->createPayment($student);

        $otherStudent = $this->createStudent($this->createUser(UserRole::Student, 'OtherStudent'));
        $otherPayment = $this->createPayment($otherStudent);
        $this->assertNotSame($payment->reference, $otherPayment->reference);

        $this->actingAs($studentUser)
            ->get(route('payments.receipt.download', $payment))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->get(route('payments.receipt.download', $otherPayment))
            ->assertForbidden();
    }

    public function test_admin_can_download_an_invoice_pdf_receipt(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'InvoiceAdmin');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'InvoiceStudent'));
        $invoice = $this->createInvoice($student);
        $payment = $this->createPayment($student);
        $payment->update(['invoice_id' => $invoice->id]);

        $response = $this->actingAs($admin)
            ->get(route('invoices.receipt.download', $invoice));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=invoice-'.$invoice->invoice_number.'.pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_new_invoice_is_pending_even_if_a_different_status_is_submitted(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'PendingInvoiceAdmin');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'PendingInvoiceStudent'));

        $this->actingAs($admin)
            ->post(route('admin.invoices.store'), [
                'student_id' => $student->id,
                'academic_year_id' => $student->academic_year_id,
                'term' => Term::FirstTerm->value,
                'invoice_date' => today()->toDateString(),
                'due_date' => today()->addMonth()->toDateString(),
                'subtotal' => '150.00',
                'discount' => '0.00',
                'status' => InvoiceStatus::Paid->value,
            ])
            ->assertSessionHas('success', 'Invoice created successfully.');

        $this->assertSame(
            InvoiceStatus::Pending,
            Invoice::query()->latest('id')->firstOrFail()->status
        );
    }

    public function test_new_invoice_notifies_admin_student_and_linked_parent(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'InvoiceNotificationAdmin');
        $studentUser = $this->createUser(UserRole::Student, 'InvoiceNotificationStudent');
        $student = $this->createStudent($studentUser);
        $parentUser = $this->createUser(UserRole::Parent, 'InvoiceNotificationParent');
        $parent = ParentGuardian::create([
            'user_id' => $parentUser->id,
            'first_name' => $parentUser->first_name,
            'last_name' => $parentUser->last_name,
            'gender' => Gender::Female,
            'email' => $parentUser->email,
            'phone_number' => '08000000000',
            'city' => 'Lagos',
            'state' => 'Lagos',
        ]);
        $student->update(['parent_guardian_id' => $parent->id]);

        $this->actingAs($admin)
            ->post(route('admin.invoices.store'), [
                'student_id' => $student->id,
                'academic_year_id' => $student->academic_year_id,
                'term' => Term::FirstTerm->value,
                'invoice_date' => today()->toDateString(),
                'due_date' => today()->addMonth()->toDateString(),
                'subtotal' => '150.00',
                'discount' => '0.00',
            ])
            ->assertSessionHas('success', 'Invoice created successfully.');

        $invoice = Invoice::query()->latest('id')->firstOrFail();

        foreach ([$admin, $studentUser, $parentUser] as $recipient) {
            $notification = $recipient->notifications()->firstOrFail();

            $this->assertSame('New invoice created', $notification->data['title']);
            $this->assertSame('invoice', $notification->data['type']);
            $this->assertStringContainsString($invoice->invoice_number, $notification->data['message']);
        }

        $this->assertDatabaseCount('notifications', 3);
    }

    public function test_new_invoice_is_visible_to_finance_student_and_parent_portals(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'VisibleInvoiceAdmin');
        $accountant = $this->createUser(UserRole::Accountant, 'VisibleInvoiceAccountant');
        $studentUser = $this->createUser(UserRole::Student, 'VisibleInvoiceStudent');
        $student = $this->createStudent($studentUser);
        $invoice = $this->createInvoice($student);
        $parentUser = $this->createUser(UserRole::Parent, 'VisibleInvoiceParent');
        $parent = ParentGuardian::create([
            'user_id' => $parentUser->id,
            'first_name' => $parentUser->first_name,
            'last_name' => $parentUser->last_name,
            'gender' => Gender::Female,
            'email' => $parentUser->email,
            'phone_number' => '08000000000',
            'city' => 'Lagos',
            'state' => 'Lagos',
        ]);
        $student->update(['parent_guardian_id' => $parent->id]);

        foreach ([
            [$admin, 'admin.invoices.index'],
            [$accountant, 'accountant.invoices.index'],
            [$studentUser, 'student.invoices.index'],
            [$parentUser, 'parent.invoices.index'],
        ] as [$user, $route]) {
            $this->actingAs($user)
                ->get(route($route))
                ->assertOk()
                ->assertSee($invoice->invoice_number);
        }
    }

    public function test_payment_and_invoice_show_routes_render_html_with_pdf_downloads(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'PdfAdmin');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'PdfStudent'));
        $invoice = $this->createInvoice($student);
        $payment = $this->createPayment($student);
        $payment->update(['invoice_id' => $invoice->id]);

        $this->actingAs($admin)
            ->get(route('payments.receipt.show', $payment))
            ->assertOk()
            ->assertHeader('content-type', 'text/html; charset=UTF-8')
            ->assertSee('Dashboard')
            ->assertSee(route('payments.receipt.download', $payment));

        $this->get(route('admin.invoices.show', $invoice))
            ->assertRedirect(route('invoices.receipt', $invoice));

        $this->get(route('invoices.receipt', $invoice))
            ->assertOk()
            ->assertHeader('content-type', 'text/html; charset=UTF-8')
            ->assertSee('Dashboard')
            ->assertSee(route('invoices.receipt.download', $invoice));

        $this->get(route('admin.payments.show', $payment))
            ->assertRedirect(route('payments.receipt.show', $payment));
    }

    public function test_admin_bulk_delete_keeps_invoices_referenced_by_payments(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'BulkAdmin');
        $student = $this->createStudent($this->createUser(UserRole::Student, 'BulkStudent'));
        $linkedInvoice = $this->createInvoice($student);
        $unlinkedInvoice = $this->createInvoice($student);
        $payment = $this->createPayment($student);
        $payment->update(['invoice_id' => $linkedInvoice->id]);

        $this->actingAs($admin)
            ->get(route('admin.invoices.index'))
            ->assertOk()
            ->assertSee('Select all on this page')
            ->assertSee('Delete Selected');

        $this->actingAs($admin)
            ->delete(route('admin.bulk-delete', ['resource' => 'invoices']), [
                'ids' => [$linkedInvoice->id, $unlinkedInvoice->id],
            ])
            ->assertRedirect(route('admin.invoices.index'))
            ->assertSessionHas('status', '1 record(s) deleted. 1 record(s) were kept because they are linked to other data or could not be deleted safely.');

        $this->assertDatabaseHas('invoices', ['id' => $linkedInvoice->id]);
        $this->assertDatabaseMissing('invoices', ['id' => $unlinkedInvoice->id]);
    }

    public function test_student_can_view_their_invoice_html_but_not_another_students(): void
    {
        $studentUser = $this->createUser(UserRole::Student, 'OwnInvoiceStudent');
        $student = $this->createStudent($studentUser);
        $invoice = $this->createInvoice($student);
        $otherStudent = $this->createStudent($this->createUser(UserRole::Student, 'OtherInvoiceStudent'));
        $otherInvoice = $this->createInvoice($otherStudent);

        $this->actingAs($studentUser)
            ->get(route('invoices.receipt', $invoice))
            ->assertOk()
            ->assertHeader('content-type', 'text/html; charset=UTF-8')
            ->assertSee(route('invoices.receipt.download', $invoice));

        $this->get(route('invoices.receipt', $otherInvoice))
            ->assertForbidden();
    }

    private function createUser(UserRole $role, string $suffix): User
    {
        return User::create([
            'first_name' => $suffix,
            'last_name' => 'User',
            'email' => strtolower($suffix).'@example.test',
            'password' => 'password',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }

    private function createStudent(User $user): Student
    {
        $year = AcademicYear::firstOrCreate([
            'name' => '2026-2027',
        ], [
            'status' => 'active',
            'start_date' => '2026-09-01',
            'end_date' => '2027-07-31',
            'is_current' => true,
        ]);

        return Student::create([
            'user_id' => $user->id,
            'student_no' => 'STU-'.strtoupper(str_replace(' ', '-', $user->first_name)),
            'first_name' => $user->first_name,
            'last_name' => 'Learner',
            'gender' => Gender::Male,
            'date_of_birth' => '2012-01-01',
            'place_of_birth' => '2012-01-01',
            'username' => strtolower(str_replace(' ', '-', $user->first_name)),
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
            'subtotal' => 150,
            'discount' => 24.50,
        ]);
    }

    private function createPayment(Student $student): Payment
    {
        return Payment::create([
            'student_id' => $student->id,
            'amount' => 50,
            'payment_date' => today(),
            'payment_method' => PaymentMethod::Cash,
            'status' => PaymentStatus::Completed,
            'description' => 'Test payment',
        ]);
    }
}
