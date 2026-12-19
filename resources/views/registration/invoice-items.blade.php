@if(isset($quote))
@php
    $headings = $vi ? ['Khoản mục','Số lượng','Đơn giá (USD)','Thành tiền (USD)'] : ['Order item','Quantity','Unit (USD)','Amount (USD)'];
@endphp
<table class="invoice-lines"><thead><tr>@foreach($headings as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead><tbody>
@foreach($quote['rows'] as [$label,$quantity,$unit,$amount])
    <tr><td>{{ $label }}</td><td data-label="{{ $headings[1] }}">{{ $quantity }}</td><td data-label="{{ $headings[2] }}">{{ is_numeric($unit) ? number_format($unit,2) : ($vi ? 'Chờ xác nhận' : 'Pending') }}</td><td data-label="{{ $headings[3] }}">{{ is_numeric($amount) ? number_format($amount,2) : ($vi ? 'Chờ xác nhận' : 'Pending') }}</td></tr>
@endforeach
</tbody></table>
@else
@php
    $items = [[$package ?: __('Delegate registration'), 1]];
    if (!empty($services['guest_dinners'])) $items[] = [$vi ? 'Vé tiệc bổ sung' : 'Extra dinner tickets', $services['guest_dinners']];
    if (!empty($services['hotel'])) $items[] = [implode(' · ', array_filter([__('Hotel'), $services['room'] ?? '', $services['arrival'] ?? '', $services['departure'] ?? ''])), 1];
    if (!empty($services['transfer'])) $items[] = [__('Airport transfer').' · '.($services['transfer_direction'] ?? ''), 1];
    if ($extraPapers > 0) $items[] = [__('Extra Paper Registration'), $extraPapers];
@endphp
<table><thead><tr><th>{{ $vi ? 'Nội dung' : 'Description' }}</th><th>{{ $vi ? 'Số lượng' : 'Quantity' }}</th></tr></thead>
<tbody>@foreach($items as [$description,$quantity])<tr><td>{{ $description }}</td><td>{{ $quantity }}</td></tr>@endforeach</tbody></table>
@endif
