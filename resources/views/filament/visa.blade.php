<x-filament-panels::page>
<div class="staff-workspace">
<form wire:submit="publish">
<p>Tải lên thư PDF có chữ ký của Local Chair và Hiệu trưởng EAUT cho đại biểu đã được duyệt.</p>
<label>Email đại biểu <input type="email" wire:model="email" required></label>
<label>Thư mời đã ký <input type="file" accept="application/pdf" wire:model="letter" required></label>
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<x-filament::button type="submit">Phát hành thư</x-filament::button>
</form></div>
</x-filament-panels::page>
