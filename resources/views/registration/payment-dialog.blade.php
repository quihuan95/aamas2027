<dialog id="payment-result-dialog" aria-labelledby="payment-result-title" aria-describedby="payment-result-message">
    <h2 id="payment-result-title">{{ $vi ? 'Kết quả thanh toán' : 'Payment result' }}</h2>
    <p id="payment-result-message">{{ $message }}</p>
    <p>{{ $bill->invoice_ref }} · {{ number_format($bill->amount_vnd, 0, '.', $vi ? '.' : ',') }} VND</p>
    <button type="button" autofocus>{{ $vi ? 'Đóng' : 'Close' }}</button>
</dialog>
