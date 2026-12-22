<p>{{ $vi ? 'Hóa đơn tạm tính AAMAS 2027 đã sẵn sàng.' : 'Your AAMAS 2027 proforma invoice is ready.' }}</p>
<p>{{ $charge->invoice_ref }} · {{ number_format($charge->amount_vnd) }} VND</p>
<p>{{ $vi ? 'Giữ giá đến' : 'Price held until' }} {{ $deadline }} ({{ $vi ? 'giờ Hà Nội' : 'Hanoi time' }}).</p>
@if($testMode)
    <p>{{ $vi ? 'Đơn thử nghiệm. Không chuyển tiền. Liên hệ BTC để xác nhận chuyển khoản mô phỏng.' : 'Test order. Do not transfer money. Ask an organiser to simulate settlement.' }}</p>
@elseif($domestic && $vietqr)
    <p>{{ $vi ? 'Quét mã VietQR để chuyển khoản.' : 'Scan VietQR to transfer the payment.' }}</p>
    <img src="{{ $vietqr }}" width="200" alt="VietQR">
@elseif($swift)
    <p>SWIFT · {{ $swift }}</p>
@endif
<p><a href="{{ $invoiceUrl }}">{{ $vi ? 'Xem và in hóa đơn tạm tính' : 'View and print the proforma invoice' }}</a></p>
<p>{{ $vi ? 'Nếu được yêu cầu đăng nhập, mở' : 'If you need to sign in, open' }}
    <a href="{{ $accountUrl }}">{{ $vi ? 'Đăng ký của tôi' : 'My Registration' }}</a>.</p>
