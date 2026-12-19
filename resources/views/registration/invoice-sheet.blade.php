@push('styles')
<link rel="stylesheet" href="{{ asset('landing/invoice.css') }}?v={{ filemtime(public_path('landing/invoice.css')) }}">
@endpush
<article class="invoice-sheet" aria-labelledby="invoice-title">
    <div class="invoice-heading">
        <h2 id="invoice-title">{{ $vi ? 'Hóa đơn' : 'Invoice' }}</h2>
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
            @else
                <dt>{{ $vi ? 'Trạng thái' : 'Status' }}</dt><dd>{{ $vi ? 'Bản dự kiến' : 'Draft' }}</dd>
            @endif
        </dl>
    </div>
    @if(!empty($billing['po']))<p>PO · {{ $billing['po'] }}</p>@endif
    @if($invoice && !$invoice->paid_at)
        @if(($billing['payment_method'] ?? '') === 'International bank transfer' && !empty($snapshot['swift']))
            <p>SWIFT · {{ $snapshot['swift'] }}</p>
        @elseif(($billing['payment_method'] ?? '') === 'Domestic bank transfer' && !empty($snapshot['vietqr']))
            <img src="{{ $snapshot['vietqr'] }}" alt="VietQR" width="200">
        @endif
    @endif
    @include('registration.invoice-items')
    <div class="invoice-total"><strong>{{ __('Total') }}</strong><strong>{{ $invoice ? number_format($invoice->amount_vnd).' VND' : (isset($quote['total']) ? number_format($quote['total'],2).' USD' : __('To be calculated')) }}</strong></div>
</article>
