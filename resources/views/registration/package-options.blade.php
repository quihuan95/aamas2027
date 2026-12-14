@php($selectedPackage = old('package', $saved->get(5,[])['package'] ?? 'Main'))
@if($lang === 'vi')<h2>Gói đăng ký</h2>@endif
<p>{{ __('Available packages and fees are configured by the Organising Committee.') }}</p>
<div class="package-options" role="radiogroup" aria-label="{{ __('Registration packages') }}">
    @foreach(config('delegate_choices.package') as $value=>[$title,$days,$details])
        @continue($value === 'W/T Only' && $selectedPackage !== $value)
        <label class="package-option">
            <input type="radio" name="package" value="{{ $value }}" @checked($value === $selectedPackage) required>
            <strong>{{ __($title) }}</strong>
            <span>{{ __($days) }}</span>
            <small>{{ __($details) }}</small>
        </label>
    @endforeach
</div>
@if($selectedPackage === 'Main + W/T')
    <label><input type="radio" name="package" value="Main + W/T" checked> {{ __('Previously saved package') }}: Main + W/T</label>
@endif
<p class="package-note">{{ __('Doctoral Consortium is included at no additional charge for selected delegates when attached to a Main Conference registration.') }}</p>
