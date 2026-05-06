@extends('layouts.app')

@section('title', 'Registration Fees - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Registration</h1>
      <p class="text-gray-600 leading-relaxed mb-6">
        The registration fees for ICDSAIA 2026 are as follows:
      </p>

      <div class="overflow-x-auto border border-gray-200 mb-6">
        <table class="min-w-full divide-y divide-gray-200 text-gray-600">
          <thead class="bg-primary/5">
            <tr>
              <th scope="col" class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Registration Category</th>
              <th scope="col" class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Deadline</th>
              <th scope="col" class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Fee</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr>
              <td class="px-4 py-3 font-medium text-gray-900">Early Bird Registration</td>
              <td class="px-4 py-3">15/09 - 22/09/2026</td>
              <td class="px-4 py-3">230 USD</td>
            </tr>
            <tr>
              <td class="px-4 py-3 font-medium text-gray-900">Regular Registration</td>
              <td class="px-4 py-3">22/09 - 30/09/2026</td>
              <td class="px-4 py-3">250 USD</td>
            </tr>
            <tr>
              <td class="px-4 py-3 font-medium text-gray-900">Late Registration</td>
              <td class="px-4 py-3">01/10 - 10/10/2026</td>
              <td class="px-4 py-3">270 USD</td>
            </tr>
          </tbody>
        </table>
      </div>

      <p class="text-gray-600 leading-relaxed mb-8">
        <strong>*</strong> The fee will be reduced by $50 for students and increased by $50 for industry participants.
      </p>

      <h3 class="text-xl font-bold text-gray-900 mb-4">Important Notes</h3>
      <ul class="list-disc list-inside space-y-2 pl-4 text-gray-600 leading-relaxed max-w-3xl">
        <li>At least one author of each accepted paper must complete the registration for the paper to be included in the
          conference program and proceedings.</li>
        <li>Each registration covers one accepted paper.</li>
        <li>Papers that are not registered and presented at the conference will not be included in the official
          proceedings.</li>
        <li>Registration fees are non-refundable.</li>
      </ul>

      {{-- <div class="mt-10 pt-6 border-t border-gray-200">
        <button disabled="true"
          class="inline-flex items-center cursor-not-allowed disabled:opacity-50 disabled:cursor-not-allowed justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
          Register Now
        </button>
      </div> --}}
    </div>
  </section>
@endsection