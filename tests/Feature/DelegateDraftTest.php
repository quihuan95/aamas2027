<?php

namespace Tests\Feature;

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class DelegateDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_existing_split_name_is_preserved_in_both_fields(): void
    {
        $email = 'name@example.org';
        DB::table('delegate_profiles')->insert([
            'email'=>$email, 'given_name'=>'Minh An', 'family_name'=>'Lê', 'badge_name'=>'An',
            'affiliation'=>'University', 'country'=>'VN', 'position'=>'Student',
        ]);
        foreach (['en'=>'Given name', 'vi'=>'Tên'] as $lang=>$label) {
            $this->withSession(['delegate_email'=>$email])->get(route('delegate.show', compact('lang')))
                ->assertOk()->assertSeeText($label)->assertSee('value="Minh An"', false)
                ->assertSee('name="given_name"', false)->assertSee('name="family_name"', false);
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
            DB::table('accepted_papers')->insert(['paper_id'=>$id,'title'=>"Paper $id",'track'=>$id === 'C' ? 'workshop' : 'main','paper_type'=>'full']);
            DB::table('accepted_paper_authors')->insert(['paper_id'=>$id,'email'=>$email]);
        }
        $this->post(route('draft.save', 3), ['category' => 'Regular', 'author' => 1])
            ->assertRedirect(route('draft.edit', ['step' => 4, 'lang' => 'en']));
        $this->post(route('draft.save',4), ['selected'=>['A','B','C']])->assertRedirect(route('draft.edit',['step'=>5,'lang'=>'en']));
        $paperDraft = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->value('payload');
        $this->assertSame(1,json_decode(Crypt::decryptString($paperDraft),true)['extra_paper']);
        $this->post(route('draft.save',5), ['package'=>'W/T Only'])->assertSessionHasErrors('package');
        $this->post(route('draft.save',4), ['selected'=>['unknown']])->assertStatus(422);
        DB::table('accepted_papers')->where('paper_id','B')->update(['registered_by_email'=>'coauthor@example.org']);
        $this->get(route('draft.edit',4))->assertOk()->assertSeeText('Registered by a co-author')
            ->assertSee('value="B" disabled', false)->assertSeeText('Presenter');
        $this->post(route('draft.save',4), ['selected'=>['B']])->assertSessionHasErrors('selected');
        $this->get(route('draft.edit',3))->assertOk()->assertDontSee('name="package"',false);
        $this->post(route('draft.save',3), ['category'=>'Regular', 'author'=>1])->assertRedirect(route('draft.edit',['step'=>4,'lang'=>'en']));
        $this->get(route('draft.edit',5))->assertOk()->assertSeeText('Gala Dinner included');
        $this->post(route('draft.save',5), ['package'=>'Main + 1 W/T Day','day_1'=>'A','day_2'=>'B'])->assertSessionHasErrors('day_1');
        $this->post(route('draft.save',5), ['package'=>'Main + 2 W/T Days','day_1'=>'Workshop 1','day_2'=>'Workshop 2'])
            ->assertRedirect(route('draft.edit',['step'=>6,'lang'=>'en']));
        $this->get(route('draft.edit',5))->assertSee('value="Main + 2 W/T Days"',false)->assertSee('Workshop 2');
        $services = ['service_cards'=>1,'dinner_enabled'=>1,'guest_dinners'=>2,'guests'=>[['name'=>'Guest One'],['name'=>'Guest Two']],'transfer'=>1,
            'transfer_direction'=>'Arrival','hotel'=>1,'room'=>'Deluxe','arrival'=>'2027-05-03','departure'=>'2027-05-07'];
        $this->post(route('draft.save',6), $services)->assertRedirect(route('draft.edit',['step'=>7,'lang'=>'en']));
        $this->get(route('draft.edit',6))->assertSeeText('Extra Gala Dinner tickets')->assertSeeText('Airport Transfer — Noi Bai Airport')
            ->assertSee('value="Arrival" selected',false)->assertSee('value="Deluxe" selected',false)->assertSee('value="2"',false);
        $this->post(route('draft.save',6), ['service_cards'=>1])->assertRedirect();
        $stored = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>6])->value('payload');
        $this->assertSame([],json_decode(Crypt::decryptString($stored),true));
        foreach (['en','vi'] as $lang) {
            foreach ([3,4,6,7,8] as $step) $this->get(route('draft.edit',compact('step','lang')))->assertOk();
        }
        $this->post(route('draft.save',3),['category'=>'Student/Retired'])->assertSessionHasErrors('proof');
        $this->get(route('draft.edit',7))->assertSee('role="switch"',false)->assertSee('name="sponsors"',false);
        $this->post($url,['visa'=>1])->assertSessionHasErrors(['passport']);
        $this->post($url,['visa'=>1,'passport_name'=>'Example Delegate','passport'=>'SAMPLE123',
            'expiry'=>'2027-05-09','conduct'=>1,'terms'=>1,'privacy'=>1,'nationality'=>'VN','dob'=>'1990-01-01','gender'=>'F','port'=>'Noi Bai','arrival_date'=>'2027-05-02','departure_date'=>'2027-05-08'])->assertRedirect(route('draft.edit',['step'=>8,'lang'=>'en']))->assertSessionHasNoErrors();
        $this->get(route('draft.edit',8))->assertSeeText('VietQR')->assertSeeText('SWIFT transfer')
            ->assertSeeText('Bank-transfer orders hold the displayed price for 10 days.')->assertDontSee('SAMPLE123');
        $draftEmails = [];
        Event::listen(MessageSent::class, function ($event) use (&$draftEmails) {
            if (str_contains($event->message->getSubject(), 'Registration draft saved')) {
                $draftEmails[] = $event->message;
            }
        });
        $billing = ['policies'=>1,'buyer'=>'Example','address'=>'Hanoi','billing_email'=>'test@example.org',
            'payment_method'=>'International bank transfer'];
        $this->post(route('draft.save',8), $billing)->assertRedirect(route('delegate.submitted',['lang'=>'en']));
        $this->assertCount(1, $draftEmails);
        $this->assertSame($email, $draftEmails[0]->getTo()[0]->getAddress());
        $this->assertStringContainsString('registration details have been saved as a draft', $draftEmails[0]->getTextBody());
        $this->get(route('delegate.submitted'))->assertOk()
            ->assertSeeText('You can continue editing the draft in My Registration.')
            ->assertDontSeeText('Registration ID:')->assertDontSeeText('Download receipt');
        $this->post(route('draft.save',8), $billing)->assertRedirect(route('delegate.submitted',['lang'=>'en']));
        $this->assertCount(1, $draftEmails);
        $this->get(route('draft.edit',8))->assertSee('value="International bank transfer" checked',false);

        $this->post($url,['passport'=>'discard-me','diet'=>'Vegan','conduct'=>1,'terms'=>1,'privacy'=>1])->assertRedirect();
        $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>7])->value('payload');
        $this->assertStringNotContainsString('Vegan',$payload);
        $this->assertArrayNotHasKey('passport',json_decode(Crypt::decryptString($payload),true));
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
            $this->get(route('draft.edit',['step'=>7,'lang'=>$lang]))->assertOk()
                ->assertSee('value="Sesame allergy"',false)->assertSee('value="Quiet room"',false);
        }
        $this->post(route('delegate.save'), $profile + [
            'dietary_requirements'=>'Vegan','dietary_requirements_other'=>'Sesame allergy',
            'accessibility'=>'None','accessibility_other'=>'Quiet room',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('delegate_profiles', ['email'=>$email,'dietary_requirements'=>'Vegan','accessibility'=>'None']);
        $this->get(route('draft.edit',7))->assertSee('value="Vegan" selected',false)->assertDontSee('Sesame allergy')->assertDontSee('Quiet room');
    }

    public function test_individual_checkout_locks_the_price_and_group_checkout_issues_one_invoice(): void
    {
        $email = 'payer@example.org';
        $this->withSession(['delegate_email'=>$email]);
        $this->post(route('delegate.save'),['given_name'=>'An','family_name'=>'Le','badge_name'=>'An','country'=>'VN','affiliation'=>'Example'])->assertSessionHasNoErrors();
        DB::table('registration_settings')->insert(['key'=>'registration','value'=>json_encode(['rates_approved'=>true,'usd_vnd'=>25000,'gala_stock'=>2,'swift'=>'Test bank'])]);
        $this->travelTo(\Carbon\Carbon::parse('2027-02-01'));
        $this->post(route('draft.save',3),['category'=>'Local / LMIC'])->assertSessionHasErrors('proof');
        $this->post(route('draft.save',3),['category'=>'Invited/Scholarship'])->assertSessionHasErrors('invitation_code');
        $this->post(route('draft.save',3),['category'=>'Industry'])->assertRedirect(route('draft.edit',['step'=>5,'lang'=>'en']));
        $this->post(route('draft.save',5),['package'=>'W/T Only (1 day)'])->assertSessionHasErrors('day_1');
        $this->post(route('draft.save',5),['package'=>'Main'])->assertSessionHasNoErrors();
        $this->post(route('draft.save',6),['dinner_enabled'=>1,'guest_dinners'=>2,'guests'=>[['name'=>'Guest One'],['name'=>'Guest Two']]])->assertSessionHasNoErrors();
        $this->postJson(route('draft.preview',5),['package'=>'Main + 1 W/T Day'])->assertOk()->assertJsonPath('total',1195);
        $this->postJson(route('draft.preview',6),['guest_dinners'=>1])->assertOk()->assertJsonPath('total',910);
        $this->assertSame(775.0,\App\Support\RegistrationPricing::quote([3=>['category'=>'Student','proof_status'=>'rejected'],5=>['package'=>'Main']])['total']);
        $consent = ['terms'=>1,'privacy'=>1,'conduct'=>1];
        $this->post(route('draft.save',7),$consent+['visa'=>1,'expiry'=>'2027-11-06'])->assertSessionHasErrors('passport');
        $this->post(route('draft.save',7),$consent)->assertSessionHasNoErrors();
        $billing = ['buyer'=>'Example','address'=>'Hanoi','billing_email'=>$email,'payment_method'=>'International bank transfer','action'=>'checkout'];
        $this->post(route('draft.save',8),$billing)->assertRedirect(route('draft.edit',['step'=>8,'lang'=>'en']));
        $this->get(route('draft.edit',8))->assertOk()->assertSeeText('Test bank')->assertDontSeeText('Pay with OnePay');
        $this->post(route('draft.save',8),$billing)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('delegate_charges',1);
        $this->assertDatabaseHas('delegate_charges',['amount_vnd'=>1045*25000]);
        $this->get(route('group.show'))->assertOk();
        $group = ['members'=>[['email'=>'member@example.org','name'=>'Member','category'=>'Retired','package'=>'Main']]];
        $this->post(route('group.save'),$group)->assertSessionHasNoErrors();
        $this->post(route('group.save'),$group+$billing)->assertSessionHasNoErrors();
        $this->post(route('group.save'),$group+$billing)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('delegate_charges',2);
        $this->assertDatabaseHas('delegate_charges',['amount_vnd'=>450*25000,'email'=>$email]);
        $this->get(route('group.show'))->assertOk()->assertSeeText('member@example.org');
        \Illuminate\Support\Facades\Storage::fake('local');
        $member = 'member@example.org';
        $this->withSession(['delegate_email'=>$member])->post(route('delegate.save'),[
            'given_name'=>'Group','family_name'=>'Member','badge_name'=>'Member','country'=>'VN','affiliation'=>'Example',
        ])->assertSessionHasNoErrors();
        $this->post(route('draft.save',3),['category'=>'Retired','proof'=>\Illuminate\Http\UploadedFile::fake()->create('proof.pdf',2,'application/pdf')])->assertSessionHasNoErrors();
        $this->post(route('draft.save',5),['package'=>'Main'])->assertSessionHasNoErrors();
        $this->post(route('draft.save',7),$consent)->assertSessionHasNoErrors();
        $this->post(route('draft.save',8),$billing)->assertSessionHasErrors('checkout');
        DB::table('delegate_charges')->where('invoice_ref','like','AAMAS27-G%')->update(['paid_at'=>now()]);
        $this->post(route('draft.save',8),$billing)->assertSessionHasNoErrors();
        $this->assertTrue(DB::table('delegate_charges')->where(['email'=>$member,'amount_vnd'=>0])->whereNotNull('paid_at')->exists());
    }

    public function test_author_declaration_table_and_manual_paper_review(): void
    {
        $email = 'review@example.org';
        $this->withSession(['delegate_email'=>$email])->post(route('delegate.save'), [
            'given_name'=>'Mai','family_name'=>'Le','badge_name'=>'Mai Le','country'=>'VN','affiliation'=>'University',
        ])->assertSessionHasNoErrors();
        $this->get(route('draft.edit',4))->assertOk();
        $this->post(route('draft.save',3),['category'=>'Industry','author'=>1])->assertRedirect(route('draft.edit',['step'=>4,'lang'=>'en']));
        foreach (['en'=>['Title','Cover','Presenter','Find by Paper ID'],
                  'vi'=>['Tên bài','Giữ chỗ','Người trình bày','Tìm theo Paper ID']] as $lang=>$labels) {
            $this->get(route('draft.edit',['step'=>4,'lang'=>$lang]))->assertOk()
                ->assertSeeTextInOrder(['Paper ID',$labels[0],'Track',$labels[1],$labels[2],$labels[3],'Extra Paper Registration']);
        }
        DB::table('accepted_papers')->insert(['paper_id'=>'R1','title'=>'Sample paper','track'=>'main','paper_type'=>'full']);
        $this->post(route('draft.save',4),['author'=>1,'paper_ids'=>'R1'])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('accepted_paper_authors',['email'=>$email,'paper_id'=>'R1']);
        $this->actingAs(\App\Models\User::factory()->create(['staff_role'=>'admin']));
        \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));
        \Livewire\Livewire::test(\App\Filament\Pages\Papers::class)->assertSee('R1')->call('review',$email,'R1',true)->assertHasNoErrors();
        $this->get(route('draft.edit',4))->assertOk()->assertSeeText('Sample paper')->assertSeeText('Approved');
    }

    public function test_admin_can_edit_registration_rates_and_review_operational_pages(): void
    {
        $admin = \App\Models\User::factory()->create(['staff_role'=>'admin']);
        $this->actingAs($admin);
        \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));
        \Livewire\Livewire::test(\App\Filament\Pages\Settings::class)
            ->set('values.gala',140)->set('values.limit',4)
            ->set('values.dc_emails',"first@example.org\nsecond@example.org")->call('save')->assertHasNoErrors();
        $this->assertSame("first@example.org\nsecond@example.org", \App\Support\RegistrationPricing::settings()['dc_emails']);
        $this->get(route('registration.fees'))->assertOk()->assertSeeText('USD 140');
        foreach ([\App\Filament\Pages\Delegates::class,\App\Filament\Pages\Visa::class,\App\Filament\Pages\Payments::class] as $page) {
            \Livewire\Livewire::test($page)->assertStatus(200);
        }
    }

    public function test_paper_lookup_matches_only_the_paper_id_and_handles_unavailable_sheet(): void
    {
        $email = 'author@example.org';
        $this->withSession(['delegate_email'=>$email])->post(route('delegate.save'), [
            'given_name'=>'An','family_name'=>'Le','badge_name'=>'An Le','affiliation'=>'University','country'=>'VN','position'=>'Researcher',
            'gala_dinner'=>'yes','dietary_requirements'=>'Vegan','orcid'=>'0000 0002 1825 0097',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('delegate_profiles',['email'=>$email,'gala_dinner'=>'yes','dietary_requirements'=>'Vegan','orcid'=>'0000-0002-1825-0097']);
        $this->get(route('delegate.show'))->assertSee('value="0000 0002 1825 0097"', false);
        $this->post(route('draft.save', 3), ['category' => 'Regular', 'author' => 1])->assertSessionHasNoErrors();
        config(['services.paper_sheet.id'=>'sample-sheet']);
        \Illuminate\Support\Facades\Http::fakeSequence()
            ->push(['access_token'=>'test-token'])
            ->push(['values'=>[['Email','ID','Title'],[$email,'A42','A sample paper']]])
            ->pushStatus(403);
        $this->post(route('papers.lookup'),['lookup'=>'A42'])->assertSessionHas('paper_matches', [['paper_id'=>'A42','title'=>'A sample paper']]);
        foreach ([$email,'A sample paper'] as $key) {
            $this->post(route('papers.lookup'),['lookup'=>$key])->assertSessionHas('paper_matches', []);
        }
        $this->post(route('papers.lookup'),['lookup'=>'Missing'])->assertSessionHas('paper_matches', []);
        config(['services.paper_sheet.id'=>'unavailable']);
        $this->post(route('papers.lookup'),['lookup'=>'A42'])->assertSessionHasErrors('lookup');

        $id = DB::table('delegate_charges')->insertGetId(['invoice_ref'=>'TEST-INVOICE','email'=>$email,'amount_vnd'=>1250000]);
        $this->get(route('delegate.invoice',$id))->assertOk()->assertSeeText('TEST-INVOICE')->assertSeeText('1,250,000 VND');
        $this->withSession(['delegate_email'=>'another@example.org'])->get(route('delegate.invoice',$id))->assertNotFound();
    }

    public function test_step_four_requires_the_checkbox_even_for_an_email_on_the_author_list(): void
    {
        $email = 'matched-author@example.org';
        $this->withSession(['delegate_email' => $email])->post(route('delegate.save'), [
            'given_name' => 'An', 'family_name' => 'Le', 'badge_name' => 'An Le',
            'affiliation' => 'Example University', 'country' => 'VN',
        ])->assertSessionHasNoErrors();
        DB::table('accepted_papers')->insert([
            'paper_id' => 'MAIN1', 'title' => 'Main paper', 'track' => 'main', 'paper_type' => 'full',
        ]);
        DB::table('accepted_paper_authors')->insert(['paper_id' => 'MAIN1', 'email' => $email]);

        $step4 = route('draft.edit', ['step' => 4, 'lang' => 'en']);
        $step5 = route('draft.edit', ['step' => 5, 'lang' => 'en']);
        $this->post(route('draft.save', 3), ['category' => 'Regular'])->assertRedirect($step5);
        $this->get($step4)->assertOk();
        $this->get($step5)->assertOk()->assertSee('progress-number">4', false);
        $this->get(route('delegate.account'))->assertOk()->assertSee($step4, false);

        $this->post(route('draft.save', 3), ['category' => 'Regular', 'author' => 1])->assertRedirect($step4);
        $this->get($step4)->assertOk()->assertSeeText('Main paper');
        $this->post(route('draft.save', 4), ['selected' => ['MAIN1']])->assertRedirect($step5);

        $this->post(route('draft.save', 3), ['category' => 'Regular', 'author' => 0])->assertRedirect($step5);
        $this->post(route('draft.save', 4), ['selected' => ['different']])->assertRedirect($step5);
        $this->postJson(route('draft.preview', 4), ['selected' => ['MAIN1']])->assertForbidden();
        $this->post(route('papers.lookup'), ['lookup' => 'MAIN1'])->assertForbidden();
        $this->post(route('draft.save', 5), ['package' => 'W/T Only (1 day)', 'day_1' => 'Workshop 1'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('delegate_draft_steps', ['email' => $email, 'step' => 4]);
    }
}
