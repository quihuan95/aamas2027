@php
    $locale = app()->getLocale();
    $vi = $locale === 'vi';
    $names = $vi
        ? ['Phí đăng ký','Tài khoản','Thông tin cá nhân','Hạng đại biểu','Bài báo','Gói tham dự','Dịch vụ bổ sung','Hậu cần và cam kết','Thanh toán']
        : ['Registration fees','Account','Personal information','Category','Papers','Package','Add-ons','Logistics and consent','Payment'];
    $heading = $stage === 0 ? $names[0] : $__env->yieldContent('heading');
    $showPaperStep = !empty($showPaperStep);
    $paperStepVisible = $stage === 3 ? (bool) old('author', $showPaperStep) : $showPaperStep;
    $links = [0=>route('registration.fees',['lang'=>$locale])];
    if (empty(session('delegate_email'))) $links[1] = route('delegate.show',['lang'=>$locale]);
    if (isset($saved)) {
        $links[2] = route('delegate.show',['lang'=>$locale]);
        foreach (range(3,8) as $id) {
            if ($id !== 4 || !empty($showPaperStep)) $links[$id] = route('draft.edit',[$id,'lang'=>$locale]);
        }
    }
@endphp
<nav class="registration-progress" aria-label="{{ $vi ? 'Tiến trình đăng ký' : 'Registration progress' }}">
    <div class="progress-caption">
        <span>{{ $vi ? 'Bước hiện tại' : 'Current step' }}</span>
        @if($stage === 0)
            <h2>{{ $vi ? 'Bước' : 'Step' }} 0 · {{ $heading }}</h2>
        @else
            <h1>{{ $vi ? 'Bước' : 'Step' }} {{ $stage }} · {{ $heading }}</h1>
        @endif
    </div>
    <div class="progress-scroll" tabindex="0">
        <ol class="progress-track">
            @foreach($names as $id=>$name)
                @continue($id === 4 && $stage !== 3 && !$paperStepVisible)
                <li @class(['is-past' => $id < $stage]) @if($id === $stage) aria-current="step" @endif
                    @if($id === 4 && $stage === 3) data-paper-step @if(!$paperStepVisible) hidden @endif @endif>
                    @if(isset($links[$id]) && $id !== $stage)<a href="{{ $links[$id] }}">@else<span class="progress-label">@endif
                        <span class="progress-number">{{ $id }}</span>
                        <span class="progress-name"><span aria-hidden="true" class="progress-name-sizer">{{ $name }}</span><span>{{ $name }}</span></span>
                    @if(isset($links[$id]) && $id !== $stage)</a>@else</span>@endif
                </li>
            @endforeach
        </ol>
    </div>
</nav>
