<x-filament-panels::page>
<form wire:submit="issue">
    <label>Email đại biểu <input type="email" wire:model="email" required></label>
    <label>Mã khoản thu <input wire:model="reference" maxlength="34" required></label>
    <label>Số tiền đã duyệt (VND) <input type="number" min="1" wire:model="amount" required></label>
    @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
    <x-filament::button type="submit" wire:loading.attr="disabled">Tạo khoản thu</x-filament::button>
</form>
<table><caption>50 khoản thu mới nhất</caption><thead><tr><th>Mã</th><th>Đại biểu</th><th>VND</th><th>Ngày thanh toán</th></tr></thead><tbody>
@foreach(DB::table('delegate_charges')->orderByDesc('id')->limit(50)->get() as $charge)
<tr><td>{{ $charge->invoice_ref }}</td><td>{{ $charge->email }}</td><td>{{ number_format($charge->amount_vnd) }}</td><td>{{ $charge->paid_at ?? 'Chờ thanh toán' }}</td></tr>
@endforeach
</tbody></table>
</x-filament-panels::page>
