@php
    $vi = $lang === 'vi';
    $previous = $saved->get(7,[]);
    $state = old('logistics_form') ? session()->getOldInput() : $previous;
    $access = $state['access'] ?? '';
    $switches = [
        'visa'=> $vi ? 'Tôi cần thư mời để xin thị thực Việt Nam' : 'I need an invitation letter for a Vietnam visa',
        'policies'=> $section[2]['policies'][$vi ? 1 : 0],
        'updates'=> $section[2]['updates'][$vi ? 1 : 0],
    ];
@endphp
@if($vi)<h2>Yêu cầu của đại biểu</h2>@endif
<p>{{ $vi ? 'Vui lòng cho biết các hỗ trợ bạn cần trong thời gian hội nghị.' : 'Please tell us about any arrangements needed during the conference.' }}</p>
<div class="delegate-logistics">
<input type="hidden" name="logistics_form" value="1">
<label>{{ $section[2]['diet'][$vi ? 1 : 0] }}
<select name="diet"><option value="">{{ $vi ? 'Chọn chế độ ăn' : 'Select dietary requirement' }}</option>
@foreach($section[2]['diet'][3] as $diet)<option @selected(($state['diet'] ?? '') === $diet) value="{{ $diet }}">{{ __($diet) }}</option>@endforeach</select></label>
<label>{{ $section[2]['allergies'][$vi ? 1 : 0] }}<input name="allergies" maxlength="2000" value="{{ $previous['allergies'] ?? '' }}"></label>
<label>{{ $vi ? 'Yêu cầu hỗ trợ tiếp cận' : 'Accessibility requirements' }}
<select name="access"><option value="">{{ $vi ? 'Chọn hỗ trợ' : 'Select accessibility support' }}</option>
@foreach(array_unique(array_filter(['None','Accessibility support','Nursing room',$access])) as $choice)<option value="{{ $choice }}" @selected($access===$choice)>{{ __($choice) }}</option>@endforeach</select></label>
@foreach($switches as $key=>$text)
<label class="consent-row"><input class="delegate-switch" type="checkbox" role="switch" name="{{ $key }}" value="1" @checked(!empty($state[$key])) @required($key==='policies') @if($key==='visa') aria-controls="passport-information" @endif><span>{{ $text }}</span></label>
@if($key==='visa')
<fieldset id="passport-information" class="passport-fields"><legend>{{ $vi ? 'Thông tin hộ chiếu' : 'Passport information' }}</legend>
@foreach(['passport_name','passport','expiry'] as $field)
<label>{{ $section[2][$field][$vi ? 1 : 0] }}<input name="{{ $field }}" type="{{ $section[2][$field][2] }}" value="{{ $previous[$field] ?? '' }}"></label>
@endforeach</fieldset>
@endif
@endforeach
</div>
