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
        foreach (range(3,8) as $step) $this->get(route('draft.edit',$step))->assertOk();
        $this->post(route('draft.save',3),['category'=>'Student/Retired'])->assertSessionHasErrors('proof');
        $this->post($url,['visa'=>1])->assertSessionHasErrors('passport');
        $this->post($url,['passport'=>'discard-me','diet'=>'Vegan'])->assertRedirect();
        $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>7])->value('payload');
        $this->assertStringNotContainsString('Vegan',$payload);
        $this->assertSame(['diet'=>'Vegan'],json_decode(Crypt::decryptString($payload),true));
    }
}
