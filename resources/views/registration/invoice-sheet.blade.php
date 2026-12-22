@push('styles')
<link rel="stylesheet" href="{{ asset('landing/invoice.css') }}?v={{ filemtime(public_path('landing/invoice.css')) }}">
@endpush
<article class="invoice-sheet" aria-labelledby="invoice-title">
    @php
        $expired = $expired ?? ($invoice?->transfer_hold_until && now()->greaterThanOrEqualTo($invoice->transfer_hold_until));
    @endphp
    @if($invoice && !$invoice->paid_at)
        @php
            $status = $paymentStatus ?? \Illuminate\Support\Facades\DB::table('onepay_attempts')->where('charge_id',$invoice->id)->orderByDesc('reference')->value('status');
            $message = match ($status) {
                'failed' => $vi ? 'Thanh toán không thành công. Bạn có thể thử lại từ hóa đơn này.' : 'Payment failed. You can retry this invoice.',
                'cancelled' => $vi ? 'Giao dịch đã hủy. Bạn có thể thanh toán lại khi sẵn sàng.' : 'Payment cancelled. You can try again when you are ready.',
                'processing' => $vi ? 'OnePay đang xử lý giao dịch. Vui lòng chờ xác nhận trước khi thanh toán lại.' : 'OnePay is processing your payment. Please wait for confirmation before paying again.',
                'pending' => $vi ? 'Chưa nhận được kết quả thanh toán từ OnePay.' : 'No payment result has been received from OnePay yet.',
                default => null,
            };
        @endphp
        @if($message)<p role="status"><strong>{{ $message }}</strong></p>@endif
        @if($message && session('onepay_result_invoice') === $invoice->id)
            @include('registration.payment-dialog', ['message'=>$message,'bill'=>$invoice])
        @endif
    @endif
    <div class="invoice-heading">
        <h2 id="invoice-title">{{ $vi ? 'Hóa đơn' : 'Invoice' }}</h2>
        @if(!empty($snapshot['test_mode']) || (!$invoice && \App\Support\RegistrationPricing::testCheckout()))
            <p role="status">{{ $vi ? 'Hóa đơn kiểm thử. Không thu tiền thật.' : 'Test invoice. No real money is collected.' }}</p>
        @endif
    </div>
    <div class="invoice-parties">
        <div>
            <h3>{{ $vi ? 'Người nhận' : 'Issued to' }}</h3>
            @foreach(['buyer','address','billing_email'] as $key)
                <div @if(!$invoice) data-invoice-field="{{ $key }}" @endif>{{ $billing[$key] ?? ($key === 'billing_email' ? ($invoice?->email ?? '—') : '') }}</div>
            @endforeach
            @if(!$invoice || !empty($billing['tax_id']))
                <div>{{ __('Tax or VAT ID') }} · <span @if(!$invoice) data-invoice-field="tax_id" @endif>{{ $billing['tax_id'] ?? '—' }}</span></div>
            @endif
            <h3 class="invoice-issuer">{{ $vi ? 'Đơn vị phát hành' : 'Issued by' }}</h3>
            <div>AAMAS 2027</div>
        </div>
        <dl class="invoice-meta">
            @if($invoice)
                <dt>{{ $vi ? 'Số hóa đơn' : 'Invoice no.' }}</dt><dd>{{ $invoice->invoice_ref }}</dd>
                @if($invoice->created_at)<dt>{{ $vi ? 'Ngày lập' : 'Date' }}</dt><dd>{{ substr($invoice->created_at, 0, 10) }}</dd>@endif
                <dt>{{ $vi ? 'Thanh toán' : 'Payment' }}</dt><dd>{{ $invoice->paid_at ? ($vi ? 'Đã thanh toán' : 'Paid') : ($vi ? 'Chưa thanh toán' : 'Awaiting payment') }}</dd>
                @if(!$invoice->paid_at && $invoice->transfer_hold_until)
                    <dt>{{ $vi ? 'Giữ giá đến (giờ Hà Nội)' : 'Price held until (Hanoi time)' }}</dt>
                    <dd>{{ \Carbon\CarbonImmutable::parse($invoice->transfer_hold_until)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</dd>
                @endif
            @else
                <dt>{{ $vi ? 'Trạng thái' : 'Status' }}</dt><dd>{{ $vi ? 'Bản dự kiến' : 'Draft' }}</dd>
            @endif
        </dl>
    </div>
    @if(!empty($billing['po']))<p>PO · {{ $billing['po'] }}</p>@endif
    @if($invoice && !$invoice->paid_at)
        @if($expired)
            <p role="status">{{ $vi ? 'Đã hết hạn giữ giá. Liên hệ Ban tổ chức trước khi chuyển khoản.' : 'The price hold has expired. Contact the Organising Committee before transferring funds.' }}</p>
        @elseif(!empty($snapshot['test_mode']) && in_array($billing['payment_method'] ?? '', ['International bank transfer', 'Domestic bank transfer'], true))
            <p role="status">{{ $vi ? 'Chuyển khoản mô phỏng. Không chuyển tiền. BTC có thể xác nhận trong trang Thanh toán & Hóa đơn.' : 'Simulated bank transfer. Do not send money. An organiser can confirm it in Payments & Invoices.' }}</p>
        @elseif(($billing['payment_method'] ?? '') === 'International bank transfer' && !empty($snapshot['swift']))
            <p>SWIFT · {{ $snapshot['swift'] }}</p>
        @elseif(($billing['payment_method'] ?? '') === 'Domestic bank transfer' && !empty($snapshot['vietqr']))
            <img src="{{ $snapshot['vietqr'] }}" alt="VietQR" width="200">
        @endif
    @endif
    @include('registration.invoice-items')
    <div class="invoice-total"><strong>{{ __('Total') }}</strong><strong>{{ $invoice ? number_format($invoice->amount_vnd).' VND' : (isset($quote['total']) ? number_format($quote['total'],2).' USD' : __('To be calculated')) }}</strong></div>
</article>
