@extends('layouts.app')
@section('title', __('Delegate registration').' · AAMAS 2027')
@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-6">{{ __('Delegate registration') }}</h1>

<p class="mb-8 text-gray-600">{{ __('Registration has yet to open. Fees, deadlines and hotel booking dates will be published here.') }}</p><p class="mb-8"><a class="rounded bg-primary px-4 py-2 text-white" href="{{ route('delegate.show', ['lang' => app()->getLocale()]) }}">{{ __('Prepare my profile') }}</a></p>
@if ($deadline)
    <p class="mb-6"><strong>{{ __('Early registration deadline') }}</strong><br>
        <time datetime="{{ $deadline->toIso8601String() }}">{{ $deadline->format('Y-m-d H:i') }} AoE</time>
        · {{ $deadline->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i') }} ({{ __('Hanoi') }})
        <span class="block" data-deadline="{{ $deadline->toIso8601String() }}" data-ended="{{ __('Early registration has ended.') }}"></span>
    </p>
@endif
<p class="mb-6"><a class="font-semibold text-primary underline" href="{{ route('conference.guide', ['topic'=>'register','section'=>'groups','lang'=>app()->getLocale()]) }}">{{ app()->getLocale() === 'vi' ? 'Đăng ký theo nhóm' : 'Register for a Group' }}</a></p>
<section id="packages" class="mb-8 scroll-mt-24"><h2 class="mb-4 text-2xl font-bold">{{ __('Package') }}</h2>
      <div class="overflow-x-auto border border-gray-200 mb-8">
        <table class="min-w-full divide-y divide-gray-200 text-gray-600 text-sm">
          <thead class="bg-primary/5">
            <tr>
<th class="px-4 py-3 text-left">{{ __('Package') }}</th><th class="px-4 py-3 text-left">{{ __('Workshop/tutorial days') }}</th></tr></thead>
<tbody class="divide-y divide-gray-200 bg-white">
@foreach (['Main Conference' => '0', 'Main + Workshop/Tutorial' => '1–2', 'Workshop/Tutorial Only' => '1–2'] as $name => $days)
<tr><th class="px-4 py-3 text-left">{{ __($name) }}</th><td class="px-4 py-3">{{ $days }}</td></tr>
@endforeach
</tbody></table></div>
<p class="mb-4">{{ __('Main registration includes three conference days, materials, breaks, lunches and the Welcome Reception. Regular and Industry also include the Conference Dinner.') }}</p>
<p class="mb-6">{{ __('Workshop-only registration includes breaks and lunch on the selected days. Selected Doctoral Consortium delegates can attend the consortium with a Main registration.') }}</p>
<article class="grid max-w-7xl gap-3 rounded-lg bg-gray-50 p-6"><h2 class="text-xl font-bold">{{ __('Find your attendance package') }}</h2>
<label for="main">{{ __('Will you attend the main conference?') }}</label>
<select class="rounded border bg-white p-2" id="main"><option value="1">{{ __('Yes') }}</option><option value="0">{{ __('No') }}</option></select>
<label for="days">{{ __('How many workshop or tutorial days will you attend?') }}</label>
<select class="rounded border bg-white p-2" id="days"><option>0</option><option>1</option><option>2</option></select>
<label for="paper">{{ __('Will you register a main-track paper?') }}</label>
<select class="rounded border bg-white p-2" id="paper"><option value="0">{{ __('No') }}</option><option value="1">{{ __('Yes') }}</option></select>
<p><strong><output id="result" aria-live="polite"></output></strong></p></article>
</section><section id="authors" class="mb-8 scroll-mt-24"><h2 class="mb-4 text-2xl font-bold">{{ __('For authors') }}</h2>
{{ __('Use the email on your paper submission. When registration opens, you can select your accepted papers and their presenters. One registration covers up to two papers. Each additional pair requires an Extra Paper Registration.') }}
</section><section id="hotel" class="mb-8 scroll-mt-24"><h2 class="mb-4 text-2xl font-bold">{{ __('Staying in Hanoi') }}</h2>
{{ __('Delegates can book one Deluxe or Deluxe Lake View room for themselves at JW Marriott Hotel Hanoi during registration. Availability varies by night.') }}
</section>
<section class="mb-8 max-w-7xl">
    <h2 class="mb-4 text-2xl font-bold">{{ __('Frequently asked questions') }}</h2>
    @foreach ([
        ['Which email should I use?', 'Use the email associated with your accepted paper or scholarship application.'],
        ['Can I return to my draft?', 'Yes. Sign in with the same email to continue editing your saved profile.'],
        ['When can I pay?', 'Payment opens after the organizers approve the fees and payment arrangements.'],
    ] as [$question, $answer])
        <details class="border-b py-3"><summary class="cursor-pointer font-semibold">{{ __($question) }}</summary><p class="mt-2">{{ __($answer) }}</p></details>
    @endforeach
    <p class="mt-4"><a class="underline" href="{{ route('conference.guide', ['topic'=>'register','section'=>'changes','lang'=>app()->getLocale()]) }}">{{ __('Changes and refunds') }}</a> ·
    <a class="underline" href="{{ route('conference.guide', ['topic'=>'travel','section'=>'visa','lang'=>app()->getLocale()]) }}">{{ __('Visa invitation') }}</a></p>
</section>
</div></section>
@endsection
