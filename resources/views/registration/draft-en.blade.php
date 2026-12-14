@extends('layouts.wizard',['stage'=>$step])
@section('heading',[3=>'Choose your delegate category',4=>'Paper registration',5=>'Choose your registration package',6=>'Additional services & accommodation',7=>'Visa and invitation letter',8=>'Review & payment'][$step])
@section('intro',[3=>'Your category determines the applicable registration fee and supporting evidence requirements.',4=>'Select the accepted papers associated with your verified email that you will cover.',5=>'Select the conference days you plan to attend.',6=>'Add optional services to your registration. Availability is subject to inventory and configured limits.',7=>'Visa fields appear only when an invitation letter is requested.',8=>'Please check your registration details and billing information before submitting payment.'][$step])
@section('form')
@php($i=0)
<h2>{{ [3=>'Select one category',4=>'Your accepted papers',5=>'Registration packages',6=>'Optional add-ons',7=>'Visa invitation',8=>'Billing information'][$step] }}</h2>
@if($errors->any())<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
@if($step===3 && $saved->has(4))<p>Extra Paper Registration × {{ $saved->get(4)["extra_paper"] ?? 0 }}</p>@endif
@if($step===4) @include('registration.paper-lookup') @endif
<form enctype="multipart/form-data" method="post" action="{{ route('draft.save', ['step'=>$step,'lang'=>$lang]) }}">
@csrf
@if($step===4)
@include('registration.accepted-papers')
@elseif($step===6)
@include('registration.optional-services')
@elseif($step===7)
@include('registration.logistics')
@elseif($step===8)
@include('registration.billing')
@endif
@foreach($section[2] as $key=>$field)
@continue($step!==3)
@php($value=old($key, $saved->get($step,[])[$key] ?? ''))
<div data-field="{{ $key }}"><label for="field-{{ $key }}">{{ $field[$i] }}</label>
@if(in_array($key,['category','package','payment_method']))
<div class="choices">@foreach($field[3] as $choice)@continue($choice==='Student/Retired' && $value!==$choice)@continue($choice === 'Main + W/T' && $value !== $choice)<label class="choice"><input type="radio" name="{{ $key }}" value="{{ $choice }}" @checked($choice===$value) @required(($field[4]??'')==='required')><span>{{ config("delegate_choices.$key.$choice.0",$choice) }}<small>{{ config("delegate_choices.$key.$choice.1") }}</small></span></label>@endforeach</div>
@else
@switch($field[2])
@case('select')
<select id="field-{{ $key }}" name="{{ $key }}"><option value="">—</option>@foreach($field[3] as $choice)@continue($choice==='Student/Retired' && $value!==$choice)<option @selected($choice===$value)>{{ $choice }}</option>@endforeach</select>
@break
@case('textarea')<textarea id="field-{{ $key }}" name="{{ $key }}" maxlength="2000">{{ $value }}</textarea>@break
@case('checkbox')<input id="field-{{ $key }}" type="checkbox" name="{{ $key }}" value="1" @checked($value)>@break
@default<input id="field-{{ $key }}" type="{{ $field[2] }}" name="{{ $key }}" value="{{ $value }}" @required(($field[4]??'')==='required')>
@endswitch
@endif
</div>
@endforeach
@if($step===3)
@include('registration.fee-table')
<h3>{{ $lang === 'vi' ? 'Chọn gói tham dự' : 'Choose your registration package' }}</h3>
@include('registration.package-options')
@foreach(['day_1','day_2'] as $key)
<label>{{ config("delegate_steps.5.2.$key")[$i] }}<input name="{{ $key }}" value="{{ old($key, $saved->get(5,[])[$key] ?? '') }}" maxlength="2000"></label>
@endforeach
<label data-field="proof">{{ $i ? 'Minh chứng sinh viên hoặc hưu trí (PDF/JPG/PNG, tối đa 5 MB)' : 'Student or retired status evidence (PDF/JPG/PNG, up to 5 MB)' }}
<input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png"></label>@endif
<button>{{ $step === 8 ? 'Save billing details' : 'Save and continue' }}</button>
</form>
@endsection
