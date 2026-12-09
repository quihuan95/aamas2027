<?php

namespace Tests\Feature;

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class DelegateAccessTest extends TestCase
{
    public function test_approved_deadline_is_displayed_in_both_time_zones(): void
    {
        config(['aamas.early_date' => null]);
        $this->get(route('registration.fees'))->assertOk()->assertDontSee('data-deadline', false);
        config(['aamas.early_date' => '2027-04-03']);
        $this->get(route('registration.fees'))->assertOk()
            ->assertSee('2027-04-03 23:59 AoE')->assertSee('2027-04-04 18:59');
    }

    public function test_delegate_verifies_email_and_reopens_saved_profile(): void
    {
        (require database_path('migrations/2026_12_01_000001_create_delegate_profiles.php'))->up();
        (require database_path('migrations/2026_12_01_000002_add_orcid_to_delegate_profiles.php'))->up();
        $code = null;
        Event::listen(MessageSent::class, function ($event) use (&$code) {
            if (str_contains($event->message->getSubject(), 'Delegate registration')) {
                $this->assertSame('delegate@example.org', $event->message->getTo()[0]->getAddress());
                return;
            }
            preg_match('/\b[0-9]{6}\b/', $event->message->getTextBody(), $matches);
            $code = $matches[0];
            $this->assertEmpty($event->message->getBcc());
        });
        $email = 'delegate@example.org';
        $this->post(route('delegate.save'))->assertForbidden();
        $this->post(route('delegate.send'), compact('email'))->assertRedirect();
        $this->get(route('delegate.show'))->assertOk()
            ->assertSee('name="code"', false)->assertDontSee('type="email"', false);
        $this->travel(11)->minutes();
        $this->post(route('delegate.verify'), compact('code'))->assertSessionHasErrors('code');
        $this->get(route('delegate.show'))->assertOk()
            ->assertSee('type="email"', false)->assertDontSee('name="code"', false);
        $this->post(route('delegate.send'), compact('email'))->assertRedirect();
        $this->post(route('delegate.verify'), compact('code') + ['next' => 'account'])
            ->assertRedirect(route('delegate.account', ['lang' => 'en']))->assertSessionHas('delegate_email', $email);
        $this->get(route('delegate.account'))->assertOk()->assertSee('Charge information is currently unavailable.');
        (require database_path('migrations/2026_12_04_000003_create_onepay_charges.php'))->up();
        $this->get(route('delegate.account'))->assertOk()->assertSee('No charges have been issued.');
        $this->post(route('delegate.save'), ['country' => 'ZZ', 'orcid' => 'invalid'])->assertSessionHasErrors(['country', 'orcid']);
        $this->post(route('delegate.save'), [
            'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'country' => 'VN', 'affiliation' => 'Example University', 'position' => 'Student',
        ])->assertSessionHas('saved');
        $this->get(route('delegate.account'))->assertOk()->assertSee('Delegate registration received.')->assertSee('landing/conference.css');
        $this->post(route('delegate.logout'))->assertSessionMissing('delegate_email');
        $this->post(route('delegate.send'), compact('email'));
        $this->post(route('delegate.verify'), compact('code'));
        $this->get(route('delegate.show'))->assertOk()->assertSee('Example University')->assertDontSee('ORCID')->assertDontSee('name="orcid"', false)->assertSee('Badge preview');
    }
}
