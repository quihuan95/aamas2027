<?php

namespace Tests\Feature;

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class DelegateAccessTest extends TestCase
{
    public function test_send_limit_returns_to_login_and_allows_retry_after_the_wait(): void
    {
        $this->freezeTime();
        $url = route('delegate.send', ['lang'=>'vi', 'next'=>'account']);
        $form = route('delegate.show', ['lang'=>'vi', 'next'=>'account']);
        $address = ['email'=>'first@example.org'];
        foreach (range(1, 20) as $attempt) {
            if ($attempt > 1) $this->travel(30)->seconds();
            $this->from($form)->post($url, $address)->assertSessionHasNoErrors();
        }
        $this->post($url, $address)->assertRedirect($form)->assertSessionHasErrors('otp');
        $this->get($form)->assertOk()->assertSeeText('30 giây')->assertSee('data-resend-wait="30"', false);
        $this->post(route('delegate.logout'));
        $this->post($url, ['email'=>'second@example.org'])->assertSessionHas('delegate_challenge.email','second@example.org');
        $this->travel(30)->seconds();
        $this->post($url, $address)->assertSessionHasNoErrors()->assertSessionHas('delegate_challenge.email','first@example.org');
    }

    public function test_resend_replaces_code_for_the_original_email(): void
    {
        $this->freezeTime();
        $codes = [];
        Event::listen(MessageSent::class, function ($event) use (&$codes) {
            $this->assertSame('delegate@example.org', $event->message->getTo()[0]->getAddress());
            preg_match('/\b[0-9]{6}\b/', $event->message->getTextBody(), $matches);
            $codes[] = $matches[0];
        });
        $this->post(route('delegate.send'), ['email'=>'delegate@example.org'])->assertRedirect();
        $this->get(route('delegate.show'))->assertSeeText('Resend verification code');
        $this->travel(29)->seconds();
        $this->post(route('delegate.send'), ['resend'=>1])->assertRedirect();
        $this->assertCount(1, $codes);
        $this->travel(1)->seconds();
        $this->post(route('delegate.send'), ['resend'=>1,'email'=>'other@example.org'])->assertSessionHas('code_resent');
        $this->assertCount(2, $codes);
        $this->post(route('delegate.verify'), ['code'=>$codes[0]])->assertSessionHasErrors('code');
        $this->post(route('delegate.verify'), ['code'=>$codes[1]])->assertSessionHas('delegate_email','delegate@example.org');
    }

    public function test_approved_deadline_is_displayed_in_both_time_zones(): void
    {
        config(['aamas.early_date' => null]);
        $this->get(route('registration.fees'))->assertOk()->assertSee('2027-03-17 23:59 AoE')->assertSee('2027-03-18 18:59');
        config(['aamas.early_date' => '2027-04-03']);
        $this->get(route('registration.fees'))->assertOk()
            ->assertSee('2027-04-03 23:59 AoE')->assertSee('2027-04-04 18:59');
    }

    public function test_delegate_verifies_email_and_reopens_saved_profile(): void
    {
        (require database_path('migrations/2026_12_01_000001_create_delegate_profiles.php'))->up();
        (require database_path('migrations/2026_12_01_000002_add_orcid_to_delegate_profiles.php'))->up();
        (require database_path('migrations/2026_12_04_000001_create_delegate_draft_steps.php'))->up();
        (require database_path('migrations/2026_12_14_000001_add_attendance_preferences.php'))->up();
        (require database_path('migrations/2026_12_14_000003_add_full_name_to_delegate_profiles.php'))->up();
        $code = null;
        Event::listen(MessageSent::class, function ($event) use (&$code) {
            if (str_contains($event->message->getSubject(), 'Delegate registration')) {
                $this->fail('Saving a profile must not send a confirmation email.');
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
            'given_name' => 'Lê Minh', 'family_name' => 'An', 'badge_name' => 'An Le', 'gala_dinner' => 'no',
            'country' => 'VN', 'affiliation' => 'Example University', 'phone' => '0781 234 567', 'position' => 'Student',
        ])->assertSessionHas('saved');
        $this->assertDatabaseHas('delegate_profiles', ['email'=>$email,'full_name'=>'Lê Minh An','phone'=>'+84781234567']);
        $this->get(route('delegate.account'))->assertOk()->assertSee('Your delegate profile is saved.')->assertSee('landing/registration-pages.css');
        $this->post(route('delegate.logout'))->assertSessionMissing('delegate_email');
        $this->post(route('delegate.send'), compact('email'));
        $this->post(route('delegate.verify'), compact('code'));
        $this->get(route('delegate.show'))->assertOk()->assertSee('Example University')->assertSee('name="orcid"', false)->assertSee('Badge preview');
    }
}
