<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\Term;
use App\Http\Controllers\InvoiceController;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Services\InvoiceNotificationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class InvoicePaymentStatusTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');

        Schema::create('invoices', function (Blueprint $table): void {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->string('term');
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('paid_by_user_id')->nullable();
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->string('payment_method')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('pending');
            $table->string('reference')->unique();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->text('gateway_response')->nullable();
            $table->string('channel')->nullable();
            $table->string('gateway')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');

        parent::tearDown();
    }

    public function test_new_invoices_are_pending_even_if_the_request_submits_another_status(): void
    {
        $invoiceNotifications = Mockery::mock(InvoiceNotificationService::class);
        $invoiceNotifications->shouldReceive('notifyCreated')->once();
        $this->app->instance(InvoiceNotificationService::class, $invoiceNotifications);

        $request = Mockery::mock(InvoiceRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'student_id' => 10,
            'academic_year_id' => 20,
            'term' => Term::FirstTerm->value,
            'invoice_date' => today()->toDateString(),
            'due_date' => today()->addMonth()->toDateString(),
            'subtotal' => '125.50',
            'discount' => '0.00',
            'status' => InvoiceStatus::Paid->value,
        ]);

        app(InvoiceController::class)->store($request);

        $this->assertSame(InvoiceStatus::Pending, Invoice::query()->firstOrFail()->status);
    }

    public function test_only_completed_payments_change_invoice_status(): void
    {
        $invoice = $this->createInvoice();

        $this->createPayment($invoice, '100.00', PaymentStatus::Pending);
        $this->assertSame(InvoiceStatus::Pending, $invoice->refreshPaymentStatus()->status);

        $this->createPayment($invoice, '50.00', PaymentStatus::Completed);
        $this->assertSame(
            InvoiceStatus::PartiallyPaid,
            $invoice->refreshPaymentStatus()->status
        );

        $this->createPayment($invoice, '75.50', PaymentStatus::Completed);
        $this->assertSame(InvoiceStatus::Paid, $invoice->refreshPaymentStatus()->status);
        $this->assertEquals(
            125.5,
            (float) Invoice::query()
                ->withSum('completedPayments as amount_paid', 'amount')
                ->findOrFail($invoice->id)
                ->amount_paid
        );
    }

    private function createInvoice(): Invoice
    {
        return Invoice::create([
            'student_id' => 10,
            'academic_year_id' => 20,
            'term' => Term::FirstTerm,
            'invoice_date' => today(),
            'due_date' => today()->addMonth(),
            'subtotal' => '125.50',
            'discount' => '0.00',
        ]);
    }

    private function createPayment(
        Invoice $invoice,
        string $amount,
        PaymentStatus $status
    ): void {
        DB::table('payments')->insert([
            'student_id' => $invoice->student_id,
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'payment_date' => today(),
            'payment_method' => PaymentMethod::Cash->value,
            'status' => $status->value,
            'reference' => (string) \Illuminate\Support\Str::uuid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
