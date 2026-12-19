@php($vi = app()->getLocale() === 'vi')
<div class="social-signin">
<div class="social-divider">{{ $vi ? 'hoặc' : 'or' }}</div>
<div class="social-options">
@foreach(['google'=>'Google','orcid'=>'ORCID'] as $provider=>$label)
    @php($enabled = config("services.$provider.client_id") && config("services.$provider.client_secret"))
    @if($enabled)
        <a class="social-option" href="{{ route('delegate.social',[$provider,'lang'=>app()->getLocale()]) }}">
    @else
        <button class="social-option" type="button" disabled title="{{ $vi ? 'Chưa khả dụng' : 'Currently unavailable' }}">
    @endif
        <img src="{{ asset('landing/assets/'.($provider === 'google' ? 'signin-google.svg' : 'signin-orcid.png')) }}" width="18" height="18" alt="">
        <span>{{ ($vi ? 'Đăng nhập bằng ' : 'Sign in with ').$label }}</span>
    @if($enabled)</a>@else</button>@endif
@endforeach
</div>
@if(session('social_notice'))<p role="status">{{ session('social_notice') }}</p>@endif
</div>
