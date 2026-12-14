@extends('layouts.delegate')
@section('content')
@php($vi = app()->getLocale() === 'vi')
<article class="wrap card invoice-preview">
<h1>{{ $vi ? 'Hóa đơn' : 'Invoice' }} · {{ $invoice->invoice_ref }}</h1>
<p>AAMAS 2027 · {{ $invoice->created_at ? substr($invoice->created_at, 0, 10) : '—' }}</p>
<h2>{{ $vi ? 'Người nhận hóa đơn' : 'Bill to' }}</h2>
<p>{{ $billing['buyer'] ?? $invoice->email }}<br>{{ $billing['address'] ?? '' }}<br>{{ $billing['billing_email'] ?? $invoice->email }}</p>
@if(!empty($billing['tax_id']))<p>{{ __('Tax or VAT ID') }} · {{ $billing['tax_id'] }}</p>@endif
@include('registration.invoice-items', ['package'=>$snapshot['package'] ?? null, 'services'=>$snapshot['services'] ?? [], 'extraPapers'=>$snapshot['extra_paper'] ?? 0])
<p><strong>{{ __('Total') }} · {{ number_format($invoice->amount_vnd) }} VND</strong></p>
<p>{{ $invoice->paid_at ? ($vi ? 'Đã thanh toán' : 'Paid') : ($vi ? 'Chưa thanh toán' : 'Awaiting payment') }}</p>
<button type="button" onclick="window.print()">{{ $vi ? 'In hóa đơn / Lưu PDF' : 'Print invoice / Save PDF' }}</button>
</article>
@endsection
