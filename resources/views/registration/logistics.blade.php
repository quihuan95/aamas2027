@php
    $vi = $lang === 'vi';
    $previous = $saved->get(7,[]);
    $state = old('logistics_form') ? session()->getOldInput() : $previous;
@endphp
<div class="delegate-logistics">
<input type="hidden" name="logistics_form" value="1">
<label class="consent-row"><input class="delegate-switch" type="checkbox" role="switch" name="visa" value="1" @checked(!empty($state['visa'])) aria-controls="passport-information"><span>{{ $vi ? 'Tôi cần thư mời xin thị thực Việt Nam' : 'I need an invitation letter for a Vietnam visa' }}</span></label>
<fieldset id="passport-information" class="passport-fields"><legend>{{ $vi ? 'Thông tin hộ chiếu' : 'Passport information' }}</legend>
@foreach(['passport_name','passport','expiry'] as $field)
<label>{{ $section[2][$field][$vi ? 1 : 0] }}<input name="{{ $field }}" type="{{ $section[2][$field][2] }}" value="{{ $previous[$field] ?? '' }}"></label>
@endforeach</fieldset>
</div>
