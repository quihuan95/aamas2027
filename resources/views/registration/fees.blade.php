@extends('layouts.delegate')
@section('title', __('Delegate registration').' · AAMAS 2027')
@section('content')
  <section class="wrap fee-page">
    <div class="card">
@php($vi = app()->getLocale() === 'vi')
<h1>AAMAS 2027 · {{ $vi ? 'Phiếu đăng ký tham dự' : 'Registration form' }}</h1>
<p>The 26th International Conference on Autonomous Agents and Multiagent Systems · 3–7 May 2027 · JW Marriott Hotel Hanoi, Vietnam</p>
@include('registration.progress',['stage'=>0])
@if ($deadline)
    <p class="mb-6"><strong>{{ app()->getLocale() === 'vi' ? 'Hạn Early (dự kiến)' : 'Early registration deadline (proposed)' }}</strong><br>
        <time datetime="{{ $deadline->toIso8601String() }}">{{ $deadline->format('Y-m-d H:i') }} AoE</time>
        · {{ $deadline->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i') }} ({{ __('Hanoi') }})
        <span class="block" data-deadline="{{ $deadline->toIso8601String() }}" data-ended="{{ __('Early registration has ended.') }}"></span>
    </p>
@endif
<p>{{ app()->getLocale() === 'vi' ? 'Lịch dự kiến · Late đến' : 'Proposed schedule · Late through' }} {{ $settings['late'] }} (23:59 AoE) · On-site {{ app()->getLocale() === 'vi' ? 'sau hạn Late' : 'after Late' }}</p>
<section id="packages" class="mb-8 scroll-mt-24"><h2 class="mb-4 text-2xl font-bold">{{ __('Package') }}</h2>
@include('registration.fee-table')
<div class="reference-fees"><table><caption>{{ $vi ? 'Quyền lợi theo gói' : 'What is included' }}</caption>
<thead><tr><th>{{ $vi ? 'Quyền lợi' : 'Benefit' }}</th><th>{{ $vi ? 'Gói có Main' : 'Main packages' }}</th><th>W/T only</th></tr></thead><tbody>
@foreach([
    ['Workshop/Tutorial (03–04/05)', $vi ? 'Theo số ngày chọn' : 'Selected days', $vi ? '1 hoặc 2 ngày' : '1 or 2 days'],
    [$vi ? 'Hội nghị chính (05–07/05), tài liệu' : 'Main conference (5–7 May) and materials', __('Yes'), __('No')],
    [$vi ? 'Giải lao và bữa trưa' : 'Tea breaks and lunch', __('Yes'), $vi ? 'Vào ngày W/T' : 'On W/T days'],
    ['Welcome Reception', __('Yes'), __('No')],
    ['Gala Dinner', $vi ? 'Có, mọi hạng' : 'All categories', $vi ? 'Có thể mua thêm' : 'Extra ticket available'],
    ['Doctoral Consortium', $vi ? 'Miễn phí cho đại biểu được chọn' : 'Free for selected delegates', '—']
] as [$benefit,$main,$workshop])
<tr><th scope="row">{{ $benefit }}</th><td>{{ $main }}</td><td>{{ $workshop }}</td></tr>
@endforeach
</tbody></table></div>
<p>{{ $vi ? 'Mỗi đại biểu được mua thêm tối đa '.$settings['limit'].' vé Gala Dinner, kể cả khi gói đã gồm vé.' : 'Each delegate may buy up to '.$settings['limit'].' extra Gala Dinner tickets, including delegates with a ticket in their package.' }} USD {{ $settings['gala'] }} / {{ $vi ? 'vé' : 'ticket' }}.</p>
<div class="fee-actions">
    <a class="action" href="{{ route('delegate.show',['lang'=>app()->getLocale()]) }}">{{ $vi ? 'Đăng ký ngay' : 'Register now' }}</a>
    <a class="action" href="{{ route('group.show',['lang'=>app()->getLocale()]) }}">{{ $vi ? 'Đăng ký theo nhóm' : 'Register for a Group' }}</a>
</div>
<article class="grid max-w-7xl gap-3 rounded-lg bg-gray-50 p-6"><h2 class="text-xl font-bold">{{ __('Find your attendance package') }}</h2>
<label for="main">{{ __('Will you attend the main conference?') }}</label>
<select class="rounded border bg-white p-2" id="main"><option value="1">{{ __('Yes') }}</option><option value="0">{{ __('No') }}</option></select>
<label for="days">{{ __('How many workshop or tutorial days will you attend?') }}</label>
<select class="rounded border bg-white p-2" id="days"><option>0</option><option>1</option><option>2</option></select>
<label for="paper">{{ __('Will you register a main-track paper?') }}</label>
<select class="rounded border bg-white p-2" id="paper"><option value="0">{{ __('No') }}</option><option value="1">{{ __('Yes') }}</option></select>
<p><strong><output id="result" aria-live="polite"></output></strong></p></article>
</section><section id="authors" class="mb-8 scroll-mt-24"><h2 class="mb-4 text-2xl font-bold">{{ __('For authors') }}</h2>
{{ $vi ? 'Dùng email nộp bài để chọn bài được nhận và người trình bày. Mỗi đăng ký giữ chỗ hai bài. Mỗi hai bài tiếp theo cần thêm một Extra Paper Registration.' : 'Use your submission email to select accepted papers and their presenters. One registration covers two papers. Each additional pair requires an Extra Paper Registration.' }}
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
    @if(!empty($settings['support_email']))<p><a href="mailto:{{ $settings['support_email'] }}">{{ $settings['support_email'] }}</a> · {{ $vi ? 'Phản hồi trong hai ngày làm việc.' : 'Response within two working days.' }}</p>@endif
    <p class="mt-4"><a class="underline" href="{{ route('conference.guide', ['topic'=>'register','section'=>'changes','lang'=>app()->getLocale()]) }}">{{ __('Changes and refunds') }}</a> ·
    <a class="underline" href="{{ route('conference.guide', ['topic'=>'travel','section'=>'visa','lang'=>app()->getLocale()]) }}">{{ __('Visa invitation') }}</a></p>
</section>
</div></section>
@endsection
