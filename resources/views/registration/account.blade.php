@extends('layouts.delegate')
@section('content')
@php($vi = app()->getLocale() === 'vi')
<section class="wrap mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-4xl font-bold">{{ $vi ? 'Đăng ký của tôi' : 'My Registration' }}</h1>
    <p>{{ $email }}</p>
    <p class="my-4">{{ $profile ? ($vi ? 'Đã nhận đăng ký đại biểu.' : 'Delegate registration received.') : ($vi ? 'Hồ sơ chưa hoàn tất.' : 'Profile incomplete.') }}</p>
    <a class="font-semibold text-primary underline" href="{{ route('delegate.show', ['lang'=>app()->getLocale()]) }}">{{ $vi ? 'Chỉnh sửa hồ sơ' : 'Edit profile' }}</a>
    <p>{{ __('Manage your registration, access documents and review the status of your selected papers and services.') }}</p>
    <div class="account-grid">
    @foreach([
        ['Registration details',route('delegate.show',['lang'=>app()->getLocale()]),'View or update your delegate profile.'],
        ['Package',route('draft.edit',[5,'lang'=>app()->getLocale()]),'Review conference and workshop days.'],
        ['Group registration',route('group.show',['lang'=>app()->getLocale()]),'Manage delegates and the group invoice.'],
        ['Paper coverage',route('draft.edit',[4,'lang'=>app()->getLocale()]),'Review papers linked to your registration.'],
        ['Visa invitation',route('draft.edit',[7,'lang'=>app()->getLocale()]),'Review your invitation request.'],
        ['Invoices & receipts','#orders','Review charges and payment status.'],
        ['Hotel & services',route('draft.edit',[6,'lang'=>app()->getLocale()]),'Review accommodation and optional services.'],
        ['Attendance & certificate',route('conference.guide',['on-site','certificate','lang'=>app()->getLocale()]),'Check certificate availability.']
    ] as [$label,$url,$description])
    <article class="card"><a href="{{ $url }}">{{ __($label) }}</a><p>{{ __($description) }}</p></article>
    @endforeach</div>
    @if($letter)
        <a href="{{ route('delegate.visa-letter') }}">{{ $vi ? 'Tải thư mời đã ký' : 'Download signed invitation' }}</a>
        <a href="{{ route('visa.verify',$letter->verification) }}">{{ $vi ? 'Xác thực thư' : 'Verify invitation' }}</a>
    @endif
    <h2 id="orders" class="mt-8 text-2xl font-bold">{{ $vi ? 'Đơn đăng ký và chứng từ' : 'Orders and documents' }}</h2>
    @if ($charges === null)
    <p>{{ $vi ? 'Thông tin khoản thu hiện chưa khả dụng.' : 'Charge information is currently unavailable.' }}</p>
    @else
    @forelse($charges as $charge)
    @php($billing = $charge->invoice_snapshot ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($charge->invoice_snapshot),true)['billing'] ?? [] : [])
    <article><h3>{{ $charge->invoice_ref }}</h3><p>{{ number_format($charge->amount_vnd) }} VND</p>
    <a href="{{ route('delegate.invoice',[$charge->id,'lang'=>app()->getLocale()]) }}">{{ $vi ? 'Xem và in hóa đơn' : 'View and print invoice' }}</a>
    @if($charge->paid_at)<p>{{ $vi ? 'Đã thanh toán' : 'Paid' }}</p>
    <div class="registration-documents">
        <a href="{{ route('delegate.confirmation',['charge'=>$charge->id,'lang'=>app()->getLocale()]) }}">{{ $vi ? 'Xem xác nhận đăng ký' : 'View registration confirmation' }}</a>
        <a href="{{ route('delegate.receipt',$charge->id) }}">{{ $vi ? 'Tải biên nhận' : 'Download receipt' }}</a>
        <a href="{{ route('delegate.document',[$charge->id,'qr']) }}">{{ $vi ? 'Tải mã QR' : 'Download QR code' }}</a>
        <a href="{{ route('delegate.document',[$charge->id,'calendar']) }}">{{ $vi ? 'Tải lịch hội nghị' : 'Download calendar file' }}</a>
    </div>
    @elseif($profile && $charge->invoice_ref === sprintf('AAMAS27-%06d',$profile->id))
    <a class="action" href="{{ route('draft.edit',[8,'lang'=>app()->getLocale()]) }}">{{ $vi ? 'Đến bước 8 · Thanh toán' : 'Go to step 8 · Payment' }}</a>
    @elseif(in_array($billing['payment_method'] ?? '', ['International bank transfer','Domestic bank transfer']))
    <p>{{ $vi ? 'Xem hướng dẫn chuyển khoản trong hóa đơn.' : 'See the invoice for transfer instructions.' }}</p>
    @elseif(config('onepay.merchant') && config('onepay.access_code') && config('onepay.secret'))
    <form method="post" action="{{ route('onepay.start',['charge'=>$charge->id,'lang'=>app()->getLocale()]) }}">@csrf<button>{{ $vi ? 'Thanh toán bằng OnePay' : 'Pay with OnePay' }}</button></form>
    @else<p>{{ $vi ? 'Đang chờ mở cổng OnePay.' : 'OnePay checkout is awaiting activation.' }}</p>@endif</article>
    @empty<p>{{ $vi ? 'Chưa có khoản thu.' : 'No charges have been issued.' }}</p>@endforelse
    @endif
@if($profile)<p><a class="bg-primary" href="{{ route('draft.edit',['step'=>3,'lang'=>app()->getLocale()]) }}">{{ $vi ? 'Tiếp tục đăng ký' : 'Continue registration' }}</a></p>@endif
</section>
@endsection
