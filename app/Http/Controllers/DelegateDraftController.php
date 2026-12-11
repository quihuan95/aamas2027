<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class DelegateDraftController extends Controller
{
    public function edit(Request $request, int $step)
    {
        $email = $request->session()->get('delegate_email');
        $lang = $request->query('lang') === 'vi' ? 'vi' : 'en';
        if (!$email || !DB::table('delegate_profiles')->where('email', $email)->exists()) {
            return redirect()->route('delegate.show', compact('lang'));
        }
        app()->setLocale($lang);
        $sections = config('delegate_steps');
        $section = $sections[$step];
        $saved = DB::table('delegate_draft_steps')->where('email', $email)->pluck('payload','step')
            ->map(fn ($value) => json_decode(Crypt::decryptString($value), true, flags: JSON_THROW_ON_ERROR));
        $papers = $step === 4 ? $this->authorPapers($email)->get() : collect();
        return response()->view($lang === 'en' ? 'registration.draft-en' : 'registration.draft', compact('step','section','sections','saved','lang','papers'))
            ->header('Cache-Control','no-store, private');
    }

    private function authorPapers(string $email)
    {
        return DB::table('accepted_papers as p')->join('accepted_paper_authors as a','a.paper_id','=','p.paper_id')
            ->leftJoin('delegate_profiles as owner','owner.email','=','p.registered_by_email')
            ->where('a.email',$email)->select('p.*','owner.badge_name as owner_name')->orderBy('p.paper_id');
    }

    public function save(Request $request, int $step)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email && DB::table('delegate_profiles')->where('email',$email)->exists(), 403);
        $fields = config("delegate_steps.$step")[2];
        $rules = [];
        foreach ($fields as $key => $field) {
            $rules[$key] = [$field[4] ?? 'nullable', ...match ($field[2]) {
                'select' => [Rule::in($field[3])],
                'checkbox' => ['boolean'],
                'date' => ['date_format:Y-m-d'],
                'email' => ['email','max:254'],
                'number' => ['integer','between:0,5'],
                default => ['string','max:2000'],
            }];
        }
        foreach (['hotel'=>['room','arrival','departure','room_notes'], 'visa'=>['passport_name','passport','expiry']] as $toggle=>$keys) {
            foreach ($keys as $key) {
                if (isset($rules[$key])) {
                    array_unshift($rules[$key],"exclude_unless:$toggle,1");
                    if ($key !== 'room_notes') $rules[$key][] = "required_if:$toggle,1";
                }
            }
        }
        if ($step === 5 && $request->input('package') === 'Main') {
            $rules['day_1'] = $rules['day_2'] = ['exclude'];
        }
        if ($step === 5 && $request->input('package') === 'Main + 1 W/T Day') {
            $rules['day_1'][] = 'prohibits:day_2';
        }
        if ($step === 6) {
            $rules['departure'][] = 'after:arrival';
            foreach (['transfer_type','transfer_direction'] as $key) {
                array_unshift($rules[$key], 'exclude_unless:transfer,1');
            }
            if (!$request->boolean('dinner_enabled') && $request->has('service_cards')) {
                unset($rules['guest_dinners'], $rules['companions']);
            } elseif ($request->boolean('dinner_enabled')) {
                $rules['guest_dinners'] = ['required','integer','between:1,5'];
            }
        }
        if ($step === 7) {
            $rules['policies'] = ['accepted'];
            array_unshift($rules['allergies'], 'exclude_unless:diet,Allergy');
            $rules['allergies'][] = 'required_if:diet,Allergy';
        }
        if ($step === 3 && $request->input('category') === 'Student/Retired') {
            $previous = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->value('payload');
            $proof = $previous ? (json_decode(Crypt::decryptString($previous), true)['proof_path'] ?? null) : null;
            $rules['proof'] = [$proof ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
        }
        // Passport fields must never enter the unencrypted session as flashed input.
        $validator = validator($request->all(), $rules);
        if ($validator->fails()) {
            $response = back()->withErrors($validator);
            if ($step === 7) return $response->withInput($request->only(['diet','access','visa','policies','updates','logistics_form']));
            if ($step === 8) return $response->withInput($request->only(array_keys($fields)));
            return $step === 6 ? $response->withInput($request->only([...array_keys($fields), 'service_cards','dinner_enabled'])) : $response;
        }
        $data = $validator->validated();
        if ($step === 3 && ($data['category'] ?? '') === 'Student/Retired') {
            if ($request->hasFile('proof')) {
                $proof = $request->file('proof')->store('delegate-evidence','local');
                abort_unless($proof, 503);
            }
            unset($data['proof']);
            $data['proof_path'] = $proof;
            $data['proof_status'] = 'pending';
        }
        if ($step === 4) {
            $ids = $request->validate(['selected'=>'nullable|array','selected.*'=>'string|distinct|max:255'])['selected'] ?? [];
            $papers = $this->authorPapers($email)->whereIn('p.paper_id',$ids)->get();
            abort_unless($papers->count() === count($ids), 422);
            if ($papers->contains(fn ($p) => $p->registered_by_email && $p->registered_by_email !== $email)) {
                return back()->withErrors(['selected'=>$request->query('lang') === 'vi' ? 'Một bài đã được đồng tác giả đăng ký. Hãy kiểm tra lại danh sách.' : 'A co-author has already registered one of these papers. Please review your selection.']);
            }
            $data['selected'] = $ids;
            $data['main'] = $papers->contains('track','main');
            $data['extra_paper'] = max(0,(int) ceil($papers->where('track','!=','workshop')->count()/2)-1);
        }
        if ($step === 5 && $data['package']==='W/T Only') {
            $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->value('payload');
            if ($payload && (json_decode(Crypt::decryptString($payload),true)['main'] ?? false)) {
                return back()->withErrors(['package'=>'Main-track papers require Main Conference / B?i main track c?n g?i h?i ngh? ch?nh.']);
            }
        }
        $now = now();
        DB::table('delegate_draft_steps')->upsert([[
            'email'=>$email,'step'=>$step,'payload'=>Crypt::encryptString(json_encode($data, JSON_THROW_ON_ERROR)),
            'created_at'=>$now,'updated_at'=>$now,
        ]], ['email','step'], ['payload','updated_at']);
        Log::channel('registration')->info('draft.step_saved', ['email'=>$email, 'step'=>$step]);
        $lang = $request->query('lang') === 'vi' ? 'vi' : 'en';
        return $step === 8 ? redirect()->route('delegate.submitted', compact('lang'))
            : redirect()->route('draft.edit', ['step'=>$step+1,'lang'=>$lang]);
    }
}
