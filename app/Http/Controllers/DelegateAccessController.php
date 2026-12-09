<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class DelegateAccessController extends Controller
{
    public function account(Request $request)
    {
        $locale = $request->query('lang') === 'vi' ? 'vi' : 'en';
        app()->setLocale($locale);
        $email = $request->session()->get('delegate_email');
        if (! $email) {
            return redirect()->route('delegate.show', ['lang' => $locale, 'next' => 'account']);
        }

        $profile = DB::table('delegate_profiles')->where('email', $email)->first();

        $charges = Schema::hasTable('delegate_charges')
            ? DB::table('delegate_charges')->where('email', $email)->orderByDesc('id')->get()
            : null;

        return view('registration.account', compact('email', 'profile', 'charges'));
    }

    public function show(Request $request)
    {
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $email = $request->session()->get('delegate_email');
        $profile = $email ? DB::table('delegate_profiles')->where('email', $email)->first() : null;

        return view('registration.profile', compact('email', 'profile'));
    }

    public function send(Request $request)
    {
        $email = strtolower($request->validate(['email' => 'required|email|max:254'])['email']);
        $code = (string) random_int(100000, 999999);
        Mail::raw("AAMAS 2027\nYour sign-in code / Mã đăng nhập: {$code}\nValid for 10 minutes / Có hiệu lực trong 10 phút.", function ($message) use ($email) {
            $message->to($email)->subject('AAMAS 2027 · Sign-in / Đăng nhập');
        });
        $request->session()->put('delegate_challenge', [
            'email' => $email, 'hash' => Hash::make($code), 'expires' => now()->addMinutes(10)->timestamp,
        ]);

        return back();
    }

    public function verify(Request $request)
    {
        $code = $request->validate(['code' => 'required|digits:6'])['code'];
        $challenge = $request->session()->get('delegate_challenge');
        if (! $challenge || $challenge['expires'] <= now()->timestamp || ! Hash::check($code, $challenge['hash'])) {
            return back()->withErrors(['code' => 'Invalid or expired code / Mã sai hoặc hết hạn.']);
        }
        $request->session()->forget('delegate_challenge');
        $request->session()->regenerate();
        $request->session()->put('delegate_email', $challenge['email']);
        if ($request->input('next') === 'account') {
            return redirect()->route('delegate.account', ['lang' => $request->input('lang') === 'vi' ? 'vi' : 'en']);
        }

        return back();
    }

    public function save(Request $request)
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        $data = $request->validate([
            'given_name' => 'required|string|max:255',
            'family_name' => 'required|string|max:255',
            'badge_name' => 'required|string|max:30',
            'affiliation' => 'required|string|max:255',
            'country' => ['required', \Illuminate\Validation\Rule::in(config('aamas.countries'))],
            'position' => 'required|string|max:255',
            'orcid' => ['nullable', 'regex:/^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/'],
            'phone' => ['nullable','regex:/^\+[1-9][0-9]{1,14}$/'],
        ]);
        DB::table('delegate_profiles')->upsert([
            $data + ['email' => $email, 'created_at' => now(), 'updated_at' => now()],
        ], ['email'], [...array_keys($data), 'updated_at']);

        try {
            Mail::raw("We have received your AAMAS 2027 delegate profile.\nBan tổ chức AAMAS 2027 đã nhận hồ sơ đăng ký đại biểu của bạn.", function ($message) use ($email) {
                $message->to($email)->subject('AAMAS 2027 · Delegate registration / Đăng ký đại biểu');
            });
        } catch (\Exception $exception) {
            report($exception);

            return back()->with('saved', true)->withErrors(['mail' => 'Confirmation email could not be sent / Chưa gửi được email xác nhận.']);
        }

        return redirect()->route('draft.edit', ['step'=>3,'lang'=>$request->query('lang') === 'vi' ? 'vi' : 'en'])->with('saved', true);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['delegate_email', 'delegate_challenge']);
        $request->session()->regenerate();

        return back();
    }
}
