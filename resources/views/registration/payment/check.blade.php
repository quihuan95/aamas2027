@extends('layouts.app')

@section('title', 'Check Payment Status - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-2">Check Payment Status</h1>
        <p class="text-gray-600 mb-8">
        Enter your Registration ID (e.g. ICDSAIA 2026 - 0001) or order reference from the payment page.
        Optionally query VNPAY directly to refresh the transaction result.
      </p>

      <form action="{{ route('registration.payment.check.submit') }}" method="post" class="rounded-xl border border-gray-200 p-6 space-y-4 mb-8">
        @csrf
        <div>
          <label for="txn_ref" class="block text-sm font-medium text-gray-700 mb-1">Registration ID or order reference *</label>
          <input type="text" name="txn_ref" id="txn_ref" value="{{ old('txn_ref', $txnRef ?? '') }}" required
            placeholder="e.g. ICDSAIA 2026 - 0001"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-primary">
          @error('txn_ref')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-start gap-2 text-sm text-gray-700">
          <input type="checkbox" name="query_vnpay" value="1" class="mt-1" @checked(old('query_vnpay', true))>
          <span>Query latest result from VNPAY (recommended if status is still pending)</span>
        </label>
        <button type="submit"
          class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">
          Check status
        </button>
      </form>

      @isset($registration)
        @if ($registration)
          <div class="rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Registration record</h2>
            <p class="mb-4 {{ $registration->isPaid() ? 'text-green-700 font-semibold' : 'text-amber-700 font-semibold' }}">
              {{ $registration->status->label() }}
            </p>
            <dl class="text-sm space-y-2">
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Name</dt><dd class="font-medium">{{ $registration->full_name }}</dd></div>
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Email</dt><dd class="font-medium">{{ $registration->email }}</dd></div>
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Amount</dt><dd class="font-medium">{{ number_format($registration->amount_vnd) }} VND</dd></div>
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Created</dt><dd>{{ $registration->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</dd></div>
            </dl>
            <a href="{{ route('registration.payment.status', $registration) }}" class="mt-4 inline-block text-primary font-medium underline">
              Full status page
            </a>
          </div>
        @else
          <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900 text-sm">
            No registration found for reference <strong class="font-mono">{{ $txnRef }}</strong>.
          </div>
        @endif
      @endisset

      @if (! empty($vnpayQuery))
        <div class="mt-8 rounded-xl border border-gray-200 p-6">
          <h2 class="text-lg font-bold text-gray-900 mb-2">VNPAY API response</h2>
          <p class="text-sm text-gray-600 mb-3">HTTP {{ $vnpayQuery['http_status'] }}</p>
          @if (! empty($vnpayQuery['data']))
            <dl class="text-sm space-y-2 mb-4">
              @foreach (['vnp_ResponseCode', 'vnp_Message', 'vnp_TransactionStatus', 'vnp_TransactionNo', 'vnp_PayDate', 'vnp_Amount'] as $field)
                @if (! empty($vnpayQuery['data'][$field]))
                  <div class="flex justify-between gap-4">
                    <dt class="text-gray-600 font-mono text-xs">{{ $field }}</dt>
                    <dd class="font-medium text-right">{{ $vnpayQuery['data'][$field] }}</dd>
                  </div>
                @endif
              @endforeach
            </dl>
          @endif
          <details class="text-sm">
            <summary class="cursor-pointer text-primary font-medium">Raw JSON</summary>
            <pre class="mt-2 overflow-x-auto rounded bg-gray-50 p-3 text-xs">{{ json_encode($vnpayQuery['data'] ?: $vnpayQuery['raw'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
          </details>
        </div>
      @endif
    </div>
  </section>
@endsection
