@php
    $items = [[$package ?: __('Delegate registration'), 1]];
    if (!empty($services['guest_dinners'])) $items[] = [$vi ? 'Vé tiệc bổ sung' : 'Extra dinner tickets', $services['guest_dinners']];
    if (!empty($services['hotel'])) $items[] = [implode(' · ', array_filter([__('Hotel'), $services['room'] ?? '', $services['arrival'] ?? '', $services['departure'] ?? ''])), 1];
    if (!empty($services['transfer'])) $items[] = [__('Airport transfer').' · '.($services['transfer_direction'] ?? ''), 1];
    if ($extraPapers > 0) $items[] = [__('Extra Paper Registration'), $extraPapers];
@endphp
<table><thead><tr><th>{{ $vi ? 'Nội dung' : 'Description' }}</th><th>{{ $vi ? 'Số lượng' : 'Quantity' }}</th></tr></thead>
<tbody>@foreach($items as [$description,$quantity])<tr><td>{{ $description }}</td><td>{{ $quantity }}</td></tr>@endforeach</tbody></table>
