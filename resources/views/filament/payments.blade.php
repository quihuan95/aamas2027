<x-filament-panels::page>
<div class="staff-workspace">
@if(\App\Support\RegistrationPricing::testCheckout())
<p>Chế độ kiểm thử. Xác nhận chuyển khoản ở đây chỉ mô phỏng đối soát.</p>
@else
<details class="staff-section" @if($errors->any()) open @endif><summary>Tạo khoản thu</summary>
<form wire:submit="issue">
    <label>Email đại biểu <input type="email" wire:model="email" required></label>
    <label>Mã khoản thu <input wire:model="reference" maxlength="34" required></label>
    <label>Số tiền đã duyệt (VND) <input type="number" min="1" wire:model="amount" required></label>
    @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
    <x-filament::button type="submit" wire:loading.attr="disabled">Tạo khoản thu</x-filament::button>
</form></details>
@endif
<div class="staff-records"><table><caption>50 khoản thu mới nhất</caption><thead><tr><th>Mã</th><th>Đại biểu</th><th>VND</th><th>Ngày thanh toán</th></tr></thead><tbody>
@forelse(DB::table('delegate_charges')->orderByDesc('id')->limit(50)->get() as $charge)
<tr><td>{{ $charge->invoice_ref }}</td><td>{{ $charge->email }}</td><td>{{ number_format($charge->amount_vnd) }}</td><td>{{ $charge->paid_at ?? 'Chờ thanh toán' }}
@php($bill = $charge->invoice_snapshot ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($charge->invoice_snapshot), true) : [])
@if(!$charge->paid_at && ($bill['billing']['payment_method'] ?? null) !== 'International card')
    <button type="button" wire:confirm="{{ !empty($bill['test_mode']) ? 'Mô phỏng đã nhận chuyển khoản?' : 'Xác nhận đã đối soát và nhận đủ tiền chuyển khoản?' }}" wire:click="reconcile({{ $charge->id }})">{{ !empty($bill['test_mode']) ? 'Xác nhận chuyển khoản thử' : 'Ghi nhận chuyển khoản' }}</button>
@endif</td></tr>
@empty<tr><td colspan="4">Chưa có khoản thu.</td></tr>@endforelse
</tbody></table></div>
<section class="staff-records">
    <h2>Yêu cầu thay đổi và hoàn tiền</h2>
    @foreach($errors->get('kind') as $error)<p role="alert">{{ $error }}</p>@endforeach
    @forelse(DB::table('registration_change_requests as requests')->join('delegate_charges as charges', 'charges.id', '=', 'requests.charge_id')->where('requests.status', 'pending')->oldest('requests.id')->limit(50)->get(['requests.*', 'charges.invoice_ref', 'charges.email']) as $request)
        <article>
            <h3>{{ $request->invoice_ref }} · {{ config('aamas.change_types.'.$request->kind)[1] }}</h3>
            <p>{{ $request->email }} · {{ Illuminate\Support\Facades\Crypt::decryptString($request->details) }}</p>
            @if($request->evidence_path)<button type="button" wire:click="changeEvidence({{ $request->id }})">Tải minh chứng</button>@endif
            <button type="button" wire:click="reviewChange({{ $request->id }}, true)" wire:confirm="Xác nhận yêu cầu đã được xử lý theo chính sách đã duyệt?">Đã xử lý</button>
            <button type="button" wire:click="reviewChange({{ $request->id }}, false)">Từ chối</button>
        </article>
    @empty
        <p>Chưa có yêu cầu đang chờ.</p>
    @endforelse
</section>
</div>
</x-filament-panels::page>
