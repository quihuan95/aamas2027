<x-filament-panels::page>
<div class="staff-workspace">
<section>
    <h2>Yêu cầu thư mời chờ phát hành</h2>
    @forelse($requests as $request)
        <p>{{ $request['email'] }}
            @if($request['author']) · Tác giả được ưu tiên @endif
            · {{ $request['paid'] ? 'Đã thanh toán' : ($request['approved'] ? 'BTC đã duyệt cấp thư trước thanh toán' : 'Chờ BTC duyệt cấp thư trước thanh toán') }}
            <button type="button" wire:click="selectRequest(@js($request['email']))">Xem yêu cầu</button>
        </p>
    @empty<p>Chưa có yêu cầu.</p>@endforelse
</section>
<form wire:submit="publish">
<p>Tải lên thư PDF có chữ ký của Local Chair và Hiệu trưởng EAUT cho đại biểu đã được duyệt.</p>
<label>Email đại biểu <input type="email" wire:model="email" required></label>
@if(!empty($selectedRequest['visa']) && !empty($selectedRequest['before_payment']))
    @if($approved)
        <p>BTC đã duyệt cấp thư trước thanh toán.</p>
    @elseif(auth()->user()->staff_role === 'admin')
        <button type="button" wire:click="approveBeforePayment">Duyệt cấp thư trước thanh toán</button>
    @endif
@endif
<button type="button" wire:click="prepare">Tạo mã QR xác thực</button>
@if($verificationQr)
    <p>Chèn mã QR này vào thư trước khi trình ký.</p>
    <img src="{{ $verificationQr }}" width="150" height="150" alt="Mã QR xác thực thư mời">
    <p>{{ $verificationUrl }}</p>
@endif
<label>Thư mời đã ký <input type="file" accept="application/pdf" wire:model="letter" required></label>
<label><input type="checkbox" wire:model="signedWithQr" required> PDF đã có hai chữ ký và mã QR trên</label>
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<x-filament::button type="submit">Phát hành thư</x-filament::button>
</form></div>
</x-filament-panels::page>
