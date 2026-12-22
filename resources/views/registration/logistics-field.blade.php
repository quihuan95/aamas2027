@php
    $spec = $section[2][$field];
    $fallback = ['port'=>'Noi Bai', 'nationality'=>$profile->country, 'diet'=>$profile->dietary_requirements ?: 'None', 'access'=>$profile->accessibility];
    if (!empty($profile->dietary_requirements) && !in_array($profile->dietary_requirements,$section[2]['diet'][3])) {
        $fallback['diet'] = 'Allergy';
        $fallback['allergies'] = $profile->dietary_requirements;
    }
    $value = $state[$field] ?? $previous[$field] ?? $fallback[$field] ?? '';
    $required = in_array($field, ['conduct','terms','privacy']);
@endphp
@if($spec[2] === 'checkbox')
<label class="consent-row">
    <input class="delegate-switch" type="checkbox" role="switch" name="{{ $field }}" value="1" @checked($value) @required($required)>
    <span>{{ $spec[$vi ? 1 : 0] }} @if($required)<span class="required-mark" aria-hidden="true">*</span>@endif</span>
</label>
@else
<label>{{ $spec[$vi ? 1 : 0] }}
@if($spec[2] === 'select')
    <select name="{{ $field }}">@foreach($spec[3] as $option)<option value="{{ $option }}" @selected($value === $option)>{{ $field === 'nationality' ? \Locale::getDisplayRegion('und_'.$option, app()->getLocale()) : __($option) }}</option>@endforeach</select>
@else
    <input type="{{ $spec[2] }}" name="{{ $field }}" value="{{ $value }}" @if($field === 'expiry') min="{{ $expiryDate }}" @endif>
@endif
</label>
@endif
