<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DelegateDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_drafts_require_verified_identity_and_ignore_disabled_visa_fields(): void
    {
        $url = route('draft.save',7);
        $this->post($url)->assertForbidden();
        $email = 'delegate@example.org';
        $this->withSession(['delegate_email'=>$email])->post(route('delegate.save'), [
            'given_name'=>'An','family_name'=>'Le','badge_name'=>'An Le','affiliation'=>'University',
            'country'=>'VN','position'=>'Researcher',
        ])->assertRedirect();
        foreach (['A','B','C'] as $id) {
            DB::table('accepted_papers')->insert(['paper_id'=>$id,'title'=>"Paper $id",'track'=>'main','paper_type'=>'full']);
            DB::table('accepted_paper_authors')->insert(['paper_id'=>$id,'email'=>$email]);
        }
        $this->post(route('draft.save',4), ['selected'=>['A','B','C']])->assertRedirect();
        $paperDraft = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->value('payload');
        $this->assertSame(1,json_decode(Crypt::decryptString($paperDraft),true)['extra_paper']);
        $this->post(route('draft.save',5), ['package'=>'W/T Only'])->assertSessionHasErrors('package');
        $this->post(route('draft.save',4), ['selected'=>['unknown']])->assertStatus(422);
        DB::table('accepted_papers')->where('paper_id','B')->update(['registered_by_email'=>'coauthor@example.org']);
        $this->get(route('draft.edit',4))->assertOk()->assertSeeText('Registered by a co-author')
            ->assertSee('value="B" disabled', false)->assertSeeText('Available');
        $this->post(route('draft.save',4), ['selected'=>['B']])->assertSessionHasErrors('selected');
        $this->get(route('draft.edit',5))->assertOk()
            ->assertSeeText('Materials, tea breaks, lunches and Welcome Reception')
            ->assertSeeText('Choose one Workshop / Tutorial date')
            ->assertSeeText('Choose sessions for each W/T day')
            ->assertSeeText('Tea breaks and lunch on selected W/T day(s)')
            ->assertSeeText('Doctoral Consortium is included at no additional charge for selected delegates');
        $this->post(route('draft.save',5), ['package'=>'Main + 1 W/T Day','day_1'=>'A','day_2'=>'B'])->assertSessionHasErrors('day_1');
        $this->post(route('draft.save',5), ['package'=>'Main + 2 W/T Days','day_1'=>'Workshop A','day_2'=>'Tutorial B'])
            ->assertRedirect(route('draft.edit',['step'=>6,'lang'=>'en']));
        $this->get(route('draft.edit',5))->assertSee('value="Main + 2 W/T Days" checked',false)->assertSee('Tutorial B');
        $services = ['service_cards'=>1,'dinner_enabled'=>1,'guest_dinners'=>2,'transfer'=>1,
            'transfer_direction'=>'Arrival','hotel'=>1,'room'=>'Deluxe','arrival'=>'2027-05-03','departure'=>'2027-05-07'];
        $this->post(route('draft.save',6), $services)->assertRedirect(route('draft.edit',['step'=>7,'lang'=>'en']));
        $this->get(route('draft.edit',6))->assertSeeText('Conference Dinner — Additional Ticket')->assertSeeText('Airport Transfer — Noi Bai Airport')
            ->assertSee('value="Arrival" selected',false)->assertSee('value="Deluxe" selected',false)->assertSee('value="2"',false);
        $this->post(route('draft.save',6), ['service_cards'=>1])->assertRedirect();
        $stored = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>6])->value('payload');
        $this->assertSame([],json_decode(Crypt::decryptString($stored),true));
        foreach (range(3,8) as $step) $this->get(route('draft.edit',$step))->assertOk();
        $this->post(route('draft.save',3),['category'=>'Student/Retired'])->assertSessionHasErrors('proof');
        $this->get(route('draft.edit',7))->assertSee('role="switch"',false)->assertDontSee('name="sponsors"',false);
        $this->post($url,['visa'=>1])->assertSessionHasErrors(['passport','policies']);
        $this->post($url,['visa'=>1,'passport_name'=>'Example Delegate','passport'=>'SAMPLE123',
            'expiry'=>'2031-03-01','policies'=>1])->assertRedirect(route('draft.edit',['step'=>8,'lang'=>'en']));
        $this->get(route('draft.edit',8))->assertSeeText('VietQR')->assertSeeText('SWIFT transfer')
            ->assertSeeText('Bank-transfer orders hold the displayed price for 10 days.')->assertDontSee('SAMPLE123');
        $this->post(route('draft.save',8), ['buyer'=>'Example','address'=>'Hanoi','billing_email'=>'test@example.org',
            'payment_method'=>'International bank transfer'])->assertRedirect(route('delegate.submitted',['lang'=>'en']));
        $this->get(route('delegate.submitted'))->assertOk()->assertSeeText('Payment confirmation is pending')->assertDontSeeText('Download receipt');
        $this->get(route('draft.edit',8))->assertSee('value="International bank transfer" checked',false);

        $this->post($url,['passport'=>'discard-me','diet'=>'Vegan','policies'=>1])->assertRedirect();
        $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>7])->value('payload');
        $this->assertStringNotContainsString('Vegan',$payload);
        $this->assertSame(['diet'=>'Vegan','policies'=>1],json_decode(Crypt::decryptString($payload),true));
    }
}
