<?php

namespace Tests\Feature;

use App\Filament\Pages\Payments;
use App\Models\User;
use App\Support\RegistrationPricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationPaymentSandboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_onepay_fee_is_six_percent_of_a_live_card_quote(): void
    {
        $base = ['rows' => [['Registration', 1, 100, 100]], 'total' => 100];
        $card = RegistrationPricing::withOnepayFee($base, 'International card');

        $this->assertSame(106.0, $card['total']);
        $this->assertSame(['OnePay platform fee (6%)', 1, 6.0, 6.0], $card['rows'][1]);
        $this->assertSame($base, RegistrationPricing::withOnepayFee($base, 'Domestic bank transfer'));
    }

    public function test_card_charge_uses_the_fixed_sandbox_price_and_mtf_gateway(): void
    {
        config([
            'aamas.payment_test_usd' => '0.10',
            'onepay.endpoint' => 'https://mtf.onepay.vn/paygate/vpcpay.op',
            'onepay.merchant' => 'TEST',
            'onepay.access_code' => 'test-code',
            'onepay.secret' => bin2hex(random_bytes(16)),
        ]);
        $email = 'card@example.org';
        $this->completeRegistration($email);
        $response = $this->post(route('draft.save', 8), $this->billing($email, 'International card'))->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertSame('mtf.onepay.vn', parse_url($location, PHP_URL_HOST));
        parse_str(parse_url($location, PHP_URL_QUERY), $gateway);
        $this->assertSame('250000', $gateway['vpc_Amount']);
        $charge = DB::table('delegate_charges')->first();
        $this->assertSame(2500, (int) $charge->amount_vnd);
        $this->assertTrue(json_decode(Crypt::decryptString($charge->invoice_snapshot), true)['test_mode']);

        config(['onepay.endpoint' => 'https://onepay.vn/paygate/vpcpay.op']);
        $this->post(route('onepay.start', $charge->id))->assertStatus(503);
    }

    public function test_individual_and_group_can_simulate_transfers_without_bank_details(): void
    {
        config(['aamas.payment_test_usd' => '0.10']);
        $email = 'payer@example.org';
        $this->completeRegistration($email);
        $this->post(route('draft.save', 8), $this->billing($email, 'Domestic bank transfer'))->assertSessionHasNoErrors();

        $members = [
            ['email' => 'member1@example.org', 'name' => 'Member One', 'category' => 'Regular', 'package' => 'Main'],
            ['email' => 'member2@example.org', 'name' => 'Member Two', 'category' => 'Regular', 'package' => 'Main'],
        ];
        $this->post(route('group.save'), $this->billing($email, 'International bank transfer') + ['members' => $members])
            ->assertSessionHasNoErrors();

        $charges = DB::table('delegate_charges')->orderBy('id')->get();
        $this->assertEquals([2500, 2500], $charges->pluck('amount_vnd')->all());
        $this->get(route('delegate.invoice', $charges->first()->id))->assertOk()->assertSeeText('Simulated bank transfer.');

        $staff = User::factory()->create();
        $staff->forceFill(['staff_role' => 'finance'])->save();
        $this->actingAs($staff);
        foreach ($charges as $charge) {
            Livewire::test(Payments::class)->call('reconcile', $charge->id)->assertHasNoErrors();
        }
        $this->assertSame(2, DB::table('delegate_charges')->whereNotNull('paid_at')->count());
        $this->get(route('delegate.receipt', $charges->first()->id))->assertOk()->assertSeeText('TEST receipt');
    }

    public function test_group_card_checkout_redirects_to_onepay(): void
    {
        config([
            'aamas.payment_test_usd' => '0.10',
            'onepay.endpoint' => 'https://mtf.onepay.vn/paygate/vpcpay.op',
            'onepay.merchant' => 'TEST',
            'onepay.access_code' => 'test-code',
            'onepay.secret' => bin2hex(random_bytes(16)),
        ]);
        $payer = 'group-payer@example.org';
        $this->withSession(['delegate_email' => $payer]);
        $response = $this->post(route('group.save'), $this->billing($payer, 'International card') + [
            'members' => [['email' => 'member@example.org', 'name' => 'Member', 'category' => 'Regular', 'package' => 'Main']],
        ])->assertRedirect();

        $location = $response->headers->get('Location');
        $this->assertSame('mtf.onepay.vn', parse_url($location, PHP_URL_HOST));
        parse_str(parse_url($location, PHP_URL_QUERY), $gateway);
        $this->assertSame('250000', $gateway['vpc_Amount']);
        $this->assertDatabaseCount('onepay_attempts', 1);
    }

    private function completeRegistration(string $email): void
    {
        $this->withSession(['delegate_email' => $email])->post(route('delegate.save'), [
            'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'affiliation' => 'Example University', 'country' => 'VN',
        ])->assertSessionHasNoErrors();
        $this->post(route('draft.save', 3), ['category' => 'Regular'])->assertSessionHasNoErrors();
        $this->post(route('draft.save', 5), ['package' => 'Main'])->assertSessionHasNoErrors();
        $this->post(route('draft.save', 7), ['conduct' => 1, 'terms' => 1, 'privacy' => 1])->assertSessionHasNoErrors();
    }

    private function billing(string $email, string $method): array
    {
        return [
            'buyer' => 'Test Buyer', 'address' => 'Hanoi', 'billing_email' => $email,
            'payment_method' => $method, 'action' => 'checkout',
        ];
    }
}
