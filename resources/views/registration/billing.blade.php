@php
    $vi = $lang === 'vi';
    $billing = array_replace(['buyer'=>$profile->affiliation, 'billing_email'=>$profile->email], $saved->get(8,[]), session()->getOldInput());
    $quoteSteps = $saved->all();
    $quoteSteps[8] = $billing;
@endphp
@include('registration.invoice-sheet', [
    'quote'=>\App\Support\RegistrationPricing::quote($quoteSteps,session('delegate_email')), 'invoice'=>null,
    'billing'=>$billing,
    'package'=>$saved->get(5,[])['package'] ?? null,
    'services'=>$saved->get(6,[]),
    'extraPapers'=>$saved->get(4,[])['extra_paper'] ?? 0,
])

@if($vi)<h2>Thông tin hóa đơn</h2>@endif
<p>{{ $vi ? 'Bạn có thể chỉnh sửa các thông tin này trước khi xuất hóa đơn.' : 'You can edit these details before the invoice is issued.' }}</p>
<div class="billing-fields">
@foreach(['buyer','tax_id','address','billing_email','po'] as $key)
<label>{{ $key==='buyer' ? ($vi ? 'Người nhận hóa đơn / Tổ chức' : 'Bill to / Organisation') : $section[2][$key][$vi ? 1 : 0] }}
<input name="{{ $key }}" type="{{ $key==='billing_email' ? 'email' : 'text' }}" @required(!in_array($key,['tax_id','po'])) value="{{ old($key,$saved->get(8,[])[$key] ?? ['buyer'=>$profile->affiliation, 'billing_email'=>$profile->email][$key] ?? '') }}" @if($key==='tax_id') placeholder="{{ $vi ? 'Không bắt buộc' : 'Optional' }}" @endif></label>
@endforeach
</div>
@include('registration.payment-methods', ['selectedPaymentMethod' => old('payment_method', $saved->get(8,[])['payment_method'] ?? '')])
@php($exchange = \App\Support\RegistrationPricing::exchangeRate(\App\Support\RegistrationPricing::settings()))
@if($exchange !== null)
<p>{{ \App\Support\RegistrationPricing::testCheckout() ? ($vi ? 'Tỷ giá thử nghiệm' : 'Test exchange rate') : ($vi ? 'Tỷ giá áp dụng' : 'Exchange rate') }} · {{ number_format($exchange, 2, $vi ? ',' : '.', $vi ? '.' : ',') }} VND / USD</p>
@endif
<p class="package-note">{{ $vi ? 'Đơn chuyển khoản giữ mức giá đã hiển thị trong 10 ngày. Đơn được xác nhận sau khi đối soát khoản tiền đã nhận.' : 'Bank-transfer orders hold the displayed price for 10 days. Confirmation follows reconciliation of funds.' }}</p>

