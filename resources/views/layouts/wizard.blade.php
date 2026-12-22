@extends('layouts.delegate')
@section('content')
<div class="wrap">
@include('registration.progress')
<div class="columns"><section class="card">@yield('form')</section>
@if($stage === 2)
    <aside class="card badge-panel" aria-labelledby="badge-preview-title">
        <h2 id="badge-preview-title">{{ __('Badge preview') }}</h2>
        <div class="delegate-badge">
            <div class="badge-conference">AAMAS 2027</div>
            <strong data-badge-preview>{{ old('badge_name', $profile?->badge_name) }}</strong>
            <span data-badge-affiliation>{{ old('affiliation', $profile?->affiliation) }}</span>
        </div>
    </aside>
@else
<aside class="card summary"><small>{{ __('Order summary') }}</small><h2>{{ __('Your registration') }}</h2>
@php($services = isset($saved) ? $saved->get(6,[]) : [])
<dl>@foreach(['Delegate category'=>isset($saved)?($saved->get(3,[])['category']??null):null,'Package'=>isset($saved)?($saved->get(5,[])['package']??null):null,'Additional services'=>implode(', ',array_filter([!empty($services['hotel'])?'Hotel':null,!empty($services['transfer'])?'Airport transfer':null,!empty($services['guest_dinners'])?'Dinner × '.$services['guest_dinners']:null])) ?: '—'] as $label=>$value)<div><dt>{{ __($label) }}</dt><dd data-summary="{{ $label }}">{{ __($value ?: 'Not selected') }}</dd></div>@endforeach</dl>
@php($quote = isset($invoice) ? ($snapshot['quote'] ?? null) : (isset($saved) ? \App\Support\RegistrationPricing::quote($saved->all(),session('delegate_email')) : null))
<div class="total wizard-total">
    <strong>{{ __('Total') }}</strong>
    <output data-total data-pending="{{ __('To be calculated') }}" aria-live="polite">
        {{ isset($invoice) ? number_format($invoice->amount_vnd).' VND' : (isset($quote['total']) ? number_format($quote['total'],2).' USD' : __('To be calculated')) }}
    </output>
</div>
@if(!isset($invoice))<p>{{ __('Final fees are subject to approved configuration.') }}</p>@endif
</aside>
@endif
</div></div>
@endsection
