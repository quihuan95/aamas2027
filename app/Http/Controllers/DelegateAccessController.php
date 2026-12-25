<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class DelegateAccessController extends Controller
{
    public function resendEmail(Request $request, int $charge)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        $bill = DB::table('delegate_charges')->where(['id'=>$charge, 'email'=>$email])->firstOrFail();
        $lang = $request->query('lang') === 'vi' ? 'vi' : 'en';
        $snapshot = $bill->invoice_snapshot
            ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($bill->invoice_snapshot), true) : [];
        if ($bill->paid_at) \App\Mail\RegistrationNotices::paymentConfirmed($charge, $lang);
        elseif (in_array($snapshot['billing']['payment_method'] ?? '', ['International bank transfer','Domestic bank transfer'], true)) {
            \App\Mail\RegistrationNotices::bankOrder($charge, $lang);
        } else \App\Mail\RegistrationNotices::cardOrder($charge, $lang);

        return redirect()->route('delegate.account', ['lang'=>$lang])->with('email_resent', true);
    }

    public function account(Request $request)
    {
        $locale = $request->query('lang') === 'vi' ? 'vi' : 'en';
        app()->setLocale($locale);
        $email = $request->session()->get('delegate_email');
        if (! $email) {
            $invoice = $request->integer('invoice');
            if ($invoice > 0) {
                $request->session()->put('registration_next_invoice', $invoice);
            }
            return redirect()->route('delegate.show', ['lang' => $locale, 'next' => 'account']);
        }
        $invoice = $request->integer('invoice') ?: $request->session()->pull('registration_next_invoice');
        if ($invoice && DB::table('delegate_charges')->where(['id' => $invoice, 'email' => $email])->exists()) {
            return redirect()->route('delegate.invoice', [$invoice, 'lang' => $locale]);
        }

        $profile = DB::table('delegate_profiles')->where('email', $email)->first();

        $charges = Schema::hasTable('delegate_charges')
            ? DB::table('delegate_charges')->where('email', $email)->orderByDesc('id')->get()
            : null;

        $letter = Schema::hasTable('delegate_visa_letters') ? DB::table('delegate_visa_letters')->where('email',$email)->where('path', '!=', '')->first() : null;
        $changes = $charges?->isNotEmpty() ? DB::table('registration_change_requests')->whereIn('charge_id', $charges->pluck('id'))
            ->latest('id')->get(['charge_id', 'kind', 'status'])->groupBy('charge_id') : collect();
        $showPaperStep = $profile && \App\Support\PaperCoverage::declaredAuthor($email);

        return response()->view('registration.account', compact('email','profile','charges','letter','changes','showPaperStep'))->header('Cache-Control','private, no-store');
    }

    public function visaLetter(Request $request)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email,403);
        $letter = DB::table('delegate_visa_letters')->where('email',$email)->where('path', '!=', '')->firstOrFail();
        return \Illuminate\Support\Facades\Storage::disk('local')->download($letter->path,'AAMAS-2027-invitation.pdf',['Cache-Control'=>'private, no-store']);
    }

    public function verifyLetter(string $token)
    {
        $letter = DB::table('delegate_visa_letters')->where('verification',$token)->where('path', '!=', '')->firstOrFail();
        return response('AAMAS 2027 · Visa invitation issued · '.$letter->updated_at,200,['Content-Type'=>'text/plain; charset=UTF-8','Cache-Control'=>'no-store']);
    }

    private function paidCharge(Request $request, int $id): object
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        return DB::table('delegate_charges')->where('id', $id)->where('email', $email)
            ->whereNotNull('paid_at')->firstOrFail();
    }

    private function registrationId(string $email): ?string
    {
        $id = DB::table('delegate_profiles')->where('email', $email)->value('id');
        return $id ? sprintf('AAMAS27-%06d', $id) : null;
    }

    private function attendanceRegistrationId(object $charge): ?string
    {
        if (\Illuminate\Support\Str::startsWith($charge->invoice_ref, ['AAMAS27-G', 'UPGRADE-'])) {
            return null;
        }

        return $this->registrationId($charge->email);
    }

    public function submitted(Request $request)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        abort_unless(DB::table('delegate_draft_steps')->where(['email'=>$email, 'step'=>8])->exists(), 404);
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $charge = Schema::hasTable('delegate_charges')
            ? DB::table('delegate_charges')->where(['email' => $email, 'invoice_ref' => $this->registrationId($email)])->first()
            : null;
        if ($charge?->paid_at) {
            return redirect()->route('delegate.confirmation', ['charge'=>$charge->id,'lang'=>app()->getLocale()]);
        }
        return response()->view('registration.confirmation', ['charge' => null, 'registrationId' => null])
            ->header('Cache-Control','private, no-store');
    }

    public function document(Request $request, int $charge, string $kind)
    {
        $paid = $this->paidCharge($request, $charge);
        $registrationId = $this->attendanceRegistrationId($paid);
        abort_unless($registrationId, 404);
        if ($kind === 'qr') {
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(new \BaconQrCode\Renderer\RendererStyle\RendererStyle(320),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd());
            $contents = (new \BaconQrCode\Writer($renderer))->writeString($registrationId);
            $type = 'image/svg+xml';
            $filename = 'AAMAS-2027-QR.svg';
        } else {
            $settings = \App\Support\RegistrationPricing::settings();
            $start = \Carbon\CarbonImmutable::parse($settings['conference_start'])->format('Ymd');
            $end = \Carbon\CarbonImmutable::parse($settings['conference_end'])->addDay()->format('Ymd');
            $contents = implode("\r\n", ['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//AAMAS//Conference//EN',
                'BEGIN:VEVENT','UID:aamas2027-conference@aamas2027.org','DTSTAMP:'.gmdate('Ymd\THis\Z'),
                'DTSTART;VALUE=DATE:'.$start,'DTEND;VALUE=DATE:'.$end,'SUMMARY:AAMAS 2027',
                'LOCATION:JW Marriott Hotel Hanoi','END:VEVENT','END:VCALENDAR','']);
            $type = 'text/calendar; charset=UTF-8';
            $filename = 'AAMAS-2027.ics';
        }
        return response($contents)->withHeaders(['Content-Type'=>$type,'Content-Disposition'=>'attachment; filename="'.$filename.'"','Cache-Control'=>'private, no-store']);
    }

    public function confirmation(Request $request, int $charge)
    {
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $paid = $this->paidCharge($request,$charge);
        $snapshot = $paid->invoice_snapshot ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($paid->invoice_snapshot), true) : [];
        $registrationId = $this->attendanceRegistrationId($paid);
        $hasLetter = (bool) $registrationId && DB::table('delegate_visa_letters')
            ->where('email',$paid->email)->where('path', '!=', '')->exists();

        return response()->view('registration.confirmation', ['hasLetter'=>$hasLetter,'snapshot'=>$snapshot,'charge'=>$paid,'registrationId'=>$registrationId])
            ->header('Cache-Control','private, no-store');
    }

    public function invoice(Request $request, int $charge)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        $invoice = DB::table('delegate_charges')->where('id', $charge)->where('email', $email)->firstOrFail();
        $snapshot = $invoice->invoice_snapshot ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($invoice->invoice_snapshot), true) : [];
        $billing = $snapshot['billing'] ?? [];
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $paymentStatus = DB::table('onepay_attempts')->where('charge_id', $charge)->orderByDesc('reference')->value('status');
        $expired = $invoice->transfer_hold_until && now()->greaterThanOrEqualTo($invoice->transfer_hold_until);
        $canPayCard = config('aamas.payments_enabled') && config('onepay.merchant') && config('onepay.access_code')
            && config('onepay.secret') && !$invoice->paid_at && $invoice->amount_vnd > 0 && $paymentStatus !== 'processing'
            && !in_array($billing['payment_method'] ?? '', ['International bank transfer', 'Domestic bank transfer'], true)
            && (!$invoice->invoice_snapshot || now()->subDays(10)->lessThanOrEqualTo($invoice->created_at));

        return response()->view('registration.invoice', compact('invoice','billing','snapshot','paymentStatus','expired','canPayCard'))
            ->header('Cache-Control','private, no-store');
    }

    public function receipt(Request $request, int $charge)
    {
        $paid = $this->paidCharge($request,$charge);
        $snapshot = $paid->invoice_snapshot
            ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($paid->invoice_snapshot), true) : [];
        $title = !empty($snapshot['test_mode']) ? 'AAMAS 2027 — TEST receipt — No real payment' : 'AAMAS 2027 — Payment receipt';
        $text = implode("\n", [$title, $paid->invoice_ref, $paid->email,
            number_format($paid->amount_vnd).' VND', 'Paid: '.$paid->paid_at]);
        return response($text)->withHeaders(['Content-Type'=>'text/plain; charset=UTF-8',
            'Content-Disposition'=>'attachment; filename="AAMAS-receipt-'.$charge.'.txt"', 'Cache-Control'=>'private, no-store']);
    }

    public function show(Request $request)
    {
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $email = $request->session()->get('delegate_email');
        if ($request->query('next') === 'group') $request->session()->put('registration_next','group');
        $profile = $email ? DB::table('delegate_profiles')->where('email', $email)->first() : null;
        $matchedAuthor = $email && Schema::hasTable('accepted_paper_authors')
            && DB::table('accepted_paper_authors')->where('email', $email)->exists();

        return response()->view('registration.profile', compact('email','profile','matchedAuthor'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function affiliations(Request $request)
    {
        abort_unless($request->session()->has('delegate_email'),403);
        $query = $request->validate(['q'=>'required|string|min:3|max:150'])['q'];
        try {
            $names = \Illuminate\Support\Facades\Cache::remember('ror:'.sha1($query),86400,function () use ($query) {
                $items = \Illuminate\Support\Facades\Http::acceptJson()->timeout(4)
                    ->get('https://api.ror.org/v2/organizations',['query'=>$query])->throw()->json('items',[]);
                return collect($items)->take(8)->map(fn ($item)=>collect($item['names'] ?? [])
                    ->first(fn ($name)=>in_array('ror_display',$name['types'] ?? []))['value'] ?? null)->filter()->values()->all();
            });
        } catch (\Illuminate\Http\Client\HttpClientException) {
            $names = [];
        }
        return response()->json($names);
    }

    public function send(Request $request)
    {
        $previous = $request->session()->get('delegate_challenge');
        $resend = $request->boolean('resend');
        if ($resend && !$previous) {
            return back()->withErrors(['email' => 'Enter your email address to request a code.']);
        }
        $email = $resend ? $previous['email'] : strtolower($request->validate(['email' => 'required|email|max:254'])['email']);
        if (($previous['email'] ?? null) === $email && ($previous['resend_at'] ?? 0) > now()->timestamp) {
            return back();
        }
        do {
            $code = (string) random_int(100000, 999999);
        } while ($resend && Hash::check($code, $previous['hash']));
        Mail::send(['mail.delegate', 'mail.delegate-text'], compact('code'), function ($message) use ($email) {
            $message->to($email)->subject('AAMAS 2027 · Your verification code');
        });
        $request->session()->put('delegate_challenge', [
            'email' => $email, 'hash' => Hash::make($code), 'resend_at' => now()->addSeconds(30)->timestamp, 'expires' => now()->addMinutes(10)->timestamp,
        ]);

        Log::channel('registration')->info($resend ? 'otp.resent' : 'otp.requested', ['email'=>$email]);
        return $resend ? back()->with('code_resent', true) : back();
    }

    public function verify(Request $request)
    {
        $code = $request->validate(['code' => 'required|digits:6'])['code'];
        $challenge = $request->session()->get('delegate_challenge');
        if (! $challenge || $challenge['expires'] <= now()->timestamp || ! Hash::check($code, $challenge['hash'])) {
            Log::channel('registration')->notice('otp.verification_failed', ['email'=>$challenge['email'] ?? null]);
            return back()->withErrors(['code' => 'Invalid or expired code / Mã sai hoặc hết hạn.']);
        }
        $request->session()->forget('delegate_challenge');
        $request->session()->regenerate();
        $request->session()->put('delegate_email', $challenge['email']);
        Log::channel('registration')->info('otp.verified', ['email'=>$challenge['email']]);
        if ($request->input('next') === 'account') {
            return redirect()->route('delegate.account', ['lang' => $request->input('lang') === 'vi' ? 'vi' : 'en']);
        }
        if ($request->session()->pull('registration_next') === 'group') {
            return redirect()->route('group.show', ['lang' => $request->input('lang') === 'vi' ? 'vi' : 'en']);
        }

        return back();
    }

    public function save(Request $request)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        $orcid = $request->input('orcid');
        if (is_string($orcid)) {
            $compact = strtoupper(str_replace([' ', '-'], '', $orcid));
            if (preg_match('/^[0-9]{15}[0-9X]$/D', $compact)) {
                $request->merge(['orcid' => implode('-', str_split($compact, 4))]);
            }
        }
        $phone = $request->input('phone');
        if (is_string($phone) && $phone !== '') {
            $digits = preg_replace('/[ ()-]/', '', $phone);
            if ($request->input('country') === 'VN' && preg_match('/^0[1-9][0-9]{8,9}$/D', $digits)) {
                $digits = '+84'.substr($digits, 1);
            }
            if ($digits !== '') {
                $request->merge(['phone' => $digits]);
            }
        }
        $preferences = config('profile_preferences');
        $rules = [];
        foreach ($preferences as $field => $choices) {
            $rules[$field] = ['sometimes', 'required', \Illuminate\Validation\Rule::in([...array_keys($choices), 'Other'])];
            $rules[$field.'_other'] = ["exclude_unless:$field,Other", 'required', 'string', 'max:1000'];
        }
        $data = $request->validate([
            'given_name'=>'required|string|max:255',
            'family_name'=>'required|string|max:255',
            'badge_name' => 'required|string|max:30',
            'affiliation' => 'required|string|max:255',
            'country' => ['required', \Illuminate\Validation\Rule::in(config('aamas.countries'))],
            'position' => 'nullable|string|max:255',
            'gala_dinner' => 'sometimes|in:yes,no',
            ...$rules,
            'orcid' => ['nullable', 'regex:/^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/'],
            'phone' => ['nullable','string','regex:/^\+[1-9][0-9]{1,14}$/D'],
        ], ['gala_dinner.required' => $request->query('lang') === 'vi'
            ? 'Vui lòng chọn Có hoặc Không cho Gala Dinner.' : 'Please select Yes or No for the Gala Dinner.',
            'phone.regex' => $request->query('lang') === 'vi'
            ? 'Nhập số có mã quốc gia (ví dụ +84 912 345 678). Nếu chọn Việt Nam, bạn cũng có thể nhập 0912 345 678.'
            : 'Include the country code (e.g. +84 912 345 678). For Vietnam, you can also enter 0912 345 678.']);
        foreach ($preferences as $field => $choices) {
            if (($data[$field] ?? null) === 'Other') {
                $data[$field] = $data[$field.'_other'];
                unset($data[$field.'_other']);
            }
        }
        $data['position'] ??= '';
        $data['full_name'] = $data['given_name'].' '.$data['family_name'];
        DB::table('delegate_profiles')->upsert([
            $data + ['given_name'=>'', 'family_name'=>'', 'email' => $email, 'created_at' => now(), 'updated_at' => now()],
        ], ['email'], [...array_keys($data), 'updated_at']);

        Log::channel('registration')->info('profile.saved', ['email'=>$email]);

        if ($request->session()->pull('registration_next') === 'group') {
            return redirect()->route('group.show',['lang'=>$request->query('lang') === 'vi' ? 'vi' : 'en']);
        }
        return redirect()->route('draft.edit', ['step'=>4,'lang'=>$request->query('lang') === 'vi' ? 'vi' : 'en'])->with('saved', true);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['delegate_email', 'delegate_challenge', 'otp_retry_at','delegate_orcid','delegate_oauth','registration_next_invoice']);
        $request->session()->regenerate();

        return back();
    }
}
