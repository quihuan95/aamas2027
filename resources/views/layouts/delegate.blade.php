<!doctype html>
<html lang="{{ app()->getLocale() }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Delegate Registration') · AAMAS 2027</title><link rel="stylesheet" href="{{ asset('landing/registration-pages.css') }}"><link rel="stylesheet" href="{{ asset('landing/delegate.css') }}">
<link rel="stylesheet" href="{{ asset('landing/switch.css') }}">
@stack('styles')
<script defer src="{{ asset('landing/registration.js') }}?v={{ filemtime(public_path('landing/registration.js')) }}"></script></head><body class="delegate">
@php($lang = app()->getLocale())
<header><div class="bar">
    <a class="brand" href="{{ route('home',['lang'=>$lang]) }}">AAMAS 2027</a>
    <span class="descriptor">{{ __('Delegate registration') }}@yield('descriptor')</span>
    <nav aria-label="{{ __('Conference information') }}">
        <details class="site-directory"><summary><span>{{ __('Conference information') }}</span><svg class="directory-chevron" aria-hidden="true" focusable="false" width="12" height="12" viewBox="0 0 12 12"><path d="M2 4L6 8L10 4" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
            <div class="directory-panel">
                @foreach(config('conference_guide') as $topic=>$guide)
                    <details class="directory-group" @if(request()->route('topic') === $topic || (!request()->route('topic') && $loop->first)) open @endif>
                        <summary>{{ $guide['label'][$lang] }}</summary>
                        <ul>
                            @if($topic === 'register')
                                <li><a href="{{ route('delegate.show',['lang'=>$lang]) }}" @if(request()->routeIs('delegate.show')) aria-current="page" @endif>{{ __('Individual Registration') }}</a></li>
                                <li><a href="{{ route('registration.fees',['lang'=>$lang]) }}" @if(request()->routeIs('registration.fees')) aria-current="page" @endif>{{ __('Registration fees') }}</a></li>
                            @endif
                            @foreach($guide['sections'] as $key=>$entry)
                                <li><a href="{{ route('conference.guide',[$topic,$key,'lang'=>$lang]) }}" @if(request()->route('topic') === $topic && request()->route('section') === $key) aria-current="page" @endif>{{ $entry[$lang][0] }}</a></li>
                            @endforeach
                        </ul>
                    </details>
                @endforeach
            </div>
        </details>
        <a href="{{ route('conference.guide',['help','support','lang'=>$lang]) }}">{{ __('Help Centre') }}</a>
        <a href="{{ route('delegate.account',['lang'=>$lang]) }}">{{ __('My Registration') }}</a>
        <a href="{{ request()->fullUrlWithQuery(['lang'=>$lang==='vi'?'en':'vi']) }}" hreflang="{{ $lang==='vi'?'en':'vi' }}">{{ $lang==='vi'?'English':'Tiếng Việt' }}</a>
    </nav>
</div></header>
<main>@yield('content')</main>
<footer><div class="bar"><span>AAMAS 2027 &nbsp;•&nbsp; {{ __('3–7 May 2027') }} &nbsp;•&nbsp; {{ __('JW Marriott Hotel Hanoi, Vietnam') }}</span><a href="{{ route('conference.guide',['help','support','lang'=>$lang]) }}">{{ __('Contact') }}</a></div></footer>
</body></html>
