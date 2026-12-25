@php($transferSettings = \App\Support\RegistrationPricing::settings())
<fieldset class="payment-options"><legend>{{ $vi ? 'Chọn phương thức thanh toán' : 'Select payment method' }}</legend>
@foreach(config('delegate_choices.payment_method') as $value => [$title, $description])
    <div class="payment-option">
        <label class="choice"><input type="radio" @required($paymentMethodRequired ?? true) name="payment_method" value="{{ $value }}" @checked($selectedPaymentMethod === $value)>
            <span>{{ __($title) }}<small>{{ __($description) }}</small></span></label>
        @if($value === 'International bank transfer')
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
