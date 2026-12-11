@php
    $vi = $lang === 'vi';
    $services = old('service_cards') ? session()->getOldInput() : $saved->get(6, []);
    $options = [
        'dinner_enabled' => [$vi ? 'Tiệc hội nghị — Vé bổ sung' : 'Conference Dinner — Additional Ticket', $vi ? 'Dành cho người đi cùng hoặc đại biểu đủ điều kiện' : 'For an accompanying guest or eligible delegate', $vi ? 'Thêm vé' : 'Add ticket', ['guest_dinners','companions']],
        'transfer' => [$vi ? 'Đưa đón sân bay Nội Bài' : 'Airport Transfer — Noi Bai Airport', $vi ? 'Chọn chiều đón / tiễn và loại dịch vụ' : 'Select arrival / departure and transfer type', $vi ? 'Chọn' : 'Select', ['transfer_direction','transfer_type']],
        'hotel' => ['JW Marriott Hotel Hanoi', $vi ? 'Đặt phòng cho chính bạn' : 'Book a room for your own stay', $vi ? 'Chọn phòng' : 'Choose room', ['room','arrival','departure','room_notes']],
    ];
@endphp
@if($vi)<h2>Dịch vụ tùy chọn</h2>@endif
<p>{{ $vi ? 'Chỉ chọn những dịch vụ bạn cần.' : 'Select only the services you need.' }}</p>
<input type="hidden" name="service_cards" value="1">
@foreach($options as $key=>[$title,$description,$action,$keys])
    @php($on = $key === 'dinner_enabled' && !old('service_cards') ? !empty($services['guest_dinners']) : !empty($services[$key]))
    <section class="addon">
        <div class="addon-head">
            <div><h3>{{ $title }}</h3><p>{{ $description }}</p></div>
            <label class="addon-action">
                <input type="checkbox" name="{{ $key }}" value="1" @checked($on) aria-label="{{ $action }} · {{ $title }}">
                <span>{{ $action }}</span><span>{{ $vi ? 'Bỏ chọn' : 'Remove' }}</span>
            </label>
        </div>
        <div class="addon-fields">
        @foreach($keys as $fieldKey)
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
                <input type="{{ $field[2] }}" name="{{ $fieldKey }}" @if($fieldKey === 'guest_dinners') min="1" max="5" @endif value="{{ $services[$fieldKey] ?? ($fieldKey === 'guest_dinners' ? 1 : '') }}">
            @endif
            </label>
        @endforeach
        </div>
    </section>
@endforeach
<p>{{ $vi ? 'Giá phòng, tình trạng phòng, thuế và điều kiện hủy sẽ được hiển thị trước khi thanh toán.' : 'Hotel rates, room inventory, taxes and cancellation terms will be displayed before checkout.' }}</p>
