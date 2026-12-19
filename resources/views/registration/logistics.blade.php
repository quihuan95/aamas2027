@php
    $vi = $lang === 'vi';
    $previous = $saved->get(7,[]);
    $state = old('logistics_form') ? session()->getOldInput() : $previous;
@endphp
<div class="delegate-logistics">
<input type="hidden" name="logistics_form" value="1">
@foreach(['diet','allergies','wheelchair','interpreter','nursing','access'] as $field)
    @include('registration.logistics-field')
@endforeach
<label class="consent-row"><input class="delegate-switch" type="checkbox" role="switch" name="visa" value="1" @checked(!empty($state['visa'])) aria-controls="passport-information"><span>{{ $vi ? 'Tôi cần thư mời xin thị thực Việt Nam' : 'I need an invitation letter for a Vietnam visa' }}</span></label>
<fieldset id="passport-information" class="passport-fields"><legend>{{ $vi ? 'Thông tin hộ chiếu' : 'Passport information' }}</legend>
@foreach(['before_payment','passport_name','dob','gender','nationality','passport','expiry','arrival_date','departure_date','port'] as $field)
    @include('registration.logistics-field')
@endforeach
<a href="https://evisa.xuatnhapcanh.gov.vn">{{ $vi ? 'Hướng dẫn e-visa Việt Nam' : 'Vietnam e-visa instructions' }}</a>
</fieldset>
@foreach(['conduct','terms','privacy','attendee_list','sponsors','photos','volunteer'] as $field)
    @continue($field === 'volunteer' && !in_array($saved->get(3,[])['category'] ?? '', ['Student','Student/Retired']))
    @include('registration.logistics-field')
@endforeach
</div>
