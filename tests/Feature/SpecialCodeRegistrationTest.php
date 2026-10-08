<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SpecialCodeRegistrationTest extends TestCase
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
            'passport_number' => '001090099999',
            'passport' => UploadedFile::fake()->create('passport.jpg', 200, 'image/jpeg'),
            'title' => 'Prof.',
            'full_name' => 'Special Guest',
            'affiliation' => 'Partner University',
            'home_address' => 'Tokyo, Japan',
            'bank_name' => 'Tokyo Bank',
            'swift_code' => 'TOKYJPJT',
            'bank_account_number' => '987654321',
            'account_holder_name' => 'Special Guest',
            'country' => 'Japan',
            'phone' => '+81 90 1234 5678',
            'email' => 'guest@example.com',
            'paper_id' => '999',
            'dietary_requirement' => 'None',
            'participant_type' => 'delegate',
            'promo_code' => 'ICDSAIA2026 - SPECIAL - 2026',
            'invoice_required' => '0',
            'certificate_required' => '0',
            'consent' => '1',
        ], $overrides);
    }

    public function test_verify_promo_code_endpoint(): void
    {
        $url = route('registration.payment.verify-promo-code');

        $this->postJson($url, ['promo_code' => 'ICDSAIA2026 - SPECIAL - 2026'])
            ->assertOk()
            ->assertJson(['valid' => true, 'is_free' => true]);

        $this->postJson($url, ['promo_code' => 'icdsaia2026-special-2026'])
            ->assertOk()
            ->assertJson(['valid' => true, 'is_free' => true]);

        $this->postJson($url, ['promo_code' => ' INVALID_CODE '])
            ->assertOk()
            ->assertJson(['valid' => false]);
    }

    public function test_delegate_with_special_code_is_100_percent_free(): void
    {
        $this->post(route('registration.payment.store'), $this->payload([
            'participant_type' => 'delegate',
            'promo_code' => 'ICDSAIA2026 - SPECIAL - 2026',
        ]))->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();

        $this->assertSame('delegate', $registration->participant_type);
        $this->assertSame('ICDSAIA2026 - SPECIAL - 2026', $registration->promo_code);
        $this->assertEquals(0, $registration->amount_usd);
        $this->assertSame(0, (int) $registration->amount_vnd);
        $this->assertSame(RegistrationStatus::Paid, $registration->status);
        $this->assertNotNull($registration->paid_at);
        $this->assertTrue($registration->isFree());
    }

    public function test_industry_and_student_and_oneday_with_special_code_are_all_free(): void
    {
        foreach (['industry', 'student', 'one_day'] as $type) {
            $payload = $this->payload([
                'email' => "user_{$type}@example.com",
                'participant_type' => $type,
                'promo_code' => 'ICDSAIA2026-SPECIAL-2026',
            ]);

            if ($type === 'student') {
                $payload['student_proof'] = UploadedFile::fake()->create('student_card.png', 150, 'image/png');
            }

            $this->post(route('registration.payment.store'), $payload)->assertSessionHasNoErrors();

            $reg = Registration::query()->where('email', "user_{$type}@example.com")->firstOrFail();
            $this->assertSame(0, (int) $reg->amount_usd);
            $this->assertSame(0, (int) $reg->amount_vnd);
            $this->assertSame(RegistrationStatus::Paid, $reg->status);
            $this->assertTrue($reg->isFree());
        }
    }

    public function test_special_code_does_not_require_payment_method(): void
    {
        $payload = $this->payload([
            'promo_code' => 'ICDSAIA2026 - SPECIAL - 2026',
        ]);
        unset($payload['payment_method']);

        $this->post(route('registration.payment.store'), $payload)->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertSame(RegistrationStatus::Paid, $registration->status);
    }

    public function test_special_code_ignores_invoice_requirement(): void
    {
        $this->post(route('registration.payment.store'), $this->payload([
            'promo_code' => 'ICDSAIA2026 - SPECIAL - 2026',
            'invoice_required' => '1',
            'invoice_name' => 'Company LLC',
        ]))->assertSessionHasNoErrors();

        $registration = Registration::query()->sole();
        $this->assertFalse((bool) $registration->invoice_required);
        $this->assertNull($registration->invoice_name);
    }

    public function test_invalid_promo_code_is_rejected(): void
    {
        $this->post(route('registration.payment.store'), $this->payload([
            'promo_code' => 'WRONG_CODE_XYZ',
        ]))->assertSessionHasErrors('promo_code');

        $this->assertSame(0, Registration::query()->count());
    }
}
