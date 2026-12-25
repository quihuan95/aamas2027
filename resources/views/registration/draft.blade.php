@extends('layouts.wizard',['stage'=>$step === 4 ? 3 : ($step === 3 ? 4 : $step)])
@section('heading',$section[$lang === 'vi' ? 1 : 0])
@section('form')
@php($i = $lang === 'vi' ? 1 : 0)
@if($errors->any())
<div class="form-errors" role="alert" tabindex="-1">
    <strong>{{ $i ? 'Vui lòng kiểm tra các trường sau:' : 'Please check these fields:' }}</strong>
    <ul>@foreach($errors->messages() as $field=>$messages)
        @php($label = $section[2][$field][$i] ?? match($field) { 'proof' => $i ? 'Minh chứng' : 'Proof of status', 'selected' => $i ? 'Bài báo' : 'Papers', 'checkout' => $i ? 'Thanh toán' : 'Payment', default => str_replace('_',' ',ucfirst($field)) })
        @foreach($messages as $message)<li><strong>{{ $label }}:</strong> {{ $message }}</li>@endforeach
    @endforeach</ul>
</div>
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
        @if(config('aamas.payments_enabled') && config('onepay.merchant') && config('onepay.access_code') && config('onepay.secret'))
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
    <fieldset data-proof-email>
        <legend>{{ $i ? 'Minh chứng Local / LMIC' : 'Local / LMIC evidence' }}</legend>
        <label><input type="radio" name="proof_method" value="file" @checked(old('proof_method', $saved->get(3, [])['proof_method'] ?? 'file') === 'file')>
            {{ $i ? 'Tải thư xác nhận' : 'Upload a confirmation letter' }}</label>
        <label><input type="radio" name="proof_method" value="institutional_email" @checked(old('proof_method', $saved->get(3, [])['proof_method'] ?? '') === 'institutional_email')>
            {{ $i ? 'Dùng email cơ quan đã xác thực' : 'Use my verified institutional email' }} ({{ $profile->email }})</label>
    </fieldset>
    <label data-field="proof">{{ $i ? 'Minh chứng (PDF, JPG, PNG · tối đa 5 MB)' : 'Proof of status (PDF, JPG, PNG · up to 5 MB)' }}
        <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png">
        <small data-proof-guidance="Student">{{ $i ? 'Thẻ sinh viên còn hạn hoặc thư xác nhận của khoa.' : 'A valid student card or a letter from your department.' }}</small>
        <small data-proof-guidance="Retired">{{ $i ? 'Giấy tờ xác nhận đã nghỉ hưu.' : 'A document confirming retirement.' }}</small>
    </label>
    @if(($saved->get(3, [])['proof_status'] ?? null) === 'pending')
        <p role="status">{{ $i ? 'Minh chứng đang chờ duyệt.' : 'Evidence is pending review.' }}</p>
    @endif
    @if(($saved->get(3, [])['proof_status'] ?? null) === 'rejected')
        <p role="status">{{ $i ? 'Minh chứng bị từ chối' : 'Proof declined' }} · {{ $saved->get(3, [])['proof_reason'] ?? '' }}</p>
    @endif
    @foreach(['invitation_code','discount_code'] as $key)
        <label>{{ $section[2][$key][$i] }}<input name="{{ $key }}" value="{{ old($key,$saved->get(3,[])[$key] ?? '') }}" @if($errors->has($key)) aria-invalid="true" aria-describedby="{{ $key }}-error" @endif>
            @error($key)<small id="{{ $key }}-error" class="field-error">{{ $message }}</small>@enderror
        </label>
    @endforeach
    @include('registration.package-recommender')
    @break
@case(4)
    <input type="hidden" name="author" value="0">
    <label class="consent-row"><input type="checkbox" role="switch" class="delegate-switch" name="author" value="1" data-paper-author @checked(old('author',$saved->get(3,[])['author'] ?? false))>
        <span>{{ $sections[3][2]['author'][$i] }}</span></label>
    @include('registration.accepted-papers')
    @break
@case(5)
    @include('registration.package-options')
    @include('registration.workshop-days')
    @if($dcEligible)
    <label data-dc class="consent-row"><input type="checkbox" role="switch" class="delegate-switch" name="doctoral_consortium" value="1" @checked(old('doctoral_consortium',$saved->get(5,[])['doctoral_consortium'] ?? false))>
        <span>{{ $section[2]['doctoral_consortium'][$i] }}</span></label>
    @endif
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
    @if(config('aamas.payments_enabled'))
        <button name="action" value="checkout">{{ $i ? 'Thanh toán' : 'Pay now' }}</button>
    @else
        <p>{{ $i ? 'Có thể lưu nháp. Thanh toán chưa mở.' : 'You can save your draft. Payment is not open yet.' }}</p>
    @endif
@endif
</form>
@endif
@if($step===4)
<form id="paper-lookup" method="post" action="{{ route('papers.lookup',['lang'=>$lang]) }}">@csrf</form>
@endif
@endsection
