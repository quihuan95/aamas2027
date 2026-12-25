@extends('layouts.delegate')
@php($vi = app()->getLocale() === 'vi')
@section('content')
<section class="wrap"><article class="card">
<h1>{{ $vi ? 'Đăng ký theo nhóm' : 'Group registration' }}</h1>
@if($testQuote = \App\Support\RegistrationPricing::testCheckout())
    <p role="status">{{ $vi ? 'Thanh toán thử cho cả nhóm' : 'Test payment for the entire group' }} · {{ number_format($testQuote['total'], 2) }} USD.</p>
@endif
<p>{{ $vi ? 'Một người thanh toán và nhận hóa đơn chung. Mỗi đại biểu tự khai bài báo, chế độ ăn và visa.' : 'One payer receives a consolidated invoice. Each delegate completes their own papers, dietary needs and visa details.' }}</p>
@if(!$payer)
<a class="action" href="{{ route('delegate.show',['lang'=>app()->getLocale(),'next'=>'group']) }}">{{ $vi ? 'Đăng nhập bằng email của người trả tiền' : 'Sign in with the payer’s email' }}</a>
@elseif($group?->charge_id)
<p>{{ $groupPaid ? ($vi ? 'Hóa đơn chung đã thanh toán' : 'Group invoice paid') : ($vi ? 'Hóa đơn chung đang chờ thanh toán' : 'Group invoice awaiting payment') }}</p>
@foreach($members as $member)<p>{{ $member['name'] }} · {{ $member['email'] }} · {{ in_array($member['email'],$completed) ? ($vi ? 'Đã khai thông tin hậu cần' : 'Logistics details submitted') : ($vi ? 'Chờ đại biểu bổ sung thông tin' : 'Awaiting delegate details') }}</p>@endforeach
<a href="{{ route('delegate.invoice',[$group->charge_id,'lang'=>app()->getLocale()]) }}">{{ __('Invoice') }}</a>
@else
@if($errors->any())
<div class="form-errors" role="alert"><strong>{{ $vi ? 'Vui lòng kiểm tra thông tin nhóm:' : 'Please check the group registration:' }}</strong>
<ul>@foreach($errors->messages() as $field=>$messages)
    @php($label = str_starts_with($field,'members.') ? ($vi ? 'Đại biểu '.((int) explode('.',$field)[1] + 1) : 'Delegate '.((int) explode('.',$field)[1] + 1)).' · '.(explode('.',$field)[2] ?? '') : match($field) { 'members' => $vi ? 'Danh sách đại biểu' : 'Delegates', 'payment_method' => $vi ? 'Phương thức thanh toán' : 'Payment method', 'billing_email' => $vi ? 'Email nhận hóa đơn' : 'Invoice email', default => str_replace('_',' ',ucfirst($field)) })
    @foreach($messages as $message)<li><strong>{{ $label }}:</strong> {{ $message }}</li>@endforeach
@endforeach</ul></div>
@endif
<form method="post" action="{{ route('group.save',['lang'=>app()->getLocale()]) }}">@csrf
<div data-group-members>
@foreach(old('members',$members ?: [[]]) as $index=>$member)
<fieldset><legend>{{ $vi ? 'Đại biểu' : 'Delegate' }}</legend>
@foreach(['email'=>'Email','name'=>($vi ? 'Họ tên' : 'Full name')] as $field=>$label)
<label>{{ $label }} <input required name="members[{{ $index }}][{{ $field }}]" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ $member[$field] ?? '' }}"></label>
@endforeach
@foreach(['category'=>array_diff(config('delegate_steps.3.2.category.3'),['Student/Retired']), 'package'=>array_keys(config('registration_fees.Regular'))] as $field=>$options)
<label>{{ __($field === 'category' ? 'Delegate category' : 'Package') }}
<select name="members[{{ $index }}][{{ $field }}]">@foreach($options as $option)<option value="{{ $option }}" @selected(($member[$field] ?? '') === $option)>{{ __($option) }}</option>@endforeach</select></label>
@endforeach
<button type="button" data-remove-member>{{ $vi ? 'Xóa đại biểu' : 'Remove delegate' }}</button></fieldset>
@endforeach</div>
<button type="button" data-add-member>{{ $vi ? 'Thêm đại biểu' : 'Add delegate' }}</button>
<h2>{{ $vi ? 'Thông tin hóa đơn chung' : 'Group invoice details' }}</h2>
@foreach(['buyer'=>__('Buyer or institution'),'address'=>__('Billing address'),'billing_email'=>__('Invoice email'),'tax_id'=>__('Tax or VAT ID'),'po'=>__('Purchase order no.')] as $field=>$label)
<label>{{ $label }} <input name="{{ $field }}" value="{{ old($field,$field === 'billing_email' ? $payer : '') }}"></label>
@endforeach
<fieldset class="payment-options"><legend>{{ $vi ? 'Phương thức thanh toán' : 'Payment method' }}</legend>
@foreach(config('delegate_choices.payment_method') as $value => [$title, $description])
    <label class="choice"><input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method') === $value)>
        <span>{{ __($title) }}<small>{{ __($description) }}</small></span></label>
@endforeach
</fieldset>
<div class="group-actions">
    <button name="action" value="draft">{{ __('Save draft') }}</button>
    @if(config('aamas.payments_enabled'))
        <button name="action" value="checkout">{{ $vi ? 'Thanh toán cho nhóm' : 'Pay for group' }}</button>
    @else
        <p>{{ $vi ? 'Có thể lưu nháp. Thanh toán chưa mở.' : 'You can save your draft. Payment is not open yet.' }}</p>
    @endif
</div>
</form>
@endif
</article></section>
@endsection
