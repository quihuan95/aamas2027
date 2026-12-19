<x-filament-panels::page>
    <dl class="staff-overview">
        <div><dt>Hồ sơ đại biểu</dt><dd>{{ number_format(DB::table('delegate_profiles')->count()) }}</dd></div>
        @if(\App\Filament\Pages\Payments::canAccess())
            <div><dt>Khoản thu chờ thanh toán</dt><dd><a href="{{ \App\Filament\Pages\Payments::getUrl() }}">{{ number_format(DB::table('delegate_charges')->whereNull('paid_at')->count()) }}</a></dd></div>
        @endif
        @if(\App\Filament\Pages\Papers::canAccess())
            <div><dt>Bài báo đã nhập</dt><dd><a href="{{ \App\Filament\Pages\Papers::getUrl() }}">{{ number_format(DB::table('accepted_papers')->count()) }}</a></dd></div>
        @endif
    </dl>
</x-filament-panels::page>
