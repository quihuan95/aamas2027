@extends('layouts.wizard',['stage'=>$step])
@section('heading',$section[$lang === 'vi' ? 1 : 0])
@section('form')
@php($i = $lang === 'vi' ? 1 : 0)
@if($errors->any())
<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
@if($step === 8 && $invoice)
    @include('registration.invoice-sheet', [
        'vi'=>$i, 'quote'=>$snapshot['quote'] ?? null, 'billing'=>$snapshot['billing'] ?? [],
        'package'=>$snapshot['package'] ?? null, 'services'=>$snapshot['services'] ?? [],
        'extraPapers'=>$snapshot['extra_paper'] ?? 0,
    ])
    @if($invoice->paid_at)
        <a href="{{ route('delegate.confirmation',[$invoice->id,'lang'=>$lang]) }}">{{ $i ? 'Xem xác nhận đăng ký' : 'View registration confirmation' }}</a>
    @elseif($paymentStatus !== 'processing' && !in_array($snapshot['billing']['payment_method'] ?? '', ['International bank transfer','Domestic bank transfer']))
        @if(config('onepay.merchant') && config('onepay.access_code') && config('onepay.secret'))
        <form method="post" action="{{ route('onepay.start',[$invoice->id,'lang'=>$lang]) }}">
            @csrf
            <button>{{ $i ? 'Thanh toán bằng OnePay' : 'Pay with OnePay' }}</button>
        </form>
        @else
            <p>{{ $i ? 'Đang chờ mở cổng OnePay.' : 'OnePay checkout is awaiting activation.' }}</p>
        @endif
    @endif
    <a href="{{ route('delegate.invoice',[$invoice->id,'lang'=>$lang]) }}">{{ $i ? 'Xem và in hóa đơn' : 'View and print invoice' }}</a>
@else
<form @if($step <= 6) data-preview="{{ route('draft.preview',$step) }}" @endif enctype="multipart/form-data" method="post" action="{{ route('draft.save',compact('step','lang')) }}">
@csrf
@switch($step)
@case(3)
    @php($category = old('category',$saved->get(3,[])['category'] ?? ''))
    <fieldset><legend>{{ $i ? 'Chọn một hạng đại biểu' : 'Select one registration category' }} <span class="required-mark" aria-hidden="true">*</span></legend>
    <div class="choices">
    @foreach(config('delegate_choices.category') as $value=>[$title,$description])
        @continue($value === 'Student/Retired' && $category !== $value)
        <label class="choice"><input type="radio" name="category" value="{{ $value }}" @checked($category === $value) required>
        <span>{{ __($title) }}<small>{{ __($description) }}</small></span></label>
    @endforeach
    </div></fieldset>
    <label data-field="proof">{{ $i ? 'Minh chứng (PDF, JPG, PNG · tối đa 5 MB)' : 'Proof of status (PDF, JPG, PNG · up to 5 MB)' }}
        <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png">
    </label>
    @foreach(['invitation_code','discount_code'] as $key)
        <label>{{ $section[2][$key][$i] }}<input name="{{ $key }}" value="{{ old($key,$saved->get(3,[])[$key] ?? '') }}"></label>
    @endforeach
    <label class="consent-row"><input type="checkbox" role="switch" class="delegate-switch" name="author" value="1" @checked(old('author',$saved->get(3,[])['author'] ?? false))>
        <span>{{ $section[2]['author'][$i] }}</span></label>
    @break
@case(4)
    @include('registration.accepted-papers')
    @break
@case(5)
    @include('registration.package-options')
    @include('registration.workshop-days')
    <label data-dc class="consent-row"><input type="checkbox" role="switch" class="delegate-switch" name="doctoral_consortium" value="1" @checked(old('doctoral_consortium',$saved->get(5,[])['doctoral_consortium'] ?? false))>
        <span>{{ $section[2]['doctoral_consortium'][$i] }}</span></label>
    @break
@case(6)
    @include('registration.optional-services')
    @break
@case(7)
    @include('registration.logistics')
    @break
@case(8)
    @include('registration.billing')
    @break
@endswitch
<button>{{ $step === 8 ? ($i ? 'Lưu nháp' : 'Save draft') : ($i ? 'Lưu và tiếp tục' : 'Save and continue') }}</button>
@if($step===8)
    <button name="action" value="checkout">{{ $i ? 'Thanh toán' : 'Pay now' }}</button>
@endif
</form>
@endif
@if($step===4)
<form id="paper-lookup" method="post" action="{{ route('papers.lookup',['lang'=>$lang]) }}">@csrf</form>
@endif
@endsection
