@php($transferSettings = \App\Support\RegistrationPricing::settings())
<fieldset class="payment-options"><legend>{{ $vi ? 'Chọn phương thức thanh toán' : 'Select payment method' }}</legend>
@foreach(config('delegate_choices.payment_method') as $value => [$title, $description])
    <div class="payment-option">
        <label class="choice"><input type="radio" @required($paymentMethodRequired ?? true) name="payment_method" value="{{ $value }}" @checked($selectedPaymentMethod === $value)>
            <span>{{ __($title) }}<small>{{ __($description) }}</small></span></label>
        @if($value === 'International card')
            <div class="payment-details onepay-details" role="note">
                <strong>{{ $vi ? 'Thanh toán trực tuyến OnePay · phí nền tảng 6%' : 'OnePay Online Checkout · 6% platform fee' }}</strong>
                <p>{{ $vi ? 'Phí nền tảng OnePay 6% được cộng vào số tiền thanh toán. Bạn sẽ được chuyển sang cổng OnePay để thanh toán bằng thẻ tín dụng, thẻ ghi nợ, thẻ ATM nội địa hoặc mã QR. Giao dịch xử lý bằng VND; đăng ký được xác nhận sau khi thanh toán thành công.' : 'A 6% OnePay platform fee is added to the payment total. You will be redirected to OnePay to pay by credit card, debit card, domestic ATM card or QR code. The transaction is processed in VND; registration is confirmed after successful payment.' }}</p>
                @if(\App\Support\RegistrationPricing::testCheckout())
                    <p>{{ $vi ? 'Giao dịch thử dùng mức tiền cố định và không cộng phí nền tảng.' : 'The fixed test checkout amount does not include the platform fee.' }}</p>
                @endif
            </div>
        @elseif($value === 'International bank transfer')
            <div class="payment-details" role="note">
                <strong>{{ $vi ? 'Thông tin chuyển khoản quốc tế' : 'International transfer details' }}</strong>
                @if(!empty($transferSettings['swift']))
                    <p>{!! nl2br(e($transferSettings['swift'])) !!}</p>
                @else
                    <p>{{ $vi ? 'Thông tin ngân hàng sẽ được cập nhật sau. Chưa chuyển tiền vào lúc này.' : 'Bank details will be updated later. Please do not transfer funds yet.' }}</p>
                @endif
            </div>
        @elseif($value === 'Domestic bank transfer')
            <div class="payment-details" role="note">
                <strong>{{ $vi ? 'Thông tin chuyển khoản trong nước' : 'Domestic transfer details' }}</strong>
                @if(!empty($transferSettings['vietqr']))
                    <img src="{{ $transferSettings['vietqr'] }}" width="200" alt="VietQR">
                @else
                    <p>{{ $vi ? 'Thông tin ngân hàng và VietQR sẽ được cập nhật sau. Chưa chuyển tiền vào lúc này.' : 'Bank details and VietQR will be updated later. Please do not transfer funds yet.' }}</p>
                @endif
            </div>
        @endif
    </div>
@endforeach
</fieldset>
