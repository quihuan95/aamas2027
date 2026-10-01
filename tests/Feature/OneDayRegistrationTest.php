<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OneDayRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['registration.test_fees.enabled' => false]);
        Mail::fake();
        Storage::fake('public');
        $this->travelTo(now('Asia/Ho_Chi_Minh')->setDate(2026, 10, 1)->setTime(10, 0));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Mr.',
            'full_name' => 'Onsite Guest',
            'affiliation' => 'EAUT',
            'home_address' => 'Hanoi',
            'bank_name' => 'Test Bank',
            'swift_code' => 'TESTVNVX',
            'bank_account_number' => '123456789',
            'account_holder_name' => 'Onsite Guest',
            'country' => 'Vietnam',
            'passport_number' => '001090012345',
            'passport' => UploadedFile::fake()->image('cccd.jpg'),
            'phone' => '0900000000',
            'email' => 'guest@example.com',
            'paper_id' => 'N/A',
            'dietary_requirement' => 'Vegetarian',
            'participant_type' => 'one_day',
            'payment_method' => 'bank_transfer',
            'invoice_required' => '0',
            'certificate_required' => '0',
            'consent' => '1',
        ], $overrides);
    }

    public function test_fees_page_and_form_offer_one_day_registration(): void
    {
        $this->get(route('registration.fees'))
            ->assertOk()
            ->assertSee('One-Day Participants (USD 30 per day)')
            ->assertSee('by <strong>15 October 2026</strong>', false)
            ->assertDontSee('paid directly at the conference venue');

        $this->get(route('registration.payment.create'))
            ->assertOk()
            ->assertSee('value="one_day"', false);
    }

    public function test_one_day_participant_registers_and_pays_30_usd_by_bank_transfer(): void
    {
        $this->post(route('registration.payment.store'), $this->payload())->assertRedirect();

        $registration = Registration::query()->sole();

        $this->assertSame('one_day', $registration->participant_type);
        $this->assertSame('One-Day Participants (USD 30 per day)', $registration->participantTypeLabel());
        $this->assertEquals(30, $registration->payableUsd());
        $this->assertEquals(795000, $registration->amount_vnd);
        $this->assertSame(RegistrationStatus::Pending, $registration->status);
        $this->assertFalse($registration->isFree());
        $this->assertSame('Vegetarian', $registration->dietary_requirement);
        $this->assertNotNull($registration->passport_path);
    }

    public function test_one_day_participant_must_fill_the_same_required_fields(): void
    {
        $this->post(route('registration.payment.store'), $this->payload([
            'paper_id' => '',
            'passport' => null,
            'payment_method' => '',
        ]))->assertSessionHasErrors(['paper_id', 'passport', 'payment_method']);

        $this->assertSame(0, Registration::query()->count());
    }
}
