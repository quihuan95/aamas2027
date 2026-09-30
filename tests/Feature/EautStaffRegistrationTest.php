<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EautStaffRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');
        $this->travelTo(now('Asia/Ho_Chi_Minh')->setDate(2026, 9, 28)->setTime(10, 0));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'passport_number' => '001090012345',
            'passport' => UploadedFile::fake()->create('cccd.jpg', 200, 'image/jpeg'),
            'title' => 'Dr.',
            'full_name' => 'Staff User',
            'affiliation' => 'EAUT',
            'home_address' => 'Hanoi',
            'bank_name' => 'Test Bank',
            'swift_code' => 'TESTVNVX',
            'bank_account_number' => '123456789',
            'account_holder_name' => 'Staff User',
            'country' => 'Vietnam',
            'phone' => '0900000000',
            'email' => 'staff@eaut.edu.vn',
            'paper_id' => '42',
            'dietary_requirement' => 'None',
            'participant_type' => 'eaut_staff',
            'staff_code' => 'ICDSAIA2026 - EAUT - 2026',
            'payment_method' => 'bank_transfer',
            'invoice_required' => '0',
            'certificate_required' => '0',
            'consent' => '1',
        ], $overrides);
    }

    public function test_form_and_fees_page_list_eaut_staff_as_free(): void
    {
        $this->get(route('registration.payment.create'))
            ->assertOk()
            ->assertSee('EAUT Staffs (Staff code required)')
            ->assertSee('name="staff_code"', false);

        $this->get(route('registration.fees'))
            ->assertOk()
            ->assertSee('EAUT Staffs (Staff code required)')
            ->assertSee('Free');
    }

    public function test_verify_endpoint_checks_code(): void
    {
        $url = route('registration.payment.verify-staff-code');

        $this->postJson($url, ['staff_code' => 'ICDSAIA2026 - EAUT - 2026'])->assertOk()->assertJson(['valid' => true]);
        $this->postJson($url, ['staff_code' => ' icdsaia2026-eaut-2026 '])->assertOk()->assertJson(['valid' => true]);
        $this->postJson($url, ['staff_code' => 'EAUT-STAFF'])->assertOk()->assertJson(['valid' => false]);
        $this->postJson($url, ['staff_code' => 'ICDSAIA2026 - EAUT - 2025'])->assertOk()->assertJson(['valid' => false]);
        $this->postJson($url, [])->assertUnprocessable();
    }

    public function test_valid_code_creates_free_paid_registration(): void
    {
        $this->post(route('registration.payment.store'), $this->payload())->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();

        $this->assertSame('eaut_staff', $registration->participant_type);
        $this->assertSame('42', $registration->paper_id);
        $this->assertEquals(0, $registration->amount_usd);
        $this->assertSame(0, (int) $registration->amount_vnd);
        $this->assertSame(RegistrationStatus::Paid, $registration->status);
        $this->assertNotNull($registration->paid_at);

        $this->get(route('registration.payment.bank-transfer', $registration))
            ->assertOk()
            ->assertSee('No payment is required.')
            ->assertDontSee('Please transfer the conference fee')
            ->assertDontSee('name="bank_transfer_proof"', false);
    }

    public function test_free_registration_needs_no_payment_method_and_has_no_proof_step(): void
    {
        $payload = $this->payload();
        unset($payload['payment_method']);

        $this->post(route('registration.payment.store'), $payload)->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertSame(RegistrationStatus::Paid, $registration->status);

        $this->get($registration->bankTransferProofUploadUrl())->assertNotFound();
        $this->post($registration->bankTransferProofUploadUrl())->assertNotFound();

        $this->post(route('registration.payment.proof.lookup'), [
            'registration_id' => $registration->registration_id,
            'email' => $registration->email,
        ])->assertSessionHasErrors('registration_id');

        $this->get(route('registration.payment.status', $registration))
            ->assertOk()
            ->assertSee('No payment is required for this registration.')
            ->assertDontSee('Payment type');

        $html = (new \App\Mail\RegistrationConfirmationMail($registration))->render();
        $this->assertStringContainsString('No payment is required', $html);
        $this->assertStringNotContainsString('Upload proof of payment', $html);
        $this->assertStringNotContainsString('Payment type', $html);
    }

    public function test_eaut_staff_never_requires_invoice(): void
    {
        $this->post(route('registration.payment.store'), $this->payload([
            'invoice_required' => '1',
            'invoice_name' => 'Should be ignored',
        ]))->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertFalse((bool) $registration->invoice_required);
        $this->assertNull($registration->invoice_name);

        $this->get(route('registration.payment.status', $registration))
            ->assertOk()
            ->assertDontSee('>Invoice<', false);
    }

    public function test_paper_id_is_required_and_shown(): void
    {
        $this->get(route('registration.payment.create'))->assertOk()
            ->assertSeeInOrder(['name="email"', 'name="paper_id"', 'name="dietary_requirement"'], false);

        $this->post(route('registration.payment.store'), $this->payload(['paper_id' => '']))
            ->assertSessionHasErrors('paper_id');

        $this->post(route('registration.payment.store'), $this->payload(['paper_id' => ' 157 ']))
            ->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertSame('157', $registration->paper_id);

        $this->get(route('registration.payment.status', $registration))->assertSee('Paper ID')->assertSee('157');
        $this->assertStringContainsString('Paper ID', (new \App\Mail\RegistrationConfirmationMail($registration))->render());
    }

    public function test_bank_transfer_reference_uses_paper_id(): void
    {
        $this->post(route('registration.payment.store'), $this->payload([
            'participant_type' => 'delegate',
            'paper_id' => '157',
        ]))->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertSame('Dr. Staff User – 157 – ICDSAIA 2026', $registration->bankTransferReference());

        $this->get(route('registration.payment.bank-transfer', $registration))
            ->assertSee('Dr. Staff User – 157 – ICDSAIA 2026');

        $registration->paper_id = null;
        $this->assertSame("Dr. Staff User – {$registration->registration_id} – ICDSAIA 2026", $registration->bankTransferReference());
    }

    public function test_citizen_id_or_passport_is_required_for_everyone(): void
    {
        $this->get(route('registration.payment.create'))->assertOk()
            ->assertSee('Citizen ID (CCCD) / Passport Number *')
            ->assertSee('Upload your Citizen ID (CCCD) / Passport *');

        $this->post(route('registration.payment.store'), $this->payload(['passport_number' => '']))
            ->assertSessionHasErrors('passport_number');

        $payload = $this->payload();
        unset($payload['passport']);
        $this->post(route('registration.payment.store'), $payload)->assertSessionHasErrors('passport');

        $this->post(route('registration.payment.store'), $this->payload([
            'passport' => UploadedFile::fake()->create('id.docx', 10, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ]))->assertSessionHasErrors('passport');

        $this->assertSame(0, Registration::query()->count());

        $this->post(route('registration.payment.store'), $this->payload())->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertSame('001090012345', $registration->passport_number);
        $this->assertSame("registrations/{$registration->id}/passport.jpg", $registration->passport_path);
        Storage::disk('public')->assertExists($registration->passport_path);
    }

    public function test_missing_or_invalid_code_is_rejected(): void
    {
        $this->post(route('registration.payment.store'), $this->payload(['staff_code' => '']))
            ->assertSessionHasErrors('staff_code');

        $this->post(route('registration.payment.store'), $this->payload(['staff_code' => 'NOPE']))
            ->assertSessionHasErrors('staff_code');

        $this->assertSame(0, Registration::query()->count());
    }

    public function test_other_types_ignore_staff_code(): void
    {
        $this->post(route('registration.payment.store'), $this->payload([
            'participant_type' => 'delegate',
            'staff_code' => '',
        ]))->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertSame(RegistrationStatus::Pending, $registration->status);
        $this->assertEquals(250, $registration->amount_usd);
    }
}
