@extends('layouts.app')
@section('content')
<section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-3xl font-bold">{{ __('Delegate profile') }}</h1>
    @if ($errors->any())
        <ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    @if ($email)
        <p>{{ $email }}</p>
        @if (session('saved'))<p role="status">{{ __('Registration saved') }}</p>@endif
        <form method="post" action="{{ route('delegate.save') }}" class="my-4 grid gap-4">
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
                <label>{{ __($label) }}<input @if ($key === 'badge_name') data-badge-input @endif class="block w-full rounded border p-2" name="{{ $key }}" value="{{ old($key, $profile?->$key) }}" @required($key !== 'phone') maxlength="{{ ['badge_name'=>30,'country'=>2,'phone'=>16][$key] ?? 255 }}"></label>
                @endif
            @endforeach
            <aside class="rounded-lg border p-4">
                <p class="text-sm">{{ __('Badge preview') }}</p>
                <strong data-badge-preview></strong><p>AAMAS 2027</p>
            </aside>
            <button class="rounded bg-primary p-2 text-white">{{ __('Submit registration') }}</button>
        </form>
        <form method="post" action="{{ route('delegate.logout') }}">@csrf<button>{{ __('Sign out') }}</button></form>
    @elseif (session('delegate_challenge.expires', 0) <= now()->timestamp)
        <form method="post" action="{{ route('delegate.send') }}" class="my-4 grid gap-3">
            @csrf
            <label>{{ __('Use the email on your paper or scholarship application.') }}<input type="email" name="email" required autocomplete="email" class="block w-full rounded border p-2"></label>
            <button class="rounded bg-primary p-2 text-white">{{ __('Email me a code') }}</button>
        </form>
    @else
        <form method="post" action="{{ route('delegate.verify') }}" class="grid gap-3">
            @csrf
            <input type="hidden" name="next" value="{{ request()->query('next') === 'account' ? 'account' : 'profile' }}">
            <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
            <label>{{ __('Six-digit code') }}<input name="code" autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]{6}" required class="block w-full rounded border p-2"></label>
            <button class="rounded bg-primary p-2 text-white">{{ __('Sign in') }}</button>
        </form>
        <form method="post" action="{{ route('delegate.logout') }}">
            @csrf
            <button>{{ app()->getLocale() === 'vi' ? 'Yêu cầu mã mới' : 'Request a new code' }}</button>
        </form>
    @endif
</section>
@endsection
