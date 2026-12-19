@php($vi = app()->getLocale() === 'vi')
@if($profile?->full_name && !$profile->given_name && !$profile->family_name)
    <p>{{ $vi ? 'Họ tên đã lưu' : 'Previously saved name' }} · {{ $profile->full_name }}</p>
@endif
@foreach(['given_name'=>[$vi ? 'Tên' : 'Given name','given-name'], 'family_name'=>[$vi ? 'Họ' : 'Family name','family-name']] as $key=>[$label,$autocomplete])
    <label>{{ $label }} <span class="required-mark" aria-hidden="true">*</span><input name="{{ $key }}" autocomplete="{{ $autocomplete }}" required maxlength="255" value="{{ old($key,$profile?->$key) }}"></label>
@endforeach
