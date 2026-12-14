@extends('layouts.delegate')
@section('content')
<div class="wrap"><h1>@yield('heading')</h1><p class="intro">@yield('intro')</p>
<ol class="steps">@foreach([1=>'Account',2=>'Personal',3=>'Category',4=>'Papers',6=>'Services',7=>'Logistics',8=>'Payment'] as $id=>$name)
<li @class(['current'=>$id===$stage,'done'=>$id<$stage]) @if($id===$stage) aria-current="step" @endif>
@if($id>=2 && isset($saved))<a href="{{ $id===2 ? route('delegate.show',['lang'=>app()->getLocale()]) : route('draft.edit',[$id,'lang'=>app()->getLocale()]) }}">{{ sprintf('%02d',$loop->iteration) }} &nbsp;{{ __($name) }}</a>@else{{ sprintf('%02d',$loop->iteration) }} &nbsp;{{ __($name) }}@endif
</li>@endforeach</ol>
<div class="columns"><section class="card">@yield('form')</section><aside class="card summary"><small>{{ __('Order summary') }}</small><h2>{{ __('Your registration') }}</h2>
@php($services = isset($saved) ? $saved->get(6,[]) : [])
<dl>@foreach(['Delegate category'=>isset($saved)?($saved->get(3,[])['category']??null):null,'Package'=>isset($saved)?($saved->get(5,[])['package']??null):null,'Additional services'=>implode(', ',array_filter([!empty($services['hotel'])?'Hotel':null,!empty($services['transfer'])?'Airport transfer':null,!empty($services['guest_dinners'])?'Dinner × '.$services['guest_dinners']:null])) ?: '—'] as $label=>$value)<div><dt>{{ __($label) }}</dt><dd data-summary="{{ $label }}">{{ __($value ?: 'Not selected') }}</dd></div>@endforeach</dl><div class="total"><strong>{{ __('Total') }}</strong> {{ __('To be calculated') }}</div><p>{{ __('Final fees are subject to approved configuration.') }}</p></aside></div></div>
@endsection