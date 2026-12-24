@php
    $vi = $lang === 'vi';
    $policies = \App\Support\RegistrationPricing::settings();
    $exemptions = preg_split('/[\s,;]+/', $policies['visa_exemptions'] ?? '', flags: PREG_SPLIT_NO_EMPTY);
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
<p data-passport-expiry-warning role="status" hidden>{{ $vi ? 'Hộ chiếu của bạn còn hiệu lực dưới 6 tháng kể từ ngày khởi hành.' : 'Your passport is valid for less than 6 months from departure' }}</p>
<p data-visa-exemptions="{{ implode(',', $exemptions) }}" role="status" @if(!in_array(strtoupper($state['nationality'] ?? $previous['nationality'] ?? $profile->country), $exemptions, true)) hidden @endif>{{ $vi ? 'Quốc tịch này có thể thuộc diện miễn thị thực. Kiểm tra điều kiện và thời gian lưu trú trước khi đi.' : 'This nationality may qualify for visa exemption. Check eligibility and permitted stay before travelling.' }}</p>
<a href="https://evisa.xuatnhapcanh.gov.vn">{{ $vi ? 'Hướng dẫn e-visa Việt Nam' : 'Vietnam e-visa instructions' }}</a>
</fieldset>
<p>
    @if($policies['conduct_url'])<a href="{{ $policies['conduct_url'] }}">Code of Conduct</a> · @endif
    <a href="{{ route('conference.guide', ['register', 'changes', 'lang' => $lang]) }}">{{ __('Changes and refunds') }}</a>
    @if($policies['privacy_url']) · <a href="{{ $policies['privacy_url'] }}">{{ $vi ? 'Chính sách dữ liệu cá nhân' : 'Privacy policy' }}</a>@endif
</p>
@foreach(['conduct','terms','privacy','attendee_list','sponsors','photos','volunteer'] as $field)
    @continue($field === 'volunteer' && !in_array($saved->get(3,[])['category'] ?? '', ['Student','Student/Retired']))
    @include('registration.logistics-field')
@endforeach
</div>
