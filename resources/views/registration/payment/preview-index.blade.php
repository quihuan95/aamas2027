@extends('layouts.app')

@section('title', 'Registration Feedback Preview - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 space-y-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Registration Feedback Preview</h1>
        <p class="text-sm text-amber-800 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3">
          Local/testing only. These pages render sample data so you can review UI copy and email HTML without PayPal.
        </p>
      </div>

      <div>
        <h2 class="text-xl font-bold text-gray-900 mb-3">Website responses (Online / PayPal)</h2>
        <ul class="space-y-2 text-sm">
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.ui', 'paypal-success') }}" target="_blank">Successful payment</a></li>
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.ui', 'paypal-cancelled') }}" target="_blank">Cancel payment</a></li>
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.ui', 'paypal-failed') }}" target="_blank">Unsuccessful payment</a></li>
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.ui', 'status-paypal-paid') }}" target="_blank">Status page (PayPal paid)</a></li>
        </ul>
      </div>

      <div>
        <h2 class="text-xl font-bold text-gray-900 mb-3">Website responses (Bank transfer)</h2>
        <ul class="space-y-2 text-sm">
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.ui', 'bank-transfer') }}" target="_blank">Thank you + wire transfer instructions</a></li>
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.ui', 'status-bank-pending') }}" target="_blank">Status page (bank pending)</a></li>
        </ul>
      </div>

      <div>
        <h2 class="text-xl font-bold text-gray-900 mb-3">Emails</h2>
        <ul class="space-y-2 text-sm">
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.email', 'email-paypal') }}" target="_blank">Confirmation email — Successful Payment</a></li>
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.email', 'email-cancelled') }}" target="_blank">Notification email — Cancelled Payment</a></li>
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.email', 'email-failed') }}" target="_blank">Notification email — Failed / Unsuccessful Payment</a></li>
          <li><a class="text-primary underline" href="{{ route('registration.payment.preview.email', 'email-bank') }}" target="_blank">Confirmation email — Bank Transfer (Pending)</a></li>
        </ul>
        <p class="text-xs text-gray-500 mt-2">
          Subject format: ICDSAIA 2026 Registration Confirmation - Dr. Test User - ICDSAIA 2026 - 0001
        </p>
      </div>

      <div>
        <h2 class="text-xl font-bold text-gray-900 mb-3">Live form flow</h2>
        <ul class="space-y-2 text-sm">
          <li><a class="text-primary underline" href="{{ route('registration.payment.create') }}">Open registration form</a> — chọn <strong>Wire Transfer</strong> để test phản hồi chuyển khoản thật (lưu DB + gửi mail log).</li>
          <li>PayPal cần <code>PAYPAL_CLIENT_SECRET</code> trong .env mới checkout được.</li>
          <li>Email local đang dùng <code>MAIL_MAILER=log</code> → xem nội dung trong <code>storage/logs/laravel.log</code>.</li>
        </ul>
        <p class="text-xs text-gray-500 mt-2">Support email: {{ $supportEmail }}</p>
      </div>
    </div>
  </section>
@endsection
