<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DelegateDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_existing_split_name_is_shown_as_one_editable_field(): void
    {
        $email = 'name@example.org';
        DB::table('delegate_profiles')->insert([
            'email'=>$email, 'given_name'=>'Minh An', 'family_name'=>'Lê', 'badge_name'=>'An',
            'affiliation'=>'University', 'country'=>'VN', 'position'=>'Student',
        ]);
        foreach (['en'=>'Full name', 'vi'=>'Họ và tên'] as $lang=>$label) {
            $this->withSession(['delegate_email'=>$email])->get(route('delegate.show', compact('lang')))
                ->assertOk()->assertSeeText($label)->assertSee('value="Minh An Lê"', false)
                ->assertDontSee('name="given_name"', false)->assertDontSee('name="family_name"', false);
        }
    }

    public function test_drafts_require_verified_identity_and_ignore_disabled_visa_fields(): void
    {
        $url = route('draft.save',7);
        $this->post($url)->assertForbidden();
        $email = 'delegate@example.org';
        $this->withSession(['delegate_email'=>$email])->post(route('delegate.save'), [
            'given_name'=>'An','family_name'=>'Le','badge_name'=>'An Le','affiliation'=>'University','gala_dinner'=>'no',
            'country'=>'VN','position'=>'Researcher',
        ])->assertRedirect();
        foreach (['A','B','C'] as $id) {
            DB::table('accepted_papers')->insert(['paper_id'=>$id,'title'=>"Paper $id",'track'=>'main','paper_type'=>'full']);
            DB::table('accepted_paper_authors')->insert(['paper_id'=>$id,'email'=>$email]);
        }
        $this->post(route('draft.save',4), ['selected'=>['A','B','C']])->assertRedirect(route('draft.edit',['step'=>6,'lang'=>'en']));
        $paperDraft = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->value('payload');
        $this->assertSame(1,json_decode(Crypt::decryptString($paperDraft),true)['extra_paper']);
        $this->post(route('draft.save',5), ['package'=>'W/T Only'])->assertSessionHasErrors('package');
        $this->post(route('draft.save',4), ['selected'=>['unknown']])->assertStatus(422);
        DB::table('accepted_papers')->where('paper_id','B')->update(['registered_by_email'=>'coauthor@example.org']);
        $this->get(route('draft.edit',4))->assertOk()->assertSeeText('Registered by a co-author')
            ->assertSee('value="B" disabled', false)->assertSeeText('Available');
        $this->post(route('draft.save',4), ['selected'=>['B']])->assertSessionHasErrors('selected');
        $this->get(route('draft.edit',5))->assertRedirect(route('draft.edit',['step'=>3,'lang'=>'en']));
        $this->get(route('draft.edit',3))->assertOk()
            ->assertSeeText('Materials, tea breaks, lunches and Welcome Reception')
            ->assertSeeText('Choose one Workshop / Tutorial date')
            ->assertSeeText('Choose sessions for each W/T day')
            ->assertSeeText('Tea breaks and lunch on selected days')
            ->assertSeeText('Doctoral Consortium is included at no additional charge for selected delegates');
        $this->post(route('draft.save',3), ['category'=>'Regular','package'=>'Main + 1 W/T Day','day_1'=>'A','day_2'=>'B'])->assertSessionHasErrors('day_1');
        $this->post(route('draft.save',3), ['category'=>'Regular','package'=>'Main + 2 W/T Days','day_1'=>'Workshop A','day_2'=>'Tutorial B'])
            ->assertRedirect(route('draft.edit',['step'=>4,'lang'=>'en']));
        $this->get(route('draft.edit',3))->assertSee('value="Main + 2 W/T Days" checked',false)->assertSee('Tutorial B');
        $services = ['service_cards'=>1,'dinner_enabled'=>1,'guest_dinners'=>2,'transfer'=>1,
            'transfer_direction'=>'Arrival','hotel'=>1,'room'=>'Deluxe','arrival'=>'2027-05-03','departure'=>'2027-05-07'];
        $this->post(route('draft.save',6), $services)->assertRedirect(route('draft.edit',['step'=>7,'lang'=>'en']));
        $this->get(route('draft.edit',6))->assertSeeText('Conference Dinner — Additional Ticket')->assertSeeText('Airport Transfer — Noi Bai Airport')
            ->assertSee('value="Arrival" selected',false)->assertSee('value="Deluxe" selected',false)->assertSee('value="2"',false);
        $this->post(route('draft.save',6), ['service_cards'=>1])->assertRedirect();
        $stored = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>6])->value('payload');
        $this->assertSame([],json_decode(Crypt::decryptString($stored),true));
        foreach (['en','vi'] as $lang) {
            foreach ([3,4,6,7,8] as $step) $this->get(route('draft.edit',compact('step','lang')))->assertOk();
        }
        $this->post(route('draft.save',3),['category'=>'Student/Retired'])->assertSessionHasErrors('proof');
        $this->get(route('draft.edit',7))->assertSee('role="switch"',false)->assertDontSee('name="sponsors"',false);
        $this->post($url,['visa'=>1])->assertSessionHasErrors(['passport']);
        $this->post($url,['visa'=>1,'passport_name'=>'Example Delegate','passport'=>'SAMPLE123',
            'expiry'=>'2031-03-01','policies'=>1])->assertRedirect(route('draft.edit',['step'=>8,'lang'=>'en']));
        $this->get(route('draft.edit',8))->assertSeeText('VietQR')->assertSeeText('SWIFT transfer')
            ->assertSeeText('Bank-transfer orders hold the displayed price for 10 days.')->assertDontSee('SAMPLE123');
        $this->post(route('draft.save',8), ['policies'=>1,'buyer'=>'Example','address'=>'Hanoi','billing_email'=>'test@example.org',
            'payment_method'=>'International bank transfer'])->assertRedirect(route('delegate.submitted',['lang'=>'en']));
        $this->get(route('delegate.submitted'))->assertOk()->assertSeeText('Payment confirmation is pending')->assertDontSeeText('Download receipt');
        $this->get(route('draft.edit',8))->assertSee('value="International bank transfer" checked',false);

        $this->post($url,['passport'=>'discard-me','diet'=>'Vegan','policies'=>1])->assertRedirect();
        $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>7])->value('payload');
        $this->assertStringNotContainsString('Vegan',$payload);
        $this->assertSame([],json_decode(Crypt::decryptString($payload),true));
    }
    public function test_profile_preferences_only_save_details_for_other(): void
    {
        $email = 'preferences@example.org';
        $this->withSession(['delegate_email'=>$email]);
        $profile = [
            'given_name'=>'An','family_name'=>'Le','badge_name'=>'An Le','affiliation'=>'University','gala_dinner'=>'no',
            'country'=>'VN','position'=>'Researcher',
        ];
        $this->post(route('delegate.save'), $profile + [
            'dietary_requirements'=>'Other', 'accessibility'=>'Other',
        ])->assertSessionHasErrors(['dietary_requirements_other','accessibility_other']);
        $this->post(route('delegate.save'), $profile + [
            'dietary_requirements'=>'Other','dietary_requirements_other'=>'Sesame allergy',
            'accessibility'=>'Other','accessibility_other'=>'Quiet room',
        ])->assertSessionHasNoErrors();
        foreach (['vi','en'] as $lang) {
            $this->get(route('delegate.show',compact('lang')))->assertOk()
                ->assertSee('value="Other" selected',false)->assertSee('type="text" name="dietary_requirements_other"',false)
                ->assertSee('value="Sesame allergy"',false)->assertSeeText('Quiet room');
        }
        $this->post(route('delegate.save'), $profile + [
            'dietary_requirements'=>'Vegan','dietary_requirements_other'=>'Sesame allergy',
            'accessibility'=>'None','accessibility_other'=>'Quiet room',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('delegate_profiles', ['email'=>$email,'dietary_requirements'=>'Vegan','accessibility'=>'None']);
        $this->get(route('delegate.show'))->assertSee('value="Vegan" selected',false)->assertDontSee('Sesame allergy')->assertDontSee('Quiet room');
    }

    public function test_paper_lookup_accepts_each_sheet_key_and_handles_unavailable_sheet(): void
    {
        $email = 'author@example.org';
        $this->withSession(['delegate_email'=>$email])->post(route('delegate.save'), [
            'given_name'=>'An','family_name'=>'Le','badge_name'=>'An Le','affiliation'=>'University','country'=>'VN','position'=>'Researcher',
            'gala_dinner'=>'yes','dietary_requirements'=>'Vegan','orcid'=>'0000 0002 1825 0097',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('delegate_profiles',['email'=>$email,'gala_dinner'=>'yes','dietary_requirements'=>'Vegan','orcid'=>'0000-0002-1825-0097']);
        $this->get(route('delegate.show'))->assertSee('value="0000 0002 1825 0097"', false);
        config(['services.paper_sheet.id'=>'sample-sheet']);
        \Illuminate\Support\Facades\Http::fakeSequence()
            ->push(['access_token'=>'test-token'])
            ->push(['values'=>[['Email','ID','Title'],[$email,'A42','A sample paper']]])
            ->pushStatus(403);
        foreach ([$email,'A42','A sample paper'] as $key) {
            $this->post(route('papers.lookup'),['lookup'=>$key])->assertSessionHas('paper_matches', [['paper_id'=>'A42','title'=>'A sample paper']]);
        }
        $this->post(route('papers.lookup'),['lookup'=>'Missing'])->assertSessionHas('paper_matches', []);
        config(['services.paper_sheet.id'=>'unavailable']);
        $this->post(route('papers.lookup'),['lookup'=>'A42'])->assertSessionHasErrors('lookup');

        $id = DB::table('delegate_charges')->insertGetId(['invoice_ref'=>'TEST-INVOICE','email'=>$email,'amount_vnd'=>1250000]);
        $this->get(route('delegate.invoice',$id))->assertOk()->assertSeeText('TEST-INVOICE')->assertSeeText('1,250,000 VND');
        $this->withSession(['delegate_email'=>'another@example.org'])->get(route('delegate.invoice',$id))->assertNotFound();
    }
}
