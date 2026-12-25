<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RegistrationFlowFixTest extends TestCase
{
    use RefreshDatabase;

    public function test_papers_precede_category_and_code_errors_identify_the_field(): void
    {
        $email = 'flow@example.org';
        $this->withSession(['delegate_email' => $email])->post(route('delegate.save'), [
            'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'affiliation' => 'University', 'country' => 'VN',
        ])->assertRedirect(route('draft.edit', ['step' => 4, 'lang' => 'en']));

        $this->get(route('draft.edit', 4))->assertOk()->assertSeeText('Step 3 · Papers');
        $this->post(route('draft.save', 4), ['author' => 0])
            ->assertRedirect(route('draft.edit', ['step' => 3, 'lang' => 'en']));
        $this->get(route('draft.edit', 3))->assertOk()->assertSeeText('Step 4 · Registration category');

        $this->from(route('draft.edit', 3))->post(route('draft.save', 3), [
            'category' => 'Invited/Scholarship', 'invitation_code' => 'WRONG', 'discount_code' => 'BAD',
        ])->assertSessionHasErrors(['invitation_code', 'discount_code']);
        $this->get(route('draft.edit', 3))->assertOk()
            ->assertSeeText('Please check these fields:')
            ->assertSeeText('Invitation code:')
            ->assertSeeText('Scholarship or discount code:')
            ->assertSeeText('Unrecognised code.');
    }

    public function test_first_billing_draft_sends_one_status_email(): void
    {
        $recipients = [];
        config(['mail.always_cc' => 'organiser@example.org', 'mail.always_bcc' => 'archive@example.org']);
        Event::listen(MessageSent::class, function (MessageSent $event) use (&$recipients) {
            $message = $event->message;
            $recipients[] = [
                $message->getTo()[0]->getAddress(),
                $message->getCc()[0]->getAddress(),
                $message->getBcc()[0]->getAddress(),
            ];
        });
        $email = 'draft@example.org';
        $this->withSession(['delegate_email' => $email])->post(route('delegate.save'), [
            'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'affiliation' => 'University', 'country' => 'VN',
        ])->assertSessionHasNoErrors();
        $billing = ['buyer' => 'University', 'address' => 'Hanoi', 'billing_email' => $email,
            'payment_method' => 'International card'];
        $this->post(route('draft.save', 8), $billing)->assertSessionHasNoErrors();
        $this->post(route('draft.save', 8), $billing)->assertSessionHasNoErrors();
        $this->assertSame([[$email, 'organiser@example.org', 'archive@example.org']], $recipients);
    }

    public function test_payer_can_create_group_without_personal_profile_and_get_order_email(): void
    {
        $recipients = [];
        Event::listen(MessageSent::class, function (MessageSent $event) use (&$recipients) {
            $recipients[] = $event->message->getTo()[0]->getAddress();
        });
        config(['aamas.payment_test_usd' => '0.10']);
        config(['onepay.merchant' => null]);
        $payer = 'payer@example.org';
        $this->withSession(['delegate_email' => $payer]);
        $this->get(route('group.show'))->assertOk()->assertSeeText('Group registration');
        $order = [
            'members' => [['email' => 'member@example.org', 'name' => 'Member', 'category' => 'Regular', 'package' => 'Main']],
            'buyer' => 'Example', 'address' => 'Hanoi', 'billing_email' => $payer,
            'payment_method' => 'International card', 'action' => 'checkout',
        ];
        $this->post(route('group.save'), $order)->assertSessionHasNoErrors()
            ->assertRedirect(route('delegate.account', ['lang' => 'en']));
        $this->post(route('group.save'), $order)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('registration_group_members', 1);
        $this->assertDatabaseCount('delegate_charges', 1);
        $this->assertDatabaseHas('delegate_charges', ['email' => $payer, 'amount_vnd' => 2500]);
        $this->assertEqualsCanonicalizing([$payer, 'member@example.org'], $recipients);

        $charge = DB::table('delegate_charges')->value('id');
        $this->post(route('delegate.resend-email', $charge))->assertRedirect(route('delegate.account', ['lang'=>'en']));
        $this->assertSame($payer, end($recipients));
    }
}
