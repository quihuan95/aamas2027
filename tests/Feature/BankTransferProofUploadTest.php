<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BankTransferProofUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Mail::fake();
        $this->travelTo(now('Asia/Ho_Chi_Minh')->setDate(2026, 9, 26)->setTime(10, 0));
    }

    private function register(): Registration
    {
        $this->post(route('registration.payment.store'), [
            'title' => 'Dr.',
            'full_name' => 'Test User',
            'affiliation' => 'EAUT',
            'home_address' => 'Hanoi',
            'bank_name' => 'Test Bank',
            'swift_code' => 'TESTVNVX',
            'bank_account_number' => '123456789',
            'account_holder_name' => 'Test User',
            'country' => 'Vietnam',
            'phone' => '0900000000',
            'email' => 'Test@Example.com',
            'paper_id' => '101',
            'passport_number' => '001090012345',
            'passport' => UploadedFile::fake()->create('cccd.png', 200, 'image/png'),
            'dietary_requirement' => 'None',
            'participant_type' => 'delegate',
            'payment_method' => 'bank_transfer',
            'invoice_required' => '0',
            'certificate_required' => '0',
            'consent' => '1',
        ])->assertSessionHasNoErrors();

        return Registration::query()->sole();
    }

    private function png(): UploadedFile
    {
        return UploadedFile::fake()->create('receipt.png', 200, 'image/png');
    }

    public function test_registration_form_has_no_proof_upload(): void
    {
        $this->get(route('registration.payment.create'))
            ->assertOk()
            ->assertDontSee('name="bank_transfer_proof"', false);
    }

    public function test_result_screen_shows_upload_form_and_accepts_proof(): void
    {
        $registration = $this->register();
        $resultUrl = route('registration.payment.bank-transfer', $registration);

        $this->get($resultUrl)
            ->assertOk()
            ->assertSee($registration->registration_id)
            ->assertSee('name="bank_transfer_proof"', false);

        $this->from($resultUrl)
            ->post($registration->bankTransferProofUploadUrl(), ['bank_transfer_proof' => $this->png()])
            ->assertRedirect($resultUrl)
            ->assertSessionHas('success');

        $registration->refresh();
        $this->assertSame("registrations/{$registration->id}/bank_transfer_proof.png", $registration->bank_transfer_proof_path);
        Storage::disk('public')->assertExists($registration->bank_transfer_proof_path);
    }

    public function test_signed_link_does_not_expire(): void
    {
        $registration = $this->register();
        $url = $registration->bankTransferProofUploadUrl();

        $this->assertStringNotContainsString('expires=', $url);

        $this->travel(365)->days();
        $this->get($url)->assertOk();
    }

    public function test_uploading_again_replaces_old_proof(): void
    {
        $registration = $this->register();
        $url = $registration->bankTransferProofUploadUrl();

        $this->from($url)->post($url, ['bank_transfer_proof' => UploadedFile::fake()->create('a.pdf', 100, 'application/pdf')]);
        $oldPath = $registration->fresh()->bank_transfer_proof_path;

        $this->from($url)->post($url, ['bank_transfer_proof' => $this->png()])->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($registration->fresh()->bank_transfer_proof_path);
    }

    public function test_upload_requires_valid_signature(): void
    {
        $registration = $this->register();

        $this->get(route('registration.payment.proof', $registration))->assertForbidden();
        $this->post(route('registration.payment.proof.store', $registration), ['bank_transfer_proof' => $this->png()])
            ->assertForbidden();
    }

    public function test_upload_validates_file(): void
    {
        $url = $this->register()->bankTransferProofUploadUrl();

        $this->from($url)->post($url, [])
            ->assertSessionHasErrors(['bank_transfer_proof' => 'Please upload proof of bank transfer.']);
        $this->from($url)->post($url, ['bank_transfer_proof' => UploadedFile::fake()->create('a.docx', 100, 'application/msword')])
            ->assertSessionHasErrors('bank_transfer_proof');
        $this->from($url)->post($url, ['bank_transfer_proof' => UploadedFile::fake()->create('a.pdf', 5121, 'application/pdf')])
            ->assertSessionHasErrors('bank_transfer_proof');
    }

    public function test_paid_registration_cannot_upload(): void
    {
        $registration = $this->register();
        $registration->update(['status' => RegistrationStatus::Paid]);
        $url = $registration->bankTransferProofUploadUrl();

        $this->from($url)->post($url, ['bank_transfer_proof' => $this->png()])->assertSessionHas('error');
        $this->assertNull($registration->fresh()->bank_transfer_proof_path);
    }

    public function test_lookup_by_registration_id_and_email_redirects_to_upload_page(): void
    {
        $registration = $this->register();

        $this->get(route('registration.payment.proof.find'))->assertOk();

        $this->post(route('registration.payment.proof.lookup'), [
            'registration_id' => ' '.$registration->registration_id.' ',
            'email' => 'test@example.com',
        ])->assertRedirect($registration->bankTransferProofUploadUrl());
    }

    public function test_lookup_rejects_wrong_email(): void
    {
        $registration = $this->register();

        $this->from(route('registration.payment.proof.find'))
            ->post(route('registration.payment.proof.lookup'), [
                'registration_id' => $registration->registration_id,
                'email' => 'someone-else@example.com',
            ])
            ->assertRedirect(route('registration.payment.proof.find'))
            ->assertSessionHasErrors('registration_id');
    }

    public function test_confirmation_email_contains_upload_links(): void
    {
        $registration = $this->register();

        $html = view('emails.registration-confirmation', ['registration' => $registration])->render();

        $this->assertStringContainsString(e($registration->bankTransferProofUploadUrl()), $html);
        $this->assertStringContainsString(route('registration.payment.proof.find'), $html);
    }

    public function test_admin_view_shows_proof_upload_link(): void
    {
        $registration = $this->register();

        $this->actingAs(User::factory()->create())
            ->get('/admin/registrations/'.$registration->txn_ref)
            ->assertOk()
            ->assertSee('Proof upload link');
    }

    public function test_admin_shows_citizen_id_or_passport_in_list_view_and_edit(): void
    {
        $registration = $this->register();
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/registrations')
            ->assertOk()
            ->assertSee('Citizen ID / Passport')
            ->assertSee('001090012345');

        $this->actingAs($admin)->get('/admin/registrations/'.$registration->txn_ref)
            ->assertOk()
            ->assertSee('Citizen ID / Passport number')
            ->assertSee('001090012345');

        $this->actingAs($admin)->get('/admin/registrations/'.$registration->txn_ref.'/edit')
            ->assertOk()
            ->assertSee('Citizen ID / Passport number')
            ->assertSee('Citizen ID / Passport file');
    }
}
