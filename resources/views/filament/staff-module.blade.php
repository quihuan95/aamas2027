<x-filament-panels::page>
    @if ($this instanceof \App\Filament\Pages\Overview)
        <p>Cổng đang ở giai đoạn chuẩn bị hồ sơ đại biểu.</p>
    @elseif ($this instanceof \App\Filament\Pages\Delegates && in_array(auth()->user()->staff_role, ['admin', 'support'], true))
        <p>Số hồ sơ nháp đã lưu: {{ \Illuminate\Support\Facades\DB::table('delegate_profiles')->count() }}</p>
    @else
        <p>Chức năng vận hành của mục này đang được chuẩn bị.</p>
    @endif
</x-filament-panels::page>
