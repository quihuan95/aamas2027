<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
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
        if ($step === 5) return redirect()->route('draft.edit', ['step'=>3,'lang'=>$lang]);
        app()->setLocale($lang);
        $sections = config('delegate_steps');
        $section = $sections[$step];
        $saved = DB::table('delegate_draft_steps')->where('email', $email)->pluck('payload','step')
            ->map(fn ($value) => json_decode(Crypt::decryptString($value), true, flags: JSON_THROW_ON_ERROR));
        $papers = $step === 4 ? $this->authorPapers($email)->get() : collect();
        $profile = DB::table('delegate_profiles')->where('email',$email)->first();
        return response()->view($lang === 'en' ? 'registration.draft-en' : 'registration.draft', compact('step','section','sections','saved','lang','papers','profile'))
            ->header('Cache-Control','no-store, private');
    }

    public function lookup(Request $request)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email && DB::table('delegate_profiles')->where('email', $email)->exists(), 403);
        $query = trim($request->validate(['lookup'=>'required|string|max:1000'])['lookup']);
        $vi = $request->query('lang') === 'vi';
        $target = redirect()->route('draft.edit', ['step'=>4,'lang'=>$vi ? 'vi' : 'en']);
        $sheet = config('services.paper_sheet');
        if ($sheet['id']) {
            try {
                $rows = Cache::remember('paper-sheet:'.sha1($sheet['id'].'/'.$sheet['range']), 120, function () use ($sheet) {
                    $url = 'https://sheets.googleapis.com/v4/spreadsheets/'.rawurlencode($sheet['id']).'/values/'.rawurlencode($sheet['range']);
                    $token = Http::asForm()->timeout(8)->post('https://oauth2.googleapis.com/token', [
                        'grant_type'=>'refresh_token', 'client_id'=>$sheet['client_id'],
                        'client_secret'=>$sheet['client_secret'], 'refresh_token'=>$sheet['refresh_token'],
                    ])->throw()->json('access_token');
                    if (!is_string($token) || $token === '') throw new \UnexpectedValueException('Missing sheet access token');
                    return Http::withToken($token)->timeout(8)->get($url)->throw()->json('values', []);
                });
                $header = array_map(fn ($value) => mb_strtolower(trim($value)), array_shift($rows) ?? []);
                $index = fn (array $names) => array_key_first(array_intersect($header, $names));
                $id = $index(['id','paper id','paper_id','mã bài']);
                $title = $index(['title','paper title','tên bài']);
                $authors = $index(['email','author email','author_emails']);
                if ($id === null || $title === null || $authors === null) throw new \UnexpectedValueException('Invalid paper sheet header');
                $matches = [];
                foreach ($rows as $row) {
                    $paperId = trim($row[$id] ?? '');
                    $paperTitle = trim($row[$title] ?? '');
                    $keys = [$paperId,$paperTitle,...preg_split('/[;,]/', $row[$authors] ?? '')];
                    if ($paperId !== '' && $paperTitle !== '' && in_array(mb_strtolower($query), array_map(fn ($key)=>mb_strtolower(trim($key)), $keys), true)) {
                        $matches[$paperId] = ['paper_id'=>$paperId, 'title'=>$paperTitle];
                    }
                }
                return $target->with('paper_matches', array_values($matches));
            } catch (\Illuminate\Http\Client\HttpClientException|\UnexpectedValueException $error) {
                return $target->withErrors(['lookup'=>$vi ? 'Chưa đọc được Google Sheet. Vui lòng thử lại hoặc liên hệ ban tổ chức.' : 'The paper sheet is unavailable. Please retry or contact the organisers.']);
            }
        }
        $matches = DB::table('accepted_papers as p')->leftJoin('accepted_paper_authors as a','a.paper_id','=','p.paper_id')
            ->where('p.paper_id',$query)->orWhere('p.title',$query)->orWhere('a.email',strtolower($query))
            ->distinct()->get(['p.paper_id','p.title'])->map(fn ($row)=>(array)$row)->all();
        return $target->with('paper_matches', $matches);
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
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $fields = config("delegate_steps.$step")[2];
        if ($step === 3) $fields += config('delegate_steps.5')[2];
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
        if (in_array($step, [3,5], true) && $request->input('package') === 'Main') {
            $rules['day_1'] = $rules['day_2'] = ['exclude'];
        }
        if (in_array($step, [3,5], true) && $request->input('package') === 'Main + 1 W/T Day') {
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
        if ($step === 8) $rules['policies'] = ['accepted'];
        $needsProof = $step === 3 && in_array($request->input('category'), ['Student','Retired','Student/Retired'], true);
        if ($needsProof) {
            $previous = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->value('payload');
            $proof = $previous ? (json_decode(Crypt::decryptString($previous), true)['proof_path'] ?? null) : null;
            $rules['proof'] = [$proof ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
        }
        // Passport fields must never enter the unencrypted session as flashed input.
        $validator = validator($request->all(), $rules);
        if ($validator->fails()) {
            $response = back()->withErrors($validator);
            if ($step === 7) return $response->withInput($request->only(['visa','logistics_form']));
            if ($step === 8) return $response->withInput($request->only(array_keys($fields)));
            return $step === 6 ? $response->withInput($request->only([...array_keys($fields), 'service_cards','dinner_enabled'])) : $response->withInput($request->only(array_keys($fields)));
        }
        $data = $validator->validated();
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
        if ($step === 4 && $data['main']) {
            $previous = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>5])->value('payload');
            if ($previous && str_starts_with(json_decode(Crypt::decryptString($previous), true)['package'] ?? '', 'W/T Only')) {
                return back()->withErrors(['selected'=>__('Main-track papers require a Main Conference package.')]);
            }
        }
        if (in_array($step, [3,5], true) && str_starts_with($data['package'], 'W/T Only')) {
            $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->value('payload');
            if ($payload && (json_decode(Crypt::decryptString($payload),true)['main'] ?? false)) {
                return back()->withErrors(['package'=>__('Main-track papers require a Main Conference package.')]);
            }
        }
        if ($step === 7) {
            // Older drafts kept dietary preferences and consent alongside the passport fields.
            $legacy = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>7])->value('payload');
            if ($legacy) {
                $data += array_intersect_key(json_decode(Crypt::decryptString($legacy), true), array_flip(['diet','allergies','access','policies','updates']));
            }
        }
        if ($needsProof) {
            if ($request->hasFile('proof')) {
                $proof = $request->file('proof')->store('delegate-evidence','local');
                abort_unless($proof, 503);
            }
            unset($data['proof']);
            $data['proof_path'] = $proof;
            $data['proof_status'] = 'pending';
        }
        $now = now();
        $payloads = [$step => $data];
        if ($step === 3) {
            $packageFields = config('delegate_steps.5')[2];
            $payloads[5] = array_intersect_key($data, $packageFields);
            $payloads[3] = array_diff_key($data, $packageFields);
        }
        $rows = [];
        foreach ($payloads as $number => $payload) {
            $rows[] = ['email'=>$email, 'step'=>$number, 'payload'=>Crypt::encryptString(json_encode($payload, JSON_THROW_ON_ERROR)),
                'created_at'=>$now, 'updated_at'=>$now];
        }
        DB::table('delegate_draft_steps')->upsert($rows, ['email','step'], ['payload','updated_at']);
        Log::channel('registration')->info('draft.step_saved', ['email'=>$email, 'step'=>$step]);
        $lang = $request->query('lang') === 'vi' ? 'vi' : 'en';
        return $step === 8 ? redirect()->route('delegate.submitted', compact('lang'))
            : redirect()->route('draft.edit', ['step'=>$step===4 ? 6 : $step+1,'lang'=>$lang]);
    }
}
