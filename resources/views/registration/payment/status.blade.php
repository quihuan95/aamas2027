@extends('layouts.app')

@section('title', 'Registration Status - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-6">Registration Status</h1>

      @if ($registration->isPending())
        <div id="auto-check-notice" class="mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
          Payment is pending. Checking transaction status automatically...
        </div>
      @endif

      <div class="mb-6 rounded-lg border px-4 py-3 {{ $registration->isPaid() ? 'border-green-200 bg-green-50 text-green-900' : ($registration->status->value === 'failed' ? 'border-red-200 bg-red-50 text-red-900' : ($registration->status->value === 'cancelled' ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-blue-200 bg-blue-50 text-blue-900')) }}">
        <p class="font-semibold text-lg">{{ $registration->status->label() }}</p>
        @if ($registration->isPaid() && $registration->ipn_confirmed_at)
          <p class="text-sm mt-1">Confirmed by VNPAY (IPN) at {{ $registration->ipn_confirmed_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}.</p>
        @elseif ($registration->isPaid())
          <p class="text-sm mt-1">Paid at {{ $registration->paid_at?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}.</p>
        @endif
      </div>

      <dl class="rounded-xl border border-gray-200 divide-y divide-gray-200 text-sm mb-8">
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Registration ID</dt><dd class="font-medium text-right">{{ $registration->registration_id }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Order reference</dt><dd class="font-mono font-medium text-right">{{ $registration->txn_ref }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Name</dt><dd class="font-medium text-right">{{ $registration->displayName() }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Email</dt><dd class="font-medium text-right">{{ $registration->email }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Country</dt><dd class="font-medium text-right">{{ $registration->country }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Conference type</dt><dd class="font-medium text-right">{{ $registration->participantTypeLabel() }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Registration period</dt><dd class="font-medium text-right">{{ $registration->categoryLabel() }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Total amount</dt><dd class="font-medium text-right">{{ $registration->amount_usd }} USD / {{ number_format($registration->amount_vnd) }} VND</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Payment type</dt><dd class="font-medium text-right">{{ $registration->paymentMethodLabel() }}</dd></div>
        @if ($registration->vnp_transaction_no)
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">VNPAY transaction</dt><dd class="font-medium text-right">{{ $registration->vnp_transaction_no }}</dd></div>
        @endif
      </dl>

      <p class="text-sm text-gray-600 mb-6">Need help? Contact <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a></p>

      <div class="flex flex-wrap gap-4">
        <a href="{{ route('registration.payment.check', ['txn_ref' => $registration->registration_id]) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Re-check with VNPAY</a>
        @unless ($registration->isPaid())
          <a href="{{ route('registration.payment.create') }}" class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">Register again</a>
        @endunless
      </div>
    </div>
  </section>

  @if ($registration->isPending())
    @push('scripts')
      <script>
        (function () {
          const endpoint = @json(route('registration.payment.status.auto-check', $registration));
          const noticeEl = document.getElementById('auto-check-notice');
          let attempts = 0;
          const maxAttempts = 12;
          const intervalMs = 10000;

          const updateNotice = (message, style) => {
            if (!noticeEl) return;
            noticeEl.textContent = message;
            noticeEl.className = 'mb-6 rounded-lg border px-4 py-3 text-sm ' + style;
          };

          const tick = async () => {
            attempts += 1;
            try {
              const response = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
              const data = await response.json();
              if (data.status === 'paid') {
                updateNotice('Payment confirmed. Reloading...', 'border-green-200 bg-green-50 text-green-900');
                setTimeout(() => window.location.reload(), 1200);
                return;
              }
              if (data.status === 'failed' || data.status === 'cancelled') {
                updateNotice('Payment result updated. Reloading...', 'border-amber-200 bg-amber-50 text-amber-900');
                setTimeout(() => window.location.reload(), 1200);
                return;
              }
              if (attempts >= maxAttempts) {
                updateNotice('Still pending. Please use Re-check with VNPAY.', 'border-amber-200 bg-amber-50 text-amber-900');
                return;
              }
              setTimeout(tick, intervalMs);
            } catch (error) {
              if (attempts >= maxAttempts) return;
              setTimeout(tick, intervalMs);
            }
          };

          setTimeout(tick, 3000);
        })();
      </script>
    @endpush
  @endif
@endsection
