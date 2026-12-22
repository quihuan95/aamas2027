@extends('layouts.delegate')
@php
    $vi = app()->getLocale() === 'vi';
    $heading = match (true) {
        (bool) $registrationId => $vi ? 'Bạn đã đăng ký AAMAS 2027 thành công' : "You're registered for AAMAS 2027",
        (bool) $charge => $vi ? 'Khoản thanh toán đã được xác nhận' : 'Payment confirmed',
        default => $vi ? 'Đã lưu thông tin đăng ký' : 'Your registration details have been saved',
    };
@endphp
@section('title',$heading)
@section('content')
<section class="wrap"><article class="card registration-result">
    <span class="result-check" aria-hidden="true">✓</span>
    <h1>{{ $heading }}</h1>
    @if(!empty($snapshot['test_mode']))<p role="status">{{ $vi ? 'Đơn kiểm thử. Không thu tiền thật.' : 'Test order. No real money was collected.' }}</p>@endif
    @if($charge?->paid_at && $charge->amount_vnd > 0)
        @if(session('onepay_result_invoice') === $charge->id)
            @include('registration.payment-dialog', ['message'=>$vi ? 'Thanh toán thành công.' : 'Payment successful.','bill'=>$charge])
        @endif
        <p role="status"><strong>{{ $vi ? 'Thanh toán thành công' : 'Payment successful' }}</strong> · {{ $charge->invoice_ref }} · {{ number_format($charge->amount_vnd, 0, '.', $vi ? '.' : ',') }} VND</p>
    @endif
    @if($registrationId)<strong>{{ $vi ? 'Mã đăng ký' : 'Registration ID' }}: {{ $registrationId }}</strong>
    @elseif($charge)<strong>{{ $vi ? 'Mã hóa đơn' : 'Invoice reference' }}: {{ $charge->invoice_ref }}</strong>@endif
    <p>{{ match (true) {
        (bool) $registrationId => $vi ? 'Mã QR, biên nhận và lịch hội nghị có trong mục Đăng ký của tôi.' : 'Your QR code, receipt and calendar file are available in My Registration.',
        (bool) $charge => $vi ? 'Biên nhận có trong mục Đăng ký của tôi.' : 'The receipt is available in My Registration.',
        default => $vi ? 'Bạn có thể tiếp tục chỉnh sửa bản nháp trong mục Đăng ký của tôi.' : 'You can continue editing the draft in My Registration.',
    } }}</p>
    @if($registrationId)
        <img width="128" height="128" src="{{ route('delegate.document',[$charge->id,'qr']) }}" alt="{{ $vi ? 'Mã QR đăng ký' : 'Registration QR code' }}">
        @if(!empty($snapshot['package']))<p>{{ __('Package') }} · {{ $snapshot['package'] }}</p>@endif
        @if(!empty($snapshot['papers']))<p>{{ __('Paper coverage') }} · {{ implode(', ',$snapshot['papers']) }}</p>@endif
    @endif
    <div class="result-actions">
        <a class="action" href="{{ route('delegate.account',['lang'=>app()->getLocale()]) }}">{{ $vi ? 'Xem đăng ký của tôi' : 'View my registration' }}</a>
        @if($charge)
            <a class="action outline" href="{{ route('delegate.invoice',[$charge->id,'lang'=>app()->getLocale()]) }}">{{ $vi ? 'Xem và in Proforma' : 'View and print proforma' }}</a>
            @if($hasLetter)<a class="action outline" href="{{ route('delegate.visa-letter') }}">{{ $vi ? 'Tải thư mời đã ký' : 'Download signed invitation' }}</a>@endif
        @endif
        @if($charge)<a class="action outline" href="{{ route('delegate.receipt',$charge->id) }}">{{ $vi ? 'Tải biên nhận' : 'Download receipt' }}</a>@endif
    </div>
</article></section>
@endsection
