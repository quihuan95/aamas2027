@php($selectedPackage = old('package', $saved->get(5,[])['package'] ?? 'Main'))
@if($lang === 'vi')<h2>Gói đăng ký</h2>@endif
<p>{{ __('Available packages and fees are configured by the Organising Committee.') }}</p>
<div class="package-options" role="radiogroup" aria-label="{{ __('Registration packages') }}">
    @foreach(config('delegate_choices.package') as $value=>[$title,$days,$details])
        @continue($value === 'W/T Only')
        <label class="package-option">
            <input type="radio" name="package" value="{{ $value }}" @disabled(!empty($saved->get(4,[])["main"]) && str_starts_with($value,"W/T Only")) @checked($value === $selectedPackage) required>
            <strong>{{ __($title) }}</strong>
            <span>{{ __($days) }}</span>
            <small>{{ __($details) }}</small>
        </label>
    @endforeach
</div>
<p class="package-note">{{ __('Doctoral Consortium is included at no additional charge for selected delegates when attached to a Main Conference registration.') }}</p>
