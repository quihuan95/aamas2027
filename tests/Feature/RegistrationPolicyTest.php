<?php

namespace Tests\Feature;

use App\Support\RegistrationPricing;
use App\Support\PaperCoverage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RegistrationPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_package_recommender_is_only_on_step_three_and_institutional_email_is_reviewed(): void
    {
        $this->get(route('registration.start'))->assertOk()->assertDontSee('data-package-recommender', false);
        $email = 'verified@example.org';
        $this->withSession(['delegate_email' => $email])->post(route('delegate.save'), [
            'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'affiliation' => 'Example University', 'country' => 'VN',
        ])->assertSessionHasNoErrors();
        $this->get(route('draft.edit', 3))->assertOk()->assertSee('data-package-recommender', false);
        $this->get(route('draft.edit', 5))->assertOk()->assertDontSee('name="doctoral_consortium"', false);
        $this->post(route('draft.save', 3), [
            'category' => 'Local / LMIC', 'proof_method' => 'institutional_email', 'proof_email' => 'other@example.org',
        ])->assertSessionHasNoErrors();
        $draft = DB::table('delegate_draft_steps')->where(['email' => $email, 'step' => 3])->value('payload');
        $proof = json_decode(Crypt::decryptString($draft), true);
        $this->assertSame($email, $proof['proof_email']);
        $this->assertSame('pending', $proof['proof_status']);
    }

    public function test_visa_letter_before_payment_requires_an_admin_approval(): void
    {
        $email = 'author@example.org';
        DB::table('delegate_profiles')->insert([
            'email' => $email, 'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'affiliation' => 'Example University', 'country' => 'VN', 'position' => '',
        ]);
        DB::table('delegate_draft_steps')->insert([
            'email' => $email, 'step' => 7, 'payload' => Crypt::encryptString('{"visa":true,"before_payment":true}'),
        ]);

        $visaStaff = \App\Models\User::factory()->create();
        $visaStaff->forceFill(['staff_role' => 'visa'])->save();
        $this->actingAs($visaStaff);
        \Livewire\Livewire::test(\App\Filament\Pages\Visa::class)->set('email', $email)
            ->call('prepare')->assertHasErrors('email');
        $this->assertDatabaseCount('delegate_visa_letters', 0);

        $admin = \App\Models\User::factory()->create();
        $admin->forceFill(['staff_role' => 'admin'])->save();
        $this->actingAs($admin);
        \Livewire\Livewire::test(\App\Filament\Pages\Visa::class)->set('email', $email)
            ->call('approveBeforePayment')->assertHasNoErrors();
        $this->assertDatabaseHas('delegate_visa_letters', ['email' => $email, 'prepayment_approved_by' => $admin->id, 'path' => '']);
        $this->get(route('visa.verify', DB::table('delegate_visa_letters')->value('verification')))->assertNotFound();
    }

    public function test_bank_notice_includes_vietqr_proforma_link_and_locked_price_expiry(): void
    {
        $deadline = now()->addDays(10);
        $id = DB::table('delegate_charges')->insertGetId([
            'email' => 'notice@example.org', 'invoice_ref' => 'AAMAS27-000042', 'amount_vnd' => 123000,
            'transfer_hold_until' => $deadline,
            'invoice_snapshot' => Crypt::encryptString(json_encode([
                'billing' => ['payment_method' => 'Domestic bank transfer'], 'vietqr' => 'https://example.org/qr.png',
            ])),
        ]);
        $body = null;
        Event::listen(MessageSent::class, function (MessageSent $event) use (&$body) {
            $body = $event->message->getHtmlBody();
        });

        \App\Mail\RegistrationNotices::bankOrder($id, 'vi');

        $this->assertStringContainsString('https://example.org/qr.png', $body);
        $this->assertStringContainsString('invoice='.$id, $body);
        $this->assertStringContainsString($deadline->copy()->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i'), $body);
        $this->assertStringContainsString('123,000 VND', $body);
    }

    public function test_paper_coverage_types_distinguish_required_papers_from_workshops(): void
    {
        foreach ([['main', 'full'], ['main', 'extended abstract'], ['demo', 'demo'], ['main', 'Blue Sky'], ['JAAMAS', 'JAAMAS']] as [$track, $type]) {
            $this->assertTrue(PaperCoverage::isRequired((object) ['track' => $track, 'paper_type' => $type]));
        }
        $this->assertFalse(PaperCoverage::isRequired((object) ['track' => 'workshop', 'paper_type' => 'full']));
    }

    public function test_preview_preserves_draft_without_creating_a_payment(): void
    {
        config(['aamas.payments_enabled' => false]);
        $email = 'preview@example.org';
        $this->withSession(['delegate_email' => $email])->post(route('delegate.save'), [
            'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'affiliation' => 'Example University', 'country' => 'VN',
        ])->assertSessionHasNoErrors();

        $this->from(route('draft.edit', 8))->post(route('draft.save', 8), [
            'buyer' => 'Example University', 'address' => 'Hanoi', 'billing_email' => $email,
            'payment_method' => 'International card', 'action' => 'checkout',
        ])->assertSessionHasErrors('checkout');

        $this->assertDatabaseHas('delegate_draft_steps', ['email' => $email, 'step' => 8]);
        $this->assertDatabaseCount('delegate_charges', 0);
        $this->get(route('draft.edit', 8))->assertOk()->assertDontSee('value="checkout"', false);
    }

    public function test_expired_transfer_releases_paper_but_settled_transfer_keeps_it(): void
    {
        foreach (['expired' => null, 'paid' => now()->subDays(8)] as $reference => $paidAt) {
            $id = DB::table('delegate_charges')->insertGetId([
                'email' => "$reference@example.org", 'invoice_ref' => $reference, 'amount_vnd' => 100,
                'paid_at' => $paidAt, 'transfer_hold_until' => now()->subDay(), 'created_at' => now()->subDays(11),
            ]);
            DB::table('accepted_papers')->insert([
                'paper_id' => $reference, 'title' => $reference, 'track' => 'main', 'paper_type' => 'full',
                'registered_by_email' => "$reference@example.org", 'coverage_charge_id' => $id,
            ]);
        }

        RegistrationPricing::releaseExpiredPaperHolds();

        $this->assertDatabaseHas('accepted_papers', ['paper_id' => 'expired', 'registered_by_email' => null, 'coverage_charge_id' => null]);
        $this->assertDatabaseHas('accepted_papers', ['paper_id' => 'paid', 'registered_by_email' => 'paid@example.org']);
    }

    public function test_change_requests_require_the_owner_and_protect_the_only_paper_registration(): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2027-02-01'));
        $owner = 'owner@example.org';
        $charge = DB::table('delegate_charges')->insertGetId([
            'email' => $owner, 'invoice_ref' => 'AAMAS27-001234', 'amount_vnd' => 100,
            'paid_at' => now(), 'invoice_snapshot' => Crypt::encryptString(json_encode(['papers' => ['AA-42']])),
        ]);
        DB::table('accepted_papers')->insert([
            'paper_id' => 'AA-42', 'title' => 'Paper', 'track' => 'main', 'paper_type' => 'full',
            'registered_by_email' => $owner, 'coverage_charge_id' => $charge,
        ]);

        $url = route('delegate.changes.store', $charge);
        $this->withSession(['delegate_email' => 'other@example.org'])
            ->post($url, ['kind' => 'upgrade', 'details' => 'Add another workshop day'])->assertNotFound();
        $this->withSession(['delegate_email' => $owner])
            ->post($url, ['kind' => 'cancel', 'details' => 'Cannot attend'])->assertSessionHasErrors('kind');
        $request = ['kind' => 'upgrade', 'details' => 'Add another workshop day'];
        $this->post($url, $request)->assertSessionHasNoErrors()->assertRedirect(route('delegate.account', ['lang' => 'en']));
        $this->post($url, $request)->assertSessionHasErrors('kind');
        $this->assertDatabaseCount('registration_change_requests', 1);
        $this->assertSame($request['details'], Crypt::decryptString(DB::table('registration_change_requests')->value('details')));
    }
}
