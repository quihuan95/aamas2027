<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationNotices;
use App\Support\PaperCoverage;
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
        app()->setLocale($lang);
        $sections = config('delegate_steps');
        $section = $sections[$step];
        $saved = DB::table('delegate_draft_steps')->where('email', $email)->pluck('payload','step')
            ->map(fn ($value) => json_decode(Crypt::decryptString($value), true, flags: JSON_THROW_ON_ERROR));
        $showPaperStep = !empty($saved->get(3, [])['author']);
        if ($step === 4) {
            \App\Support\RegistrationPricing::releaseExpiredPaperHolds();
        }
        $papers = $step === 4 ? $this->authorPapers($email)->get() : collect();
        $profile = DB::table('delegate_profiles')->where('email',$email)->first();
        $dcEligible = $step === 5 && \App\Support\RegistrationPricing::selectedForDoctoralConsortium($email, \App\Support\RegistrationPricing::settings());
        $invoice = $step === 8 ? DB::table('delegate_charges')
            ->where(['email'=>$email,'invoice_ref'=>sprintf('AAMAS27-%06d',$profile->id)])->first() : null;
        $snapshot = $invoice?->invoice_snapshot ? json_decode(Crypt::decryptString($invoice->invoice_snapshot),true) : [];
        $paymentStatus = $invoice ? DB::table('onepay_attempts')->where('charge_id',$invoice->id)->orderByDesc('reference')->value('status') : null;
        return response()->view('registration.draft', compact('step','section','sections','saved','lang','papers','profile','showPaperStep','invoice','snapshot','paymentStatus','dcEligible'))
            ->header('Cache-Control','no-store, private');
    }

    public function preview(Request $request, int $step)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email && DB::table('delegate_profiles')->where('email',$email)->exists(),403);
        $steps = DB::table('delegate_draft_steps')->where('email',$email)->pluck('payload','step')
            ->map(fn ($value)=>json_decode(Crypt::decryptString($value),true))->all();
        if ($step === 3) {
            $category = $request->validate([
                'category' => ['required', Rule::in(config('delegate_steps.3.2.category.3'))],
                'author' => ['sometimes', 'boolean'],
            ])['category'];
            if (($steps[3]['category'] ?? '') !== $category) unset($steps[3]['proof_status']);
            $steps[3]['category'] = $category;
            if ($request->has('author')) {
                $steps[3]['author'] = $request->boolean('author');
            }
        } elseif ($step === 4) {
            abort_if(empty($steps[3]['author']), 403);
            $ids = $request->validate(['selected'=>'nullable|array','selected.*'=>'string|distinct|max:255'])['selected'] ?? [];
            $count = $this->authorPapers($email)->whereIn('p.paper_id', $ids)->count();
            $steps[4]['extra_paper'] = max(0,(int)ceil($count/2)-1);
        } elseif ($step === 5) {
            $steps[5] = $request->validate(['package'=>['required',Rule::in(config('delegate_steps.5.2.package.3'))]]);
        } else {
            $steps[6] = $request->validate([
                'guest_dinners'=>'nullable|integer|min:0|max:100','transfer'=>'nullable|boolean',
                'transfer_direction'=>'required_if:transfer,1|in:Arrival,Departure,Arrival and departure',
                'hotel'=>'nullable|boolean','room'=>'required_if:hotel,1|in:Deluxe,Deluxe Lake View',
                'arrival'=>'required_if:hotel,1|date_format:Y-m-d','departure'=>'required_if:hotel,1|date_format:Y-m-d|after:arrival',
            ]);
        }
        $quote = \App\Support\RegistrationPricing::quote($steps,$email);
        return response()->json(['total'=>$quote['total']])->header('Cache-Control','private, no-store');
    }

    public function lookup(Request $request)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email && DB::table('delegate_profiles')->where('email', $email)->exists(), 403);
        abort_unless(PaperCoverage::declaredAuthor($email), 403);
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
                if ($id === null || $title === null) throw new \UnexpectedValueException('Invalid paper sheet header');
                $matches = [];
                foreach ($rows as $row) {
                    $paperId = trim($row[$id] ?? '');
                    $paperTitle = trim($row[$title] ?? '');
                    if ($paperTitle !== '' && mb_strtolower($paperId) === mb_strtolower($query)) {
                        $matches[$paperId] = ['paper_id'=>$paperId, 'title'=>$paperTitle];
                    }
                }
                return $target->with('paper_matches', array_values($matches));
            } catch (\Illuminate\Http\Client\HttpClientException|\UnexpectedValueException $error) {
                return $target->withErrors(['lookup'=>$vi ? 'Chưa đọc được Google Sheet. Vui lòng thử lại hoặc liên hệ ban tổ chức.' : 'The paper sheet is unavailable. Please retry or contact the organisers.']);
            }
        }
        $matches = DB::table('accepted_papers')->where('paper_id',$query)
            ->get(['paper_id','title'])->map(fn ($row)=>(array)$row)->all();
        return $target->with('paper_matches', $matches);
    }

    private function authorPapers(string $email)
    {
        return DB::table('accepted_papers as p')->join('accepted_paper_authors as a','a.paper_id','=','p.paper_id')
            ->leftJoin('delegate_profiles as owner','owner.email','=','p.registered_by_email')
            ->leftJoin('delegate_charges as coverage', 'coverage.id', '=', 'p.coverage_charge_id')
            ->where('a.email',$email)->select('p.*','owner.badge_name as owner_name', 'coverage.paid_at as coverage_paid_at')
            ->orderBy('p.paper_id');
    }

    public function save(Request $request, int $step)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email && DB::table('delegate_profiles')->where('email',$email)->exists(), 403);
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $pricing = \App\Support\RegistrationPricing::settings();
        $changeDeadline = \Carbon\CarbonImmutable::parse($pricing['conference_start'], 'Asia/Ho_Chi_Minh')->subDays(3);
        if (now('Asia/Ho_Chi_Minh')->greaterThanOrEqualTo($changeDeadline)
            && DB::table('delegate_charges')->where('email', $email)->whereNotNull('paid_at')->exists()) {
            return back()->withErrors(['registration'=>__('Self-service changes have closed. Contact the organising committee.')]);
        }
        $fields = config("delegate_steps.$step")[2];
        $rules = [];
        foreach ($fields as $key => $field) {
            $rules[$key] = [$field[4] ?? 'nullable', ...match ($field[2]) {
                'select' => [Rule::in($field[3])],
                'checkbox' => ['boolean'],
                'date' => ['date_format:Y-m-d'],
                'email' => ['email','max:254'],
                'number' => ['integer','between:0,'.$pricing['limit']],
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
        if ($step === 5) {
            foreach ([1,2] as $day) {
                $options = array_filter(array_map('trim',preg_split('/\R/',$pricing['workshop_'.$day] ?? '')));
                if ($options) $rules['day_'.$day][] = Rule::in($options);
            }
        }
        if ($step === 5 && $request->input('package') === 'Main') {
            $rules['day_1'] = $rules['day_2'] = ['exclude'];
        }
        if ($step === 5 && in_array($request->input('package'), ['Main + 1 W/T Day','W/T Only (1 day)'], true)) {
            if (!$request->filled('day_2')) $rules['day_1'][] = 'required';
            $rules['day_1'][] = 'prohibits:day_2';
        }
        if ($step === 5 && in_array($request->input('package'), ['Main + 2 W/T Days','W/T Only (2 days)'], true)) {
            $rules['day_1'][] = 'required';
            $rules['day_2'][] = 'required';
        }
        if ($step === 5 && str_starts_with((string) $request->input('package'), 'W/T Only')) {
            $rules['doctoral_consortium'][] = 'prohibited';
        }
        if ($step === 3) $rules['invitation_code'][] = 'required_if:category,Invited/Scholarship';
        if ($step === 4) $rules['author'] = ['sometimes', 'boolean'];
        if ($step === 6) {
            $rules['transfer_direction'][] = 'required_if:transfer,1';
            $rules['departure'][] = 'after:arrival';
            if ($request->boolean('hotel') && !\App\Support\RegistrationPricing::hotelOpen($pricing)) {
                return back()->withInput()->withErrors(['room' => __('Hotel booking is unavailable.')]);
            }
            foreach (['transfer_type','transfer_direction','flight_number','flight_date','flight_time'] as $key) {
                array_unshift($rules[$key], 'exclude_unless:transfer,1');
            }
            if (!$request->boolean('dinner_enabled') && $request->has('service_cards')) {
                unset($rules['guest_dinners'], $rules['companions']);
            } elseif ($request->boolean('dinner_enabled')) {
                $guestCount = max(0, $request->integer('guest_dinners'));
                $rules['guests'] = ['required', 'array', 'size:'.$guestCount];
                $rules['guests.*'] = ['array:name,diet'];
                $rules['guests.*.name'] = ['required', 'string', 'max:255'];
                $rules['guests.*.diet'] = ['nullable', 'string', 'max:255'];
                $rules['guest_dinners'] = ['required','integer','between:1,'.$pricing['limit']];
            }
        }
        if ($step === 7) {
            foreach (['conduct','terms','privacy'] as $key) $rules[$key] = ['accepted'];
            foreach (['dob','gender','nationality','arrival_date','departure_date','port'] as $key) {
                array_unshift($rules[$key], 'exclude_unless:visa,1');
                $rules[$key][] = 'required_if:visa,1';
            }
            $rules['before_payment'] = ['exclude_unless:visa,1','nullable','boolean'];
            $rules['dob'][] = 'before:today';
            $rules['departure_date'][] = 'after_or_equal:arrival_date';
            $rules['allergies'][] = 'required_if:diet,Allergy';
        }
        $needsProof = $step === 3 && in_array($request->input('category'), ['Student','Retired','Student/Retired','Local / LMIC'], true);
        $usesInstitutionalEmail = $needsProof && $request->input('category') === 'Local / LMIC'
            && $request->input('proof_method') === 'institutional_email';
        if ($needsProof) {
            $previous = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->value('payload');
            $oldProof = $previous ? json_decode(Crypt::decryptString($previous), true, flags: JSON_THROW_ON_ERROR) : [];
            if (($oldProof['category'] ?? null) !== $request->input('category')) {
                $oldProof = [];
            }
            $proof = $oldProof['proof_path'] ?? null;
            $rules['proof_method'] = ['nullable', Rule::in($request->input('category') === 'Local / LMIC' ? ['file', 'institutional_email'] : ['file'])];
            if (!$usesInstitutionalEmail) {
                $rules['proof'] = [$proof ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
            }
        }
        // Passport fields must never enter the unencrypted session as flashed input.
        $validator = validator($request->all(), $rules);
        if ($validator->fails()) {
            $response = back()->withErrors($validator);
            if ($step === 7) return $response->withInput($request->only(['visa','logistics_form','conduct','terms','privacy','attendee_list','sponsors','photos','volunteer','wheelchair','interpreter','nursing']));
            if ($step === 8) return $response->withInput($request->only(array_keys($fields)));
            if ($step === 4) return $response->withInput($request->only([...array_keys($fields), 'author', 'selected', 'paper_presenters']));
            return $step === 6 ? $response->withInput($request->only([...array_keys($fields), 'service_cards','dinner_enabled'])) : $response->withInput($request->only(array_keys($fields)));
        }
        $data = $validator->validated();
        if ($step === 4 && !$request->has('author')) {
            $data['author'] = PaperCoverage::declaredAuthor($email);
        }
        if ($step === 3 && !$request->has('author')) {
            $previous = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->value('payload');
            $data['author'] = $previous ? (bool) (json_decode(Crypt::decryptString($previous), true)['author'] ?? false) : false;
        }
        if ($step === 6 && !empty($data['guest_dinners']) && config('aamas.payments_enabled')
            && $data['guest_dinners'] > \App\Support\RegistrationPricing::remainingGalaTickets($pricing)) {
            return back()->withInput($request->only([...array_keys($fields), 'service_cards', 'dinner_enabled', 'guests']))
                ->withErrors(['guest_dinners' => __('Not enough additional Gala Dinner tickets remain.')]);
        }
        if ($step === 6 && !empty($data['hotel']) && config('aamas.payments_enabled')) {
            $available = \App\Support\RegistrationPricing::availableHotelRooms($data['arrival'], $data['departure'], $pricing);
            if ($available[$data['room']] === 0) {
                $otherRoom = $data['room'] === 'Deluxe' ? 'Deluxe Lake View' : 'Deluxe';
                $message = $available[$otherRoom] > 0
                    ? __('This room is sold out for your stay. Try :room.', ['room' => $otherRoom])
                    : __('No rooms are available for these dates.');

                return back()->withInput($request->only([...array_keys($fields), 'service_cards', 'dinner_enabled', 'guests']))
                    ->withErrors(['room' => $message]);
            }
        }
        $paidProgramme = $step === 5 && DB::table('delegate_charges')->where('email', $email)
            ->where('invoice_ref', 'like', 'AAMAS27-%')->whereNotNull('paid_at')->exists();
        if ($paidProgramme) {
            $savedProgramme = DB::table('delegate_draft_steps')->where(['email' => $email, 'step' => 5])->value('payload');
            $current = $savedProgramme ? json_decode(Crypt::decryptString($savedProgramme), true, flags: JSON_THROW_ON_ERROR) : [];
            if (($current['package'] ?? '') !== $data['package']
                || (bool) ($current['day_1'] ?? false) !== (bool) ($data['day_1'] ?? false)
                || (bool) ($current['day_2'] ?? false) !== (bool) ($data['day_2'] ?? false)) {
                return back()->withErrors(['package' => __('To change your package or attendance days, send a request in My Registration.')]);
            }
        }
        if ($step === 7) {
            $data['consent_version'] = $pricing['consent_version'];
            $data['consented_at'] = now()->toIso8601String();
        }
        if ($step === 7 && !$request->boolean('visa')) {
            unset($data['before_payment']);
        }
        if ($step === 3 && $data['category'] === 'Student' && DB::table('accepted_papers')->where('registered_by_email',$email)->exists()) {
            $previous = DB::table('delegate_draft_steps')->where(['step'=>3,'email'=>$email])->value('payload');
            if ($previous && (json_decode(Crypt::decryptString($previous),true)['category'] ?? '') !== 'Student') {
                return back()->withErrors(['category'=>__('Transfer paper coverage before downgrading to Student.')]);
            }
        }
        if ($step === 3) {
            $codes = \App\Support\RegistrationPricing::codes($pricing);
            $codeErrors = [];
            foreach (['discount_code','invitation_code'] as $field) {
                if (empty($data[$field])) continue;
                $entry = $codes[$data[$field]] ?? null;
                if (!$entry) $codeErrors[$field] = __('Unrecognised code.');
                elseif ($entry['email'] && $entry['email'] !== strtolower($email)) $codeErrors[$field] = __('This code was issued to another email.');
            }
            if ($codeErrors) return back()->withInput()->withErrors($codeErrors);
        }
        if ($step === 5 && !empty($data['doctoral_consortium'])) {
            if (!\App\Support\RegistrationPricing::selectedForDoctoralConsortium($email, $pricing)) return back()->withInput()->withErrors(['doctoral_consortium'=>__('Doctoral Consortium selection has not been confirmed for this email.')]);
        }
        if ($step === 4 && !empty($data['author'])) {
            $ids = $request->validate(['selected'=>'nullable|array','selected.*'=>'string|distinct|max:255'])['selected'] ?? [];
            $papers = $this->authorPapers($email)->whereIn('p.paper_id',$ids)->get();
            abort_unless($papers->count() === count($ids), 422);
            if ($papers->contains(fn ($p) => $p->registered_by_email && $p->registered_by_email !== $email)) {
                return back()->withErrors(['selected'=>$request->query('lang') === 'vi' ? 'Một bài đã được đồng tác giả đăng ký. Hãy kiểm tra lại danh sách.' : 'A co-author has already registered one of these papers. Please review your selection.']);
            }
            $categoryPayload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->value('payload');
            $category = $categoryPayload ? json_decode(Crypt::decryptString($categoryPayload),true)['category'] ?? null : null;
            if ($category && $papers->contains(PaperCoverage::isMainTrack(...)) && $pricing['main_policy'] !== 'pending' && !\App\Support\RegistrationPricing::eligibleForMainPaper($category, $pricing)) {
                return back()->withErrors(['selected'=>__('Upgrade to Regular, or ask a co-author to cover this paper.')]);
            }
            $presenters = $request->validate(['paper_presenters'=>'nullable|array','paper_presenters.*'=>'nullable|string|max:255'])['paper_presenters'] ?? [];
            $data['paper_presenters'] = array_intersect_key($presenters,array_flip($ids));
            $data['selected'] = $ids;
            $data['main'] = $papers->contains(PaperCoverage::isMainTrack(...));
            $data['extra_paper'] = max(0, (int) ceil($papers->count() / 2) - 1);
        }
        if ($step === 3 && !empty($data['author']) && $pricing['main_policy'] !== 'pending'
            && !\App\Support\RegistrationPricing::eligibleForMainPaper($data['category'], $pricing)) {
            $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->value('payload');
            if ($payload && (json_decode(Crypt::decryptString($payload),true)['main'] ?? false)) {
                return back()->withErrors(['category'=>__('Upgrade to Regular, or ask a co-author to cover this paper.')]);
            }
        }
        if ($step === 5 && str_starts_with($data['package'], 'W/T Only') && PaperCoverage::declaredAuthor($email)) {
            $payload = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->value('payload');
            if ($payload && (json_decode(Crypt::decryptString($payload),true)['main'] ?? false)) {
                return back()->withErrors(['package'=>__('Main-track papers require a Main Conference package.')]);
            }
        }
        if ($needsProof) {
            $changed = false;
            if ($usesInstitutionalEmail) {
                $data['proof_method'] = 'institutional_email';
                $data['proof_email'] = $email;
                $changed = ($oldProof['proof_email'] ?? null) !== $email;
            } elseif ($request->hasFile('proof')) {
                $proof = $request->file('proof')->store('delegate-evidence','local');
                abort_unless($proof, 503);
                $changed = true;
            }
            if (!$usesInstitutionalEmail) {
                $data['proof_method'] = 'file';
                $data['proof_path'] = $proof;
            }
            unset($data['proof']);
            $data['proof_status'] = $changed ? 'pending' : ($oldProof['proof_status'] ?? 'pending');
            if (!$changed && isset($oldProof['proof_reason'])) {
                $data['proof_reason'] = $oldProof['proof_reason'];
            }
        }
        $firstBillingSave = $step === 8 && !DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>8])->exists();
        DB::transaction(function () use ($email,$step,$data) {
            if ($step === 4) {
                $priorCategory = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->lockForUpdate()->value('payload');
                $categoryData = $priorCategory ? json_decode(Crypt::decryptString($priorCategory), true) : [];
                $categoryData['author'] = (bool) $data['author'];
                DB::table('delegate_draft_steps')->upsert([[
                    'email'=>$email,'step'=>3,'payload'=>Crypt::encryptString(json_encode($categoryData,JSON_THROW_ON_ERROR)),
                    'created_at'=>now(),'updated_at'=>now(),
                ]], ['email','step'], ['payload','updated_at']);
                unset($data['author']);
            }
            if ($step === 4) {
                DB::table('delegate_profiles')->where('email',$email)->lockForUpdate()->first();
                $prior = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4])->lockForUpdate()->first();
                $priorData = $prior ? json_decode(Crypt::decryptString($prior->payload),true) : [];
                $data['paper_reviews'] = $priorData['paper_reviews'] ?? [];
                $requests = trim(($priorData['paper_ids'] ?? '')."\n".($data['paper_ids'] ?? ''));
                $data['paper_ids'] = implode("\n", array_unique(preg_split('/\R/', $requests, flags:PREG_SPLIT_NO_EMPTY)));
            }
            DB::table('delegate_draft_steps')->upsert([[
                'email'=>$email,'step'=>$step,'payload'=>Crypt::encryptString(json_encode($data,JSON_THROW_ON_ERROR)),
                'created_at'=>now(),'updated_at'=>now(),
            ]], ['email','step'], ['payload','updated_at']);
        },3);
        if ($step === 8 && $request->input('action') === 'checkout') {
            if (!config('aamas.payments_enabled')) {
                return back()->withErrors(['checkout' => __('Your draft is saved. Payment will open once the organising committee approves the fee schedule.')]);
            }

            return $this->checkout($request, $email);
        }
        if ($firstBillingSave) {
            RegistrationNotices::draftSaved($email, app()->getLocale());
        }
        Log::channel('registration')->info('draft.step_saved', ['email'=>$email, 'step'=>$step]);
        $lang = $request->query('lang') === 'vi' ? 'vi' : 'en';
        $next = $step === 4 ? ($request->has('author') ? 3 : 5)
            : ($step === 3 && $request->has('author') && !empty($data['author']) ? 4 : ($step === 3 ? 5 : $step + 1));
        return $step === 8 ? redirect()->route('delegate.submitted', compact('lang'))
            : redirect()->route('draft.edit', ['step' => $next, 'lang' => $lang]);
    }

    private function checkout(Request $request, string $email)
    {
        $lang = app()->getLocale();
        $exchange = \App\Support\RegistrationPricing::exchangeRate(\App\Support\RegistrationPricing::settings());
        $charge = DB::transaction(function () use ($email,$exchange) {
            $profile = DB::table('delegate_profiles')->where('email',$email)->lockForUpdate()->first();
            $reference = sprintf('AAMAS27-%06d',$profile->id);
            $steps = DB::table('delegate_draft_steps')->where('email',$email)->lockForUpdate()->pluck('payload','step')
                ->map(fn ($payload)=>json_decode(Crypt::decryptString($payload),true))->all();
            if (empty($steps[3]['author'])) {
                unset($steps[4]);
            }
            $choices = ['category'=>$steps[3]['category'] ?? '', 'discount'=>$steps[3]['discount_code'] ?? '',
                'package'=>$steps[5]['package'] ?? '', 'services'=>$steps[6] ?? [], 'papers'=>$steps[4]['selected'] ?? [],'billing'=>$steps[8] ?? []];
            $existing = DB::table('delegate_charges')->where('invoice_ref',$reference)->first();
            if ($existing) {
                if (!$existing->paid_at && now()->subDays(10)->gt($existing->created_at)) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('The payment hold has expired. Contact the organising committee.')]);
                }
                $issued = $existing->invoice_snapshot ? json_decode(Crypt::decryptString($existing->invoice_snapshot),true) : [];
                if (isset($issued['choices']) && $issued['choices'] != $choices) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Contact registration support to adjust the issued invoice.')]);
                }
                return $existing;
            }

            $logistics = $steps[7] ?? [];
            if (empty($steps[3]['category']) || empty($steps[5]['package']) || empty($logistics['terms']) || empty($logistics['privacy']) || empty($logistics['conduct'])) {
                throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Complete the category, package and consent steps before payment.')]);
            }
            $settings = \App\Support\RegistrationPricing::settings();
            $testMode = \App\Support\RegistrationPricing::testCheckout() !== null;
            $groupMember = DB::table('registration_group_members')->where('email',$email)->first();
            if ($groupMember && ($steps[3]['category'] !== $groupMember->category || $steps[5]['package'] !== $groupMember->package)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Your group order covers').' · '.$groupMember->category.' · '.$groupMember->package]);
            }
            if ($groupMember && !DB::table('registration_groups as g')->join('delegate_charges as c','c.id','=','g.charge_id')
                ->where('g.id',$groupMember->group_id)->whereNotNull('c.paid_at')->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Your group payment is awaiting confirmation.')]);
            }
            $quote = \App\Support\RegistrationPricing::quote($steps,$email);
            if (!$testMode && !$settings['rates_approved']) {
                throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Your draft is saved. Payment will open once the organising committee approves the fee schedule.')]);
            }
            if ($quote['total'] === null) {
                throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Your draft is saved. A price is missing for an item in your registration.')]);
            }
            if ($exchange === null) {
                throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('The Vietcombank exchange rate is temporarily unavailable. Please try again shortly.')]);
            }
            $papers = $steps[4]['selected'] ?? [];
            if (!$testMode && $quote['total'] > 0 && (($steps[8]['payment_method'] === 'International bank transfer' && empty($settings['swift'])) ||
                ($steps[8]['payment_method'] === 'Domestic bank transfer' && empty($settings['vietqr'])))) {
                throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Bank transfer instructions await confirmation.')]);
            }
            if ($papers) {
                \App\Support\RegistrationPricing::releaseExpiredPaperHolds();
                $records = DB::table('accepted_papers')->whereIn('paper_id',$papers)->orderBy('paper_id')->lockForUpdate()->get();
                if ($records->count() !== count($papers) || $records->contains(fn ($p)=>$p->registered_by_email && $p->registered_by_email !== $email)) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Review paper coverage before payment.')]);
                }
                if ($records->contains(PaperCoverage::isMainTrack(...)) && (str_starts_with($steps[5]['package'],'W/T Only') ||
                    !\App\Support\RegistrationPricing::eligibleForMainPaper($steps[3]['category'], $settings))) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Main-track coverage requires an eligible category and Main package under the confirmed author policy.')]);
                }
            }
            // Serialise inventory checks across payers before reserving any room nights or Gala tickets.
            DB::table('registration_settings')->where('key','registration')->lockForUpdate()->first();
            $allocations = [];
            $services = $steps[6] ?? [];
            if (!$testMode && !empty($services['guest_dinners'])) {
                $allocations[] = ['Gala','2027-05-05',(int)$services['guest_dinners'],$settings['gala_stock']];
            }
            if (!$testMode && !empty($services['hotel'])) {
                if (!\App\Support\RegistrationPricing::hotelOpen($settings)) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Hotel booking is unavailable.')]);
                }
                $checkIn = \Carbon\CarbonImmutable::parse($services['arrival']);
                $checkOut = \Carbon\CarbonImmutable::parse($services['departure']);
                if ($checkOut->diffInDays($checkIn, true) > 366) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Review the hotel arrival and departure dates.')]);
                }
                for ($day = $checkIn; $day < $checkOut; $day = $day->addDay()) {
                    $allocations[] = [$services['room'],$day->toDateString(),1,$settings[$services['room'] === 'Deluxe' ? 'deluxe_stock' : 'lake_stock']];
                }
            }
            foreach ($allocations as [$item,$day,$quantity,$capacity]) {
                $used = DB::table('registration_allocations as a')->join('delegate_charges as c','c.id','=','a.charge_id')
                    ->where(['a.item'=>$item,'a.day'=>$day])->where(fn ($q)=>$q->whereNotNull('c.paid_at')->orWhere('a.expires_at','>',now()))->lockForUpdate()->get()->sum('quantity');
                if (!is_numeric($capacity) || $used+$quantity > $capacity) throw \Illuminate\Validation\ValidationException::withMessages(['checkout'=>__('Unavailable').' · '.$item.' · '.$day]);
            }
            $snapshot = ['choices'=>$choices,'billing'=>$steps[8],'package'=>$steps[5]['package'],'services'=>$steps[6] ?? [],'papers'=>$papers,
                'extra_paper'=>$steps[4]['extra_paper'] ?? 0,'quote'=>$quote,'exchange_rate'=>$exchange,'swift'=>$settings['swift'],'vietqr'=>$settings['vietqr'],
                'lang'=>app()->getLocale(), 'test_mode' => $testMode];
            $bankTransfer = $quote['total'] > 0 && $steps[8]['payment_method'] !== 'International card';
            $id = DB::table('delegate_charges')->insertGetId(['email'=>$email,'invoice_ref'=>$reference,
                'amount_vnd'=>round($quote['total']*$exchange), 'paid_at'=>$quote['total'] == 0 ? now() : null,
                'transfer_hold_until' => $bankTransfer ? now()->addDays(10) : null,
                'invoice_snapshot'=>Crypt::encryptString(json_encode($snapshot,JSON_THROW_ON_ERROR)), 'created_at'=>now(),'updated_at'=>now()]);
            if (!$testMode && $papers) {
                DB::table('accepted_papers')->whereIn('paper_id', $papers)
                    ->update(['registered_by_email' => $email, 'coverage_charge_id' => $id]);
            }
            if ($bankTransfer) {
                $lang = app()->getLocale();
                dispatch(fn () => RegistrationNotices::bankOrder($id, $lang))->afterCommit();
            } elseif ($quote['total'] == 0) {
                $lang = app()->getLocale();
                dispatch(fn () => RegistrationNotices::paymentConfirmed($id, $lang))->afterCommit();
            } else {
                $lang = app()->getLocale();
                dispatch(fn () => RegistrationNotices::cardOrder($id, $lang))->afterCommit();
            }
            foreach ($allocations as [$item,$day,$quantity]) {
                DB::table('registration_allocations')->insert(['charge_id'=>$id,'item'=>$item,'day'=>$day,'quantity'=>$quantity,'expires_at'=>now()->addDays(10)]);
            }
            return DB::table('delegate_charges')->find($id);
        },3);
        if ($charge->paid_at) return redirect()->route('delegate.confirmation',[$charge->id,'lang'=>$lang]);
        if ($request->input('payment_method') === 'International card' && config('onepay.merchant') && config('onepay.access_code') && config('onepay.secret')) {
            return app(OnepayController::class)->start($request,$charge->id);
        }
        return redirect()->route('draft.edit',['step'=>8,'lang'=>$lang]);
    }
}
