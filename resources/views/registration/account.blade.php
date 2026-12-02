@extends('layouts.app')
@section('content')
@php($vi = app()->getLocale() === 'vi')
<section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-4xl font-bold">{{ $vi ? 'Đăng ký của tôi' : 'My Registration' }}</h1>
    <p>{{ $email }}</p>
    <p class="my-4">{{ $profile ? ($vi ? 'Đã nhận đăng ký đại biểu.' : 'Delegate registration received.') : ($vi ? 'Hồ sơ chưa hoàn tất.' : 'Profile incomplete.') }}</p>
    <a class="font-semibold text-primary underline" href="{{ route('delegate.show', ['lang'=>app()->getLocale()]) }}">{{ $vi ? 'Chỉnh sửa hồ sơ' : 'Edit profile' }}</a>
    <h2 class="mt-8 text-2xl font-bold">{{ $vi ? 'Đơn đăng ký và chứng từ' : 'Orders and documents' }}</h2>
    <p>{{ $vi ? 'Cổng chưa mở thanh toán. Mã QR và biên lai sẽ được cấp sau khi đăng ký được xác nhận.' : 'Payment has yet to open. Your QR code and receipt will be issued after registration is confirmed.' }}</p>
</section>
@endsection
