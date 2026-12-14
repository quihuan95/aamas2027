@extends('layouts.wizard',['stage'=>$email ? 2 : 1])
@section('heading',$email ? 'Thông tin cá nhân' : (session('delegate_challenge.expires',0)>now()->timestamp ? 'Xác thực địa chỉ email' : 'Đăng nhập để tiếp tục'))
@section('form')
    @if ($errors->any())
        <ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    @if ($email)
        <p>{{ $email }}</p>
        @if (session('saved'))<p role="status">{{ __('Registration saved') }}</p>@endif
        <form method="post" action="{{ route('delegate.save',['lang'=>app()->getLocale()]) }}" class="profile-fields">
            @csrf
            @foreach (['given_name'=>'Given name','family_name'=>'Family name','badge_name'=>'Badge name','affiliation'=>'Affiliation','country'=>'Country code (ISO, 2 letters)','position'=>'Position','phone'=>'Phone (optional)'] as $key=>$label)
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
            <button class="rounded bg-primary p-2 text-white">{{ __('Submit registration') }}</button>
        </form>
        <form method="post" action="{{ route('delegate.logout') }}">@csrf<button>{{ __('Sign out') }}</button></form>
    @elseif (session('delegate_challenge.expires', 0) <= now()->timestamp)
        <form method="post" action="{{ route('delegate.send', ['lang'=>app()->getLocale(), 'next'=>request()->query('next')]) }}" class="my-4 grid gap-3">
            @csrf
            <label>{{ __('Use the email on your paper or scholarship application.') }}<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="block w-full rounded border p-2"></label>
            @php($wait = max(0, session('otp_retry_at.send', 0) - now()->timestamp))
            <button data-resend-wait="{{ $wait }}" @disabled($wait > 0) class="rounded bg-primary p-2 text-white">{{ __('Email me a code') }}<span data-countdown>{{ $wait ? ' ('.$wait.'s)' : '' }}</span></button>
        </form>
    @else
        <form method="post" action="{{ route('delegate.verify') }}" class="grid gap-3 otp-form">
            @csrf
            <input type="hidden" name="next" value="{{ request()->query('next') === 'account' ? 'account' : 'profile' }}">
            <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
            <label>{{ __('Six-digit code') }}<input name="code" autocomplete="one-time-code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required class="block w-full rounded border p-2"></label>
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
