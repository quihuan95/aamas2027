@php($vi = app()->getLocale() === 'vi')
@if(!empty($settings['rates_approved']))
<p>{{ $vi ? 'Biểu phí AAMAS 2027 đã được BTC duyệt (USD).' : 'Approved AAMAS 2027 registration fees (USD).' }}</p>
@else
<p>{{ $vi ? 'Phí tham khảo AAMAS 2025 (USD). Mức phí và thời hạn đăng ký năm 2027 chờ ban tổ chức xác nhận.' : 'AAMAS 2025 reference fees (USD). The organisers will confirm the 2027 rates and deadlines.' }}</p>
@endif
@foreach($settings['rates'] as $group => $packages)
<div class="reference-fees" data-fee-group="{{ $group }}">
<table><caption>{{ $group === 'Regular' ? 'Regular (Academic) / Industry' : ($group === 'Student' ? 'Student / Retired' : $group) }} · USD</caption>
<thead><tr><th scope="col">{{ __('Package') }}</th><th scope="col">{{ $vi ? 'Sớm' : 'Early' }}</th><th scope="col">{{ $vi ? 'Muộn' : 'Late' }}</th><th scope="col">{{ $vi ? 'Tại chỗ' : 'On-site' }}</th></tr></thead>
<tbody>@foreach($packages as $key=>$rates)
<tr><th scope="row">{{ __(config("delegate_choices.package.$key.0", $key)) }}</th>
@foreach($rates as $rate)<td>{{ is_numeric($rate) ? '$'.number_format($rate, fmod((float)$rate,1) ? 2 : 0) : ($vi ? 'Chờ BTC' : 'Pending') }}</td>@endforeach</tr>
@endforeach</tbody></table></div>
@endforeach
<p data-fee-pending>{{ $vi ? 'Phí các hạng khác đang chờ xác nhận.' : 'Fees for other categories await confirmation.' }}</p>
