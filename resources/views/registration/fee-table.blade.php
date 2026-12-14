@php($vi = app()->getLocale() === 'vi')
<p>{{ $vi ? 'Phí tham khảo AAMAS 2025 (USD). Mức phí và thời hạn đăng ký năm 2027 chờ ban tổ chức xác nhận.' : 'AAMAS 2025 reference fees (USD). The organisers will confirm the 2027 rates and deadlines.' }}</p>
@foreach(config('registration_fees') as $group => $packages)
<div class="reference-fees" data-fee-group="{{ $group }}">
<table><caption>{{ __($group) }} · USD</caption>
<thead><tr><th scope="col">{{ __('Package') }}</th><th scope="col">{{ $vi ? 'Sớm' : 'Early' }}</th><th scope="col">{{ $vi ? 'Muộn' : 'Late' }}</th><th scope="col">{{ $vi ? 'Tại chỗ' : 'On-site' }}</th></tr></thead>
<tbody>@foreach($packages as $key=>$rates)
<tr><th scope="row">{{ __(config("delegate_choices.package.$key.0", $key)) }}</th>
@foreach($rates as $rate)<td>${{ number_format($rate) }}</td>@endforeach</tr>
@endforeach</tbody></table></div>
@endforeach
<p data-fee-pending>{{ $vi ? 'Phí các hạng khác đang chờ xác nhận.' : 'Fees for other categories await confirmation.' }}</p>
