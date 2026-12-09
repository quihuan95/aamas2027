@extends('layouts.app')
@section('content')
@php($vi = app()->getLocale() === 'vi')
<section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-4xl font-bold">{{ $vi ? 'Đăng ký của tôi' : 'My Registration' }}</h1>
    <p>{{ $email }}</p>
    <p class="my-4">{{ $profile ? ($vi ? 'Đã nhận đăng ký đại biểu.' : 'Delegate registration received.') : ($vi ? 'Hồ sơ chưa hoàn tất.' : 'Profile incomplete.') }}</p>
    <a class="font-semibold text-primary underline" href="{{ route('delegate.show', ['lang'=>app()->getLocale()]) }}">{{ $vi ? 'Chỉnh sửa hồ sơ' : 'Edit profile' }}</a>
    <h2 class="mt-8 text-2xl font-bold">{{ $vi ? 'Đơn đăng ký và chứng từ' : 'Orders and documents' }}</h2>
    @if ($charges === null)
    <p>{{ $vi ? 'Thông tin khoản thu hiện chưa khả dụng.' : 'Charge information is currently unavailable.' }}</p>
    @else
    @forelse($charges as $charge)
    <article><h3>{{ $charge->invoice_ref }}</h3><p>{{ number_format($charge->amount_vnd) }} VND</p>
    @if($charge->paid_at)<p>{{ $vi ? 'Đã thanh toán' : 'Paid' }}</p>
    @elseif(config('onepay.merchant') && config('onepay.access_code') && config('onepay.secret'))
    <form method="post" action="{{ route('onepay.start',['charge'=>$charge->id,'lang'=>app()->getLocale()]) }}">@csrf<button>{{ $vi ? 'Thanh toán bằng OnePay' : 'Pay with OnePay' }}</button></form>
    @else<p>{{ $vi ? 'Đang chờ mở cổng OnePay.' : 'OnePay checkout is awaiting activation.' }}</p>@endif</article>
    @empty<p>{{ $vi ? 'Chưa có khoản thu.' : 'No charges have been issued.' }}</p>@endforelse
    @endif
@if($profile)<p><a class="bg-primary" href="{{ route('draft.edit',['step'=>3,'lang'=>app()->getLocale()]) }}">{{ $vi ? 'Tiếp tục đăng ký' : 'Continue registration' }}</a></p>@endif
</section>
@endsection
