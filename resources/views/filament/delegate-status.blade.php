<x-filament-panels::page>
<div class="staff-workspace">
@error('reason')<p role="alert">{{ $message }}</p>@enderror
<div class="staff-records"><table><caption>Minh chứng hạng đại biểu</caption><thead><tr><th>Email</th><th>Hạng</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
@php($hasEvidence = false)
@foreach(DB::table('delegate_draft_steps')->where('step',3)->orderBy('email')->cursor() as $row)
    @php($data = json_decode(Illuminate\Support\Facades\Crypt::decryptString($row->payload),true))
    @continue(empty($data['proof_path']) && empty($data['proof_email']))
    @php($hasEvidence = true)
    <tr><td>{{ $row->email }}</td><td>{{ $data['category'] }}</td><td>{{ $data['proof_status'] }}</td><td>
    @if(!empty($data['proof_path']))
        <button wire:click="evidence(@js($row->email))">Xem minh chứng</button>
    @else
        <p>Email cơ quan cần xác minh: {{ $data['proof_email'] }}</p>
    @endif
    @if($data['proof_status'] === 'pending')
        <button wire:click="review(@js($row->email),true)">Duyệt</button>
        <label>Lý do từ chối <input wire:model="rejectionReasons.{{ sha1($row->email) }}" maxlength="500"></label>
        <button wire:click="review(@js($row->email),false)">Từ chối</button>
    @endif</td></tr>
@endforeach
@unless($hasEvidence)<tr><td colspan="4">Chưa có minh chứng cần xử lý.</td></tr>@endunless
</tbody></table></div>
</div>
</x-filament-panels::page>
