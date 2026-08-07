@extends('layouts.app')

@section('title', 'Registration Fees - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Registration</h1>
      <p class="text-gray-600 leading-relaxed mb-6">The registration fees for ICDSAIA 2026 are as follows:</p>

      <div class="overflow-x-auto border border-gray-200 mb-6">
        <table class="min-w-full divide-y divide-gray-200 text-gray-600 text-sm">
          <thead class="bg-primary/5">
            <tr>
              <th class="px-4 py-3 text-left font-semibold text-gray-900">Registration Category</th>
              @foreach (config('registration.categories') as $category)
                <th class="px-4 py-3 text-left font-semibold text-gray-900">{{ $category['label'] }}<br><span class="font-normal">{{ $category['dates'] }}</span></th>
              @endforeach
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            @foreach (config('registration.participant_types') as $typeKey => $type)
              <tr>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $type['label'] }}</td>
                @foreach (config('registration.categories') as $catKey => $category)
                  @php $fee = config("registration.fees.{$catKey}.{$typeKey}"); @endphp
                  <td class="px-4 py-3">{{ number_format((float) $fee['usd'], 2) }} USD / {{ number_format($fee['vnd']) }} VND</td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <h3 class="text-xl font-bold text-gray-900 mb-4">Payment Methods</h3>
      <ul class="list-disc list-inside space-y-2 pl-4 text-gray-600 leading-relaxed max-w-3xl mb-6">
        <li><strong>PayPal:</strong> An online payment processing fee will be added automatically to the conference registration fee.</li>
        <li><strong>Wire Transfer:</strong> Bank charges must be paid at your expense. Send proof of payment to {{ config('registration.support_email') }}.</li>
      </ul>

      <h3 class="text-xl font-bold text-gray-900 mb-4">Important Notes</h3>
      <ul class="list-disc list-inside space-y-2 pl-4 text-gray-600 leading-relaxed max-w-3xl mb-8">
        <li>At least one author of each accepted paper must complete the registration for the paper to be included in the conference program and proceedings.</li>
        <li>Each registration covers one accepted paper.</li>
        <li>Registration fees are non-refundable.</li>
      </ul>

      <div class="flex flex-wrap gap-4">
        <a href="{{ route('registration.payment.create') }}" class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">Register Now</a>
        <a href="{{ route('registration.payment.check') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Check payment status</a>
      </div>
    </div>
  </section>
@endsection
