@extends('layouts.app')

@section('title', 'Registration Information - ICDSAIA 2026')

@section('content')
  @php
    $wire = config('registration.wire_transfer');
    $supportEmail = config('registration.support_email');
  @endphp
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-6">Registration Information</h1>

      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        At least one author of each accepted paper must complete a full conference registration before the camera-ready paper is submitted.
        One full registration covers one accepted paper. Registration is mandatory for the inclusion of the paper in the conference proceedings.
      </p>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Registration Fees</h2>
      <div class="overflow-x-auto border border-gray-200 mb-8">
        <table class="min-w-full divide-y divide-gray-200 text-gray-600 text-sm">
          <thead class="bg-primary/5">
            <tr>
              <th class="px-4 py-3 text-left font-semibold text-gray-900">Registration Category</th>
              @foreach (config('registration.categories') as $category)
                <th class="px-4 py-3 text-left font-semibold text-gray-900">
                  {{ $category['label'] }}<br>
                  <span class="font-normal">{{ $category['dates'] }}</span>
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            @foreach (config('registration.participant_types') as $typeKey => $type)
              <tr>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $type['label'] }}</td>
                @foreach (config('registration.categories') as $catKey => $category)
                  @php $fee = config("registration.fees.{$catKey}.{$typeKey}"); @endphp
                  @if ((float) $fee['usd'] <= 0)
                    <td class="px-4 py-3 font-semibold text-green-700">Free</td>
                  @else
                    <td class="px-4 py-3">
                      {{ number_format((float) $fee['usd'], 0) }} USD<br>
                      <span class="text-gray-500">({{ number_format($fee['vnd'], 0, ',', '.') }} VND)</span>
                    </td>
                  @endif
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <h3 class="text-xl font-bold text-gray-900 mb-3">One-Day Registration</h3>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        Participants who wish to attend the conference for one day only may register for <strong>USD 30 per day</strong>.
        One-day registration must be completed through the conference registration portal by <strong>15 October 2026</strong>.
        Please register and complete the payment via:
        <a href="{{ route('registration.payment.create') }}" class="text-primary underline break-all">https://icdsaia2026.org/registration/payment</a>
      </p>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Important Notes</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed max-w-4xl mb-8">
        <li>At least one author of each accepted paper must complete a full conference registration before the camera-ready paper is submitted.</li>
        <li>One full registration covers one accepted paper.</li>
        <li>Registration is mandatory for the paper to be included in the conference proceedings.</li>
        <li>At least one author of each accepted paper must present the paper at the conference. Papers that are not presented will not be included in the official proceedings.</li>
        <li>Student participants must provide a valid Student ID or proof of student status.</li>
        <li>Registration fees are non-refundable.</li>
        <li>For bank transfers, all applicable bank charges shall be borne by the participant.</li>
        <li>Participants are required to retain their proof of payment for the registration process and camera-ready submission.</li>
      </ul>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Registration Benefits</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed max-w-4xl mb-8">
        <li>Admission to the conference sessions</li>
        <li>Conference materials</li>
        <li>Coffee breaks</li>
        <li>Lunches</li>
        <li>Banquet access</li>
        <li>Certificate of Attendance (soft copy)</li>
      </ul>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Payment Information</h2>
      <h3 class="text-xl font-bold text-gray-900 mb-3">International Bank Transfer (SWIFT)</h3>
      <p class="text-gray-600 leading-relaxed mb-4 max-w-4xl">
        Participants from outside Vietnam may pay the conference registration fee by international bank transfer via SWIFT using the following bank details:
      </p>
      <div class="rounded-xl border border-gray-200 p-6 space-y-2 text-sm text-gray-700 mb-6 max-w-3xl">
        <p><strong>Account Holder:</strong> {{ $wire['account_holder'] }}</p>
        <p><strong>Account Number:</strong> {{ $wire['account_number'] }}</p>
        <p><strong>Bank:</strong> {{ $wire['bank'] }}</p>
        <p><strong>Bank Address:</strong> {{ $wire['bank_address'] }}</p>
        <p><strong>SWIFT Code:</strong> {{ $wire['swift_code'] }}</p>
      </div>
      <div class="text-gray-600 leading-relaxed space-y-3 max-w-4xl mb-8">
        <p>After completing the registration form, participants will receive a Registration ID.</p>
        <p>
          Please use the following format as the transfer reference:<br>
          <strong>{{ $wire['reference_hint'] }}</strong>
        </p>
        <p>
          <strong>Important:</strong> All applicable bank transfer charges, including intermediary or correspondent bank fees, shall be borne by the participant.
          Participants should ensure that the full registration fee is received by the conference account.
        </p>
        <p>
          After completing the bank transfer, please send the proof of payment to:
          <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
        </p>
      </div>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Post-Payment Submission</h2>
      <p class="text-gray-600 leading-relaxed mb-3 max-w-4xl">
        After completing the registration payment, authors of accepted papers should prepare the following documents for the camera-ready submission:
      </p>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed max-w-4xl mb-8">
        <li>Proof of registration/payment</li>
        <li>Final camera-ready manuscript in PDF format</li>
        <li>Source file (Microsoft Word or complete LaTeX source package)</li>
        <li>
          <a href="https://docs.google.com/document/d/11uY3Tx2y6NNpgg-PwW-PivSKDh_6968P/edit"
            target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer License-to-Publish form</a>
        </li>
        <li>Response to Reviewers document, if the paper was accepted after revision</li>
      </ul>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Camera-Ready Submission</h2>
      <p class="text-gray-600 leading-relaxed mb-2 max-w-4xl">
        Camera-ready submission deadline: <strong>07 October 2026</strong>
      </p>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        Camera-Ready Submission Portal:
        <a href="https://cmt3.research.microsoft.com/ICDSAIA2026/Submission/Manage" target="_blank" rel="noopener noreferrer" class="text-primary underline">
          CMT – ICDSAIA 2026 Manage Submissions
        </a>
      </p>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Visa Invitation Letter</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed max-w-4xl mb-8">
        <li>
          Authors who require an invitation letter to support a visa application may contact
          <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
        </li>
        <li>Please provide proof of registration payment when requesting the invitation letter.</li>
      </ul>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Conference Information</h2>
      <div class="text-gray-600 leading-relaxed space-y-1 max-w-4xl mb-8">
        <p><strong>Conference:</strong> International Conference on Data Science, Artificial Intelligence and Applications (ICDSAIA 2026)</p>
        <p><strong>Date:</strong> 09-10 December 2026</p>
        <p><strong>Venue:</strong> East Asia University of Technology, Hanoi, Vietnam</p>
      </div>

      <h2 class="text-2xl font-bold text-gray-900 mb-4">Contact</h2>
      <div class="text-gray-600 leading-relaxed space-y-1 max-w-4xl mb-10">
        <p><strong>Registration Team:</strong> ICDSAIA 2026 Registration Team</p>
        <p>
          <strong>Email:</strong>
          <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
        </p>
      </div>

      <div class="flex flex-wrap gap-4">
        <a href="{{ route('registration.payment.create') }}"
          class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">
          Register Now
        </a>
      </div>
    </div>
  </section>
@endsection
