@php
    $vi = $lang === 'vi';
    $services = old('service_cards') ? session()->getOldInput() : $saved->get(6, []);
    $pricing = \App\Support\RegistrationPricing::settings();
    $ticketLimit = \App\Support\RegistrationPricing::remainingGalaTickets($pricing);
    $price = fn ($amount) => is_numeric($amount) ? number_format($amount,2).' USD' : ($vi ? 'Chờ BTC' : 'Pending');
    $options = [
        'dinner_enabled' => [$vi ? 'Vé Gala Dinner mua thêm · '.$pricing['gala'].' USD' : 'Extra Gala Dinner tickets · USD '.$pricing['gala'], $vi ? 'Mỗi đại biểu được mua thêm tối đa '.$pricing['limit'].' vé' : 'Up to '.$pricing['limit'].' extra tickets per delegate', $vi ? 'Thêm vé' : 'Add ticket', ['guest_dinners','companions']],
        'transfer' => [$vi ? 'Đưa đón sân bay Nội Bài' : 'Airport Transfer — Noi Bai Airport', $vi ? 'Chọn chiều đón / tiễn và nhập thông tin chuyến bay' : 'Select a transfer direction and enter your flight details', $vi ? 'Chọn' : 'Select', ['transfer_direction','flight_number','flight_date','flight_time']],
        'hotel' => ['JW Marriott Hotel Hanoi', $vi ? 'Đặt phòng cho chính bạn' : 'Book a room for your own stay', $vi ? 'Chọn phòng' : 'Choose room', ['room','arrival','departure','room_notes']],
    ];
@endphp
@if($vi)<h2>Dịch vụ tùy chọn</h2>@endif
<p>{{ $vi ? 'Chỉ chọn những dịch vụ bạn cần.' : 'Select only the services you need.' }}</p>
<input type="hidden" name="service_cards" value="1">
@foreach($options as $key=>[$title,$description,$action,$keys])
    @continue($key === 'hotel' && !\App\Support\RegistrationPricing::hotelOpen($pricing))
    @continue($key === 'dinner_enabled' && $ticketLimit === 0)
    @php($on = $key === 'dinner_enabled' && !old('service_cards') ? !empty($services['guest_dinners']) : !empty($services[$key]))
    <section class="addon">
        <div class="addon-head">
            <div><h3>{{ $title }}</h3><p>{{ $description }}</p></div>
            <label class="addon-action">
                <input class="delegate-switch" type="checkbox" role="switch" name="{{ $key }}" value="1" @checked($on) aria-label="{{ $action }} · {{ $title }}" aria-controls="addon-fields-{{ $key }}">
            </label>
        </div>
        <div class="addon-fields" id="addon-fields-{{ $key }}">
        @if($key === 'transfer')
            <p>{{ $vi ? 'Đón' : 'Arrival' }} · {{ $price($pricing['pickup']) }} / {{ $vi ? 'Tiễn' : 'Departure' }} · {{ $price($pricing['dropoff']) }}</p>
        @elseif($key === 'hotel')
            <p>{{ $vi ? 'Mỗi đại biểu đặt một phòng đứng tên mình. Không ở ghép và không đặt hộ.' : 'Each delegate may reserve one room in their own name. Shared rooms and bookings on someone else’s behalf are unavailable.' }}</p>
            @if(is_numeric($pricing['Deluxe']) || is_numeric($pricing['Deluxe Lake View']))
                <p>Deluxe · {{ $price($pricing['Deluxe']) }} / {{ $vi ? 'đêm' : 'night' }}<br>
                Deluxe Lake View · {{ $price($pricing['Deluxe Lake View']) }} / {{ $vi ? 'đêm' : 'night' }}</p>
            @else
                <p>{{ $vi ? 'Chọn loại phòng mong muốn. Ban tổ chức sẽ xác nhận quyền lợi và chi phí áp dụng.' : 'Choose your preferred room type. The Organising Committee will confirm room benefits and any applicable charges.' }}</p>
            @endif
            @if(!empty($pricing['hotel_terms']))<p>{{ $pricing['hotel_terms'] }}</p>@endif
            <p>{{ $vi ? 'Đại biểu tự thanh toán chi phí phát sinh tại khách sạn.' : 'Incidental hotel expenses are payable by the delegate.' }}</p>
        @endif
        @foreach($keys as $fieldKey)
            @if($fieldKey === 'companions')
                <div data-gala-guests>
                @for($guest=0; $guest<$ticketLimit; $guest++)
                    <fieldset data-guest-index="{{ $guest }}"><legend>{{ $vi ? 'Vé' : 'Ticket' }} {{ $guest+1 }}</legend>
                    @foreach(['name'=>($vi ? 'Tên khách' : 'Guest name'),'diet'=>($vi ? 'Chế độ ăn' : 'Dietary need')] as $keyName=>$label)
                        <label>{{ $label }}<input name="guests[{{ $guest }}][{{ $keyName }}]" value="{{ $services['guests'][$guest][$keyName] ?? '' }}" maxlength="255"></label>
                    @endforeach</fieldset>
                @endfor
                @if(!empty($services['companions']))<label>{{ $vi ? 'Thông tin khách đã lưu' : 'Previously saved guest details' }}<textarea name="companions">{{ $services['companions'] }}</textarea></label>@endif
                </div>
                @continue
            @endif
            @php($field = $section[2][$fieldKey])
            @if($fieldKey === 'transfer_type' && !$field[3])
                <p>{{ $vi ? 'Loại dịch vụ đưa đón đang chờ Ban tổ chức xác nhận.' : 'Transfer types are awaiting confirmation.' }}</p>
                @continue
            @endif
            <label>{{ $field[$vi ? 1 : 0] }}
            @if($field[2] === 'select')
                <select name="{{ $fieldKey }}"><option value="">—</option>
                    @foreach($field[3] as $option)<option value="{{ $option }}" @selected(($services[$fieldKey] ?? '') === $option)>{{ $vi ? (['Arrival'=>'Đón khi đến','Departure'=>'Tiễn khi đi','Arrival and departure'=>'Cả đón và tiễn'][$option] ?? $option) : $option }}</option>@endforeach
                </select>
            @elseif($field[2] === 'textarea')
                <textarea name="{{ $fieldKey }}" maxlength="2000">{{ $services[$fieldKey] ?? '' }}</textarea>
            @else
                <input type="{{ $field[2] }}" name="{{ $fieldKey }}" @if($fieldKey === 'guest_dinners') min="1" max="{{ $ticketLimit }}" @endif value="{{ $services[$fieldKey] ?? ($fieldKey === 'guest_dinners' ? 1 : '') }}">
            @endif
            </label>
        @endforeach
        </div>
    </section>
@endforeach
<p>{{ $vi ? 'Giá phòng, tình trạng phòng, thuế và điều kiện hủy sẽ được hiển thị trước khi thanh toán.' : 'Hotel rates, room inventory, taxes and cancellation terms will be displayed before checkout.' }}</p>
