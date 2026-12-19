<x-filament-panels::page>
<div class="staff-workspace">
<details class="staff-section" @if($errors->any()) open @endif><summary>Tạo khoản thu</summary>
<form wire:submit="issue">
    <label>Email đại biểu <input type="email" wire:model="email" required></label>
    <label>Mã khoản thu <input wire:model="reference" maxlength="34" required></label>
    <label>Số tiền đã duyệt (VND) <input type="number" min="1" wire:model="amount" required></label>
    @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
    <x-filament::button type="submit" wire:loading.attr="disabled">Tạo khoản thu</x-filament::button>
</form></details>
<div class="staff-records"><table><caption>50 khoản thu mới nhất</caption><thead><tr><th>Mã</th><th>Đại biểu</th><th>VND</th><th>Ngày thanh toán</th></tr></thead><tbody>
@forelse(DB::table('delegate_charges')->orderByDesc('id')->limit(50)->get() as $charge)
<tr><td>{{ $charge->invoice_ref }}</td><td>{{ $charge->email }}</td><td>{{ number_format($charge->amount_vnd) }}</td><td>{{ $charge->paid_at ?? 'Chờ thanh toán' }}
@if(!$charge->paid_at)<button type="button" wire:confirm="Xác nhận đã đối soát và nhận đủ tiền chuyển khoản?" wire:click="reconcile({{ $charge->id }})">Ghi nhận chuyển khoản</button>@endif</td></tr>
@empty<tr><td colspan="4">Chưa có khoản thu.</td></tr>@endforelse
</tbody></table></div>
</div>
</x-filament-panels::page>
