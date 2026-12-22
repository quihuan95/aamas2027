@extends('layouts.delegate')
@section('title', __('Invoice').' · '.$invoice->invoice_ref)
@section('content')
@php($vi = app()->getLocale() === 'vi')
<div class="invoice-page">
    @include('registration.invoice-sheet', [
        'quote'=>$snapshot['quote'] ?? null,
        'package'=>$snapshot['package'] ?? null,
        'services'=>$snapshot['services'] ?? [],
        'extraPapers'=>$snapshot['extra_paper'] ?? 0,
    ])
    @if($canPayCard)
        <form method="post" action="{{ route('onepay.start', [$invoice->id, 'lang' => app()->getLocale()]) }}">
            @csrf
            <button>{{ $vi ? 'Thanh toán bằng OnePay' : 'Pay with OnePay' }}</button>
        </form>
    @endif
    <div class="invoice-actions"><button type="button" onclick="window.print()">{{ $vi ? 'In hóa đơn / Lưu PDF' : 'Print invoice / Save PDF' }}</button></div>
</div>
@endsection
