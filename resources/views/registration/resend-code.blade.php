@php($vi = app()->getLocale() === 'vi')
@php($wait = max(0, max(session('delegate_challenge.resend_at', 0), session('otp_retry_at.send', 0)) - now()->timestamp))
<div class="otp-help">
    @if(session('code_resent'))
        <p role="status">{{ $vi ? 'Đã gửi mã mới tới' : 'A new code has been sent to' }} {{ session('delegate_challenge.email') }}.</p>
    @endif
    <p>{{ $vi ? 'Chưa nhận được mã? Hãy kiểm tra cả thư mục spam.' : 'Didn’t receive a code? Check your spam or junk folder.' }}</p>
    <form method="post" action="{{ route('delegate.send', ['lang'=>app()->getLocale(), 'next'=>request()->query('next')]) }}">
        @csrf
        <input type="hidden" name="resend" value="1">
        <button type="submit" class="otp-link" data-resend-wait="{{ $wait }}" @disabled($wait > 0)>{{ $vi ? 'Gửi lại mã xác thực' : 'Resend verification code' }}<span data-countdown>{{ $wait ? ' ('.$wait.'s)' : '' }}</span></button>
    </form>
</div>
