@extends('layouts.delegate')
@section('title', __('Delegate registration'))
@section('content')
  <section class="wrap fee-page">
    <div class="card">
@php
    $vi = app()->getLocale() === 'vi';
    $start = \Carbon\CarbonImmutable::parse($settings['conference_start']);
    $end = \Carbon\CarbonImmutable::parse($settings['conference_end']);
    $main = \Carbon\CarbonImmutable::parse($settings['main_start']);
@endphp
<h1>AAMAS 2027 · {{ $vi ? 'Phiếu đăng ký tham dự' : 'Registration form' }}</h1>
<p>{{ __('The 26th International Conference on Autonomous Agents and Multiagent Systems') }} ·
    {{ $start->format($vi ? 'd/m/Y' : 'j M Y') }} – {{ $end->format($vi ? 'd/m/Y' : 'j M Y') }} ·
    {{ __('JW Marriott Hotel Hanoi, Vietnam') }}</p>
@if(!config('aamas.payments_enabled'))
    <p role="status">{{ $vi ? 'Có thể điền và lưu nháp. Thanh toán chưa mở.' : 'You can complete and save a draft. Payment is not open yet.' }}</p>
@elseif($testQuote = \App\Support\RegistrationPricing::testCheckout())
    <p role="status"><strong>{{ $vi ? 'Thanh toán thử' : 'Test payment' }} · {{ number_format($testQuote['total'], 2) }} USD.</strong>
        {{ $vi ? 'Áp dụng cho mỗi đơn cá nhân hoặc đơn nhóm. Không thu tiền thật.' : 'Applies per individual or group order. No real money is collected.' }}</p>
@endif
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
    [($vi ? 'Workshop/Tutorial' : 'Workshops and tutorials').' ('.$start->format('d/m').' – '.$start->addDay()->format('d/m').')', $vi ? 'Theo số ngày chọn' : 'Selected days', $vi ? '1 hoặc 2 ngày' : '1 or 2 days'],
    [($vi ? 'Hội nghị chính và tài liệu' : 'Main conference and materials').' ('.$main->format('d/m').' – '.$end->format('d/m').')', __('Yes'), __('No')],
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
    <a class="action" href="{{ route('group.show',['lang'=>app()->getLocale()]) }}">{{ $vi ? 'Đăng ký theo nhóm' : 'Register for a group' }}</a>
    <a class="action outline" href="{{ route('delegate.account', ['lang' => app()->getLocale()]) }}">{{ __('My Registration') }}</a>
</div>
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
