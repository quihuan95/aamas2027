@php
    $vi = $lang === 'vi';
@endphp
@if($vi)<h2>Thông tin hóa đơn</h2>@endif
<p>{{ $vi ? 'Bạn có thể chỉnh sửa các thông tin này trước khi xuất hóa đơn.' : 'You can edit these details before the invoice is issued.' }}</p>
<div class="billing-fields">
@foreach(['buyer','tax_id','address','billing_email'] as $key)
<label>{{ $key==='buyer' ? ($vi ? 'Người nhận hóa đơn / Tổ chức' : 'Bill to / Organisation') : $section[2][$key][$vi ? 1 : 0] }}
<input name="{{ $key }}" type="{{ $key==='billing_email' ? 'email' : 'text' }}" @required($key!=='tax_id') value="{{ old($key,$saved->get(8,[])[$key] ?? ['buyer'=>$profile->affiliation, 'billing_email'=>$profile->email][$key] ?? '') }}" @if($key==='tax_id') placeholder="{{ $vi ? 'Không bắt buộc' : 'Optional' }}" @endif></label>
@endforeach
</div>
<fieldset class="payment-options"><legend>{{ $vi ? 'Chọn phương thức thanh toán' : 'Select payment method' }}</legend>
@foreach(config('delegate_choices.payment_method') as $value=>[$title,$description])
<label class="choice"><input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method',$saved->get(8,[])['payment_method'] ?? '')===$value)><span>{{ __($title) }}<small>{{ $description }}</small></span></label>
@endforeach</fieldset>
<p class="package-note">{{ $vi ? 'Đơn chuyển khoản giữ mức giá đã hiển thị trong 10 ngày. Đơn được xác nhận sau khi đối soát khoản tiền đã nhận.' : 'Bank-transfer orders hold the displayed price for 10 days. Confirmation follows reconciliation of funds.' }}</p>

<section class="invoice-preview"><h3>{{ $vi ? 'Hóa đơn dự kiến' : 'Invoice preview' }} · AAMAS 2027</h3>
<dl>@foreach(['buyer'=>__('Buyer or institution'),'tax_id'=>__('Tax or VAT ID'),'address'=>__('Billing address'),'billing_email'=>__('Invoice email')] as $key=>$label)
<div><dt>{{ $label }}</dt><dd data-invoice-field="{{ $key }}">{{ old($key,$saved->get(8,[])[$key] ?? ['buyer'=>$profile->affiliation,'billing_email'=>$profile->email][$key] ?? '—') }}</dd></div>
@endforeach</dl>
@include('registration.invoice-items', ['package'=>$saved->get(5,[])['package'] ?? null, 'services'=>$saved->get(6,[]), 'extraPapers'=>$saved->get(4,[])['extra_paper'] ?? 0])
<p>{{ __('Total') }} · {{ __('To be calculated') }}</p></section>
@foreach(['policies','updates'] as $key)
<label class="consent-row"><input type="checkbox" name="{{ $key }}" value="1" @required($key==='policies') @checked(old($key,$saved->get(8,[])[$key] ?? $saved->get(7,[])[$key] ?? false))>{{ $section[2][$key][$vi ? 1 : 0] }}</label>
@endforeach
