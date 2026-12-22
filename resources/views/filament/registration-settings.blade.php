<x-filament-panels::page>
<form wire:submit="save" class="staff-settings">
    @php
        $groups = [
            'Chương trình và đại biểu' => [
                'workshop_1'=>['Workshop/tutorial ngày 03/05 (mỗi dòng một mục)','textarea'],
                'workshop_2'=>['Workshop/tutorial ngày 04/05 (mỗi dòng một mục)','textarea'],
                'main_policy'=>['Quy tắc giữ chỗ bài main track','select'],
                'main_policy_retired'=>['Phương án B cho phép hạng Retired giữ chỗ bài','checkbox'],
                'main_policy_local'=>['Phương án B cho phép hạng Local / LMIC giữ chỗ bài','checkbox'],
                'conference_start'=>['Ngày bắt đầu sự kiện','date'], 'main_start'=>['Ngày bắt đầu hội nghị chính','date'],
                'conference_end'=>['Ngày kết thúc sự kiện','date'],
                'codes'=>['Mã mời và giảm giá (mỗi dòng: mã,email,mức giảm USD)','textarea'],
                'support_email'=>['Email hỗ trợ đại biểu','email'],
            ],
            'Phí đăng ký và thanh toán' => [
                'early'=>['Hạn Early (AoE)','date'], 'late'=>['Hạn Late (AoE)','date'],
                'extra'=>['Phí đăng ký bài bổ sung (USD)','number'],
                'usd_vnd'=>['Tỷ giá VND/USD đã duyệt (bỏ trống để dùng Vietcombank khi bật thanh toán)','number'],
                'swift'=>['Hướng dẫn chuyển khoản SWIFT','textarea'],
                'vietqr'=>['URL HTTPS ảnh VietQR','url'],
                'rates_approved'=>['BTC đã duyệt biểu phí để mở thanh toán','checkbox'],
            ],
            'Gala Dinner và đưa đón' => [
                'gala'=>['Giá vé Gala mua thêm (USD)','number'], 'limit'=>['Số vé tối đa mỗi đại biểu','number'],
                'gala_stock'=>['Tổng số vé Gala mua thêm','number'],
                'pickup'=>['Giá đón sân bay (USD)','number'], 'dropoff'=>['Giá tiễn sân bay (USD)','number'],
            ],
            'Phòng khách sạn' => [
                'hotel_start'=>['Ngày mở đặt phòng','date'], 'hotel_deadline'=>['Hạn đặt phòng','date'],
                'hotel_terms'=>['Ăn sáng, thuế, phí dịch vụ và điều kiện hủy phòng','textarea'],
                'Deluxe'=>['Giá Deluxe mỗi đêm (USD)','number'], 'deluxe_stock'=>['Số phòng Deluxe mỗi đêm','number'],
                'Deluxe Lake View'=>['Giá Deluxe Lake View mỗi đêm (USD)','number'], 'lake_stock'=>['Số phòng Lake View mỗi đêm','number'],
            ],
            'Chính sách và thị thực' => [
                'refund_percent'=>['Tỷ lệ phí xử lý hoàn tiền đã duyệt (%)','number'],
                'student_refund_exempt'=>['Miễn phí xử lý hoàn tiền cho Student','checkbox'],
                'conduct_url'=>['URL Bộ quy tắc ứng xử','url'],
                'privacy_url'=>['URL chính sách xử lý dữ liệu cá nhân','url'],
                'consent_version'=>['Phiên bản điều khoản và đồng ý','text'],
                'visa_exemptions'=>['Mã quốc tịch miễn thị thực BTC xác nhận (ISO hai chữ cái, cách nhau bằng dấu phẩy)','text'],
            ],
        ];
    @endphp
    @foreach($groups as $title=>$fields)
        <details wire:key="settings-{{ $loop->index }}" class="staff-section" @if($loop->first || $errors->hasAny(array_map(fn($key)=>'values.'.$key,array_keys($fields))) || ($loop->index === 1 && $errors->has('values.rates.*'))) open @endif>
            <summary>{{ $title }}</summary>
            @if($loop->first)
                @include('filament.dc-email-table')
            @endif
            <div class="staff-fields">
            @foreach($fields as $key=>[$label,$type])
                <label class="{{ $type === 'checkbox' ? 'staff-check' : '' }}">
                @if($type === 'checkbox')
                    <input type="checkbox" role="switch" class="delegate-switch" wire:model="values.{{ $key }}"> {{ $label }}
                @else
                    <span>{{ $label }}</span>
                    @if($type === 'textarea')
                        <textarea rows="3" wire:model="values.{{ $key }}"></textarea>
                    @elseif($type === 'select')
                        <select wire:model="values.main_policy"><option value="pending">Chờ BTC quyết định</option><option value="A">A · Mọi hạng</option><option value="B">B · Regular / Industry</option></select>
                    @else
                        <input type="{{ $type }}" @if($type === 'number') min="0" step="any" @endif wire:model="values.{{ $key }}">
                    @endif
                @endif
                </label>
            @endforeach
            </div>
            @if(isset($fields['rates_approved']))
                @foreach($values['rates'] as $group=>$packages)
                    <div class="staff-table-wrap"><table><caption>{{ $group }} · USD</caption><thead><tr><th>Gói</th><th>Early</th><th>Late</th><th>On-site</th></tr></thead><tbody>
                    @foreach($packages as $package=>$rates)
                        <tr><th>{{ $package }}</th>@foreach($rates as $index=>$rate)<td><input aria-label="{{ $group }} {{ $package }} {{ ['Early','Late','On-site'][$index] }}" type="number" min="0" step="0.01" wire:model="values.rates.{{ $group }}.{{ $package }}.{{ $index }}"></td>@endforeach</tr>
                    @endforeach
                    </tbody></table></div>
                @endforeach
            @endif
        </details>
    @endforeach
    @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
    <x-filament::button type="submit">Lưu cấu hình</x-filament::button>
</form>
</x-filament-panels::page>
