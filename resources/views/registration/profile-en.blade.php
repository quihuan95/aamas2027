@extends('layouts.wizard',['stage'=>$email ? 2 : 1])
@php($challenge = !$email && session('delegate_challenge.expires',0)>now()->timestamp)
@section('heading',$email ? 'Personal information' : ($challenge ? 'Verify your email address' : 'Sign in to continue'))
@section('intro',$email ? 'Tell us how to identify you at the conference. Your badge name can be different from your passport name.' : ($challenge ? 'Enter the six-digit code sent to '.session('delegate_challenge.email').'.' : 'Use the email address associated with your accepted paper or scholarship application.'))
@section('form')
<h2>{{ $email ? 'Delegate profile' : ($challenge ? 'Email verification' : 'Welcome to AAMAS 2027 registration') }}</h2>
<p>{{ $email ? 'Fields marked with * are required.' : ($challenge ? 'For your security, this code can only be used once.' : 'We will send a secure one-time verification code to your email.') }}</p>
    @if ($errors->any())
        <ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    @if ($email)
        <p>{{ $email }}</p>
        @if (session('saved'))<p role="status">{{ __('Registration saved') }}</p>@endif
        <form method="post" action="{{ route('delegate.save') }}" class="profile-fields">
            @csrf
            @foreach (['given_name'=>'Given name','family_name'=>'Family name','badge_name'=>'Name on badge *','affiliation'=>'Institution / organisation *','country'=>'Country / region *','position'=>'Position','phone'=>'Phone (optional)'] as $key=>$label)
                @if ($key === 'country')
                    <label>{{ __($label) }}<select name="country" required class="block w-full rounded border p-2">
                        <option value="">—</option>
                        @foreach (config('aamas.countries') as $country)
                            <option value="{{ $country }}" @selected(old('country', $profile?->country) === $country)>{{ Locale::getDisplayRegion('und_'.$country, app()->getLocale()) }} ({{ $country }})</option>
                        @endforeach
                    </select></label>
                @else
                <label>{{ __($label) }}<input @if ($key === 'phone') type="tel" autocomplete="tel" placeholder="+84 912 345 678" @endif @if ($key === 'badge_name') data-badge-input @endif class="block w-full rounded border p-2" name="{{ $key }}" value="{{ old($key, $profile?->$key) }}" @required($key !== 'phone') maxlength="{{ ['badge_name'=>30,'country'=>2,'phone'=>32][$key] ?? 255 }}"></label>
                @endif
            @endforeach
            @include('registration.personal-preferences')
            <aside class="rounded-lg border p-4">
                <p class="text-sm">{{ __('Badge preview') }}</p>
                <strong data-badge-preview></strong><p>AAMAS 2027</p>
            </aside>
            <button class="rounded bg-primary p-2 text-white">{{ 'Save and continue' }}</button>
        </form>
        <form method="post" action="{{ route('delegate.logout') }}">@csrf<button>{{ __('Sign out') }}</button></form>
    @elseif (session('delegate_challenge.expires', 0) <= now()->timestamp)
        <form method="post" action="{{ route('delegate.send', ['lang'=>app()->getLocale(), 'next'=>request()->query('next')]) }}" class="my-4 grid gap-3">
            @csrf
            <label>{{ 'Email address' }}<input type="email" placeholder="name@university.edu" name="email" value="{{ old('email') }}" required autocomplete="email" class="block w-full rounded border p-2"></label>
            @php($wait = max(0, session('otp_retry_at.send', 0) - now()->timestamp))
            <button data-resend-wait="{{ $wait }}" @disabled($wait > 0) class="rounded bg-primary p-2 text-white">{{ 'Send verification code' }}<span data-countdown>{{ $wait ? ' ('.$wait.'s)' : '' }}</span></button>
        </form>
        <p>No password required. Code expires in 10 minutes.</p>
        <aside class="alternative"><button type="button" disabled>Continue with Google</button> <button type="button" disabled>ORCID sign-in</button><p>Email verification is the available sign-in method.</p></aside>
    @else
        <form method="post" action="{{ route('delegate.verify') }}" class="grid gap-3 otp-form">
            @csrf
            <input type="hidden" name="next" value="{{ request()->query('next') === 'account' ? 'account' : 'profile' }}">
            <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
            <label>{{ 'Verification code' }}<input name="code" autocomplete="one-time-code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required class="block w-full rounded border p-2"></label>
            <div class="otp-actions">
                @php($wait = max(0, session('otp_retry_at.verify', 0) - now()->timestamp))
            <button data-resend-wait="{{ $wait }}" @disabled($wait > 0) type="submit" class="rounded bg-primary p-2 text-white">{{ app()->getLocale() === 'vi' ? 'Xác thực và tiếp tục' : 'Verify & continue' }}<span data-countdown>{{ $wait ? ' ('.$wait.'s)' : '' }}</span></button>
                <button type="submit" form="change-email" class="otp-link">{{ app()->getLocale() === 'vi' ? 'Đổi địa chỉ email' : 'Change email address' }}</button>
            </div>
        </form>
        <form id="change-email" hidden method="post" action="{{ route('delegate.logout') }}">@csrf</form>
        @include('registration.resend-code')
    @endif
@endsection
