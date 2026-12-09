<?php

namespace Tests\Feature;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase, CreatesSchoolData;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function payload($student, array $overrides = []): array
    {
        return array_merge([
            'student_id' => $student->id,
            'amount' => 100,
            'payment_type' => 'Tuition',
            'payment_date' => '2026-12-01',
            'payment_method' => 'Cash',
            'status' => 'Paid',
        ], $overrides);
    }

    public function test_invoice_number_is_generated_when_left_blank(): void
    {
        $student = $this->makeStudent();
        $accountant = $this->makeUser('accountant');

        $this->actingAs($accountant)
            ->post(route('payments.store'), $this->payload($student))
            ->assertRedirect(route('payments.index'));

        $this->actingAs($accountant)
            ->post(route('payments.store'), $this->payload($student))
            ->assertRedirect(route('payments.index'));

        $numbers = Payment::pluck('invoice_number');

        $this->assertCount(2, $numbers);
        $this->assertCount(2, $numbers->unique());
        $this->assertStringStartsWith('INV-', $numbers->first());
    }

    public function test_deleting_a_payment_is_a_soft_delete(): void
    {
        $student = $this->makeStudent();

        $payment = Payment::create([
            'invoice_number' => 'INV-TEST-0001',
            'student_id' => $student->id,
            'amount' => 50,
            'payment_type' => 'Tuition',
            'payment_date' => '2026-12-01',
            'payment_method' => 'Cash',
            'status' => 'Paid',
        ]);

        $this->actingAs($this->makeUser('accountant'))
            ->delete(route('payments.destroy', $payment))
            ->assertRedirect(route('payments.index'));

        $this->assertSoftDeleted($payment);
    }

    public function test_payment_report_works_on_the_current_database_driver(): void
    {
        $student = $this->makeStudent();

        Payment::create([
            'invoice_number' => 'INV-TEST-0002',
            'student_id' => $student->id,
            'amount' => 75,
            'payment_type' => 'Tuition',
            'payment_date' => '2026-12-01',
            'payment_method' => 'Cash',
            'status' => 'Paid',
        ]);

        $this->actingAs($this->makeUser('accountant'))
            ->get(route('reports.payments'))
            ->assertOk();
    }
}
